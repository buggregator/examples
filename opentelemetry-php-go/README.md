# OpenTelemetry on localhost: PHP and Go in one trace

A slow order goes through two services: a shop in PHP and a stock service in Go. [Buggregator](https://github.com/buggregator/server)
takes the traces of both, in one container, and shows which call is to blame. There are two faults in the example: the
traces are not connected, and the order is slow.

## Run it

You need Docker. The ports 8000 and 8080 must be free. The first start fills a table with 5 million rows, it takes about
half a minute.

```bash
git clone https://github.com/buggregator/examples.git
cd examples/opentelemetry-php-go
docker compose up -d --build
```

- The shop: http://localhost:8080. Click **Place order**.
- The traces: http://localhost:8000/traces. Go sends its spans every five seconds. `GET /` is the page itself, the order is
  `POST /orders`.

## How the services send traces

| | PHP, `shop/` | Go, `stock/` |
|---|---|---|
| Installed | the extension `opentelemetry`, and the packages in `composer.json` | the modules in `go.mod` |
| In the code | nothing | `telemetry.go`, the handler and the database tracer in `main.go` |
| Sent over | HTTP, port 4318 | gRPC, port 4317 |

The addresses are in `compose.yaml`: `OTEL_EXPORTER_OTLP_ENDPOINT`.

## Fault 1: one order, two traces

The shop sends the header `traceparent` with the ID of the trace. The Go SDK does not read it until you set a
propagator, and it does not warn you.

`stock/telemetry.go`, after `otel.SetTracerProvider(provider)`:

```go
otel.SetTextMapPropagator(propagation.TraceContext{})
```

and in the imports:

```go
"go.opentelemetry.io/otel/propagation"
```

Then `docker compose up -d --build stock`, and place another order: one trace, `shop → stock`.

## Fault 2: the slow order

Open the trace, then **Waterfall**: nearly all the time is in six `SELECT` queries. Click one to see its SQL. Postgres
reads the whole table for every item, because there is no index:

```bash
docker compose exec db psql -U stock -c "CREATE INDEX ON movements (sku, quantity)"
```

Place the order again.

To start again: `git restore stock`, `docker compose down -v`, then `docker compose up -d --build`.

## No traces?

- Inside Docker the address is the name of the service, `buggregator`, not `localhost`.
- The port and the protocol belong together: `4317` with `grpc`, `4318` with `http/protobuf`.
- Is your own app outside of Docker? Publish the ports: `127.0.0.1:4317:4317` and `127.0.0.1:4318:4318`.

## Good to know

- Buggregator keeps the traces in memory here: they are gone after a restart.
- Parallel queries are off in Postgres (`max_parallel_workers_per_gather=0`), so the order is slow on a fast computer too.
- For production, send the traces to your own backend: change `OTEL_EXPORTER_OTLP_ENDPOINT`, the rest of the setup stays.

Made with Buggregator 2.23.0, PHP 8.5.14, Go 1.27.4, Postgres 18. The shop and its stock are made up.
