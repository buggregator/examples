package main

import (
	"context"
	"encoding/json"
	"log"
	"net/http"
	"os"

	"github.com/exaring/otelpgx"
	"github.com/jackc/pgx/v5/pgxpool"
	"go.opentelemetry.io/contrib/instrumentation/net/http/otelhttp"
)

type service struct{ db *pgxpool.Pool }

func main() {
	ctx := context.Background()

	provider, err := startTracing(ctx)
	if err != nil {
		log.Fatal(err)
	}
	defer provider.Shutdown(ctx)

	config, err := pgxpool.ParseConfig(os.Getenv("DATABASE_URL"))
	if err != nil {
		log.Fatal(err)
	}
	config.ConnConfig.Tracer = otelpgx.NewTracer(otelpgx.WithDisableAcquireTracer())

	db, err := pgxpool.NewWithConfig(ctx, config)
	if err != nil {
		log.Fatal(err)
	}

	mux := http.NewServeMux()
	mux.HandleFunc("POST /reservations", service{db}.reserve)

	log.Fatal(http.ListenAndServe(":8081", otelhttp.NewHandler(mux, "stock")))
}

// reserve answers 200 when every item of the order is in stock.
func (s service) reserve(w http.ResponseWriter, r *http.Request) {
	var order struct {
		SKUs []string `json:"skus"`
	}
	if err := json.NewDecoder(r.Body).Decode(&order); err != nil {
		http.Error(w, err.Error(), http.StatusBadRequest)
		return
	}

	for _, sku := range order.SKUs {
		left, err := s.left(r.Context(), sku)
		if err != nil {
			http.Error(w, err.Error(), http.StatusInternalServerError)
			return
		}
		if left < 1 {
			http.Error(w, sku+" is out of stock", http.StatusConflict)
			return
		}
	}
}

// left counts what is left of one item: everything that came in, minus everything that went out.
func (s service) left(ctx context.Context, sku string) (left int, err error) {
	err = s.db.QueryRow(ctx, `SELECT sum(quantity) FROM movements WHERE sku = $1`, sku).Scan(&left)
	return left, err
}
