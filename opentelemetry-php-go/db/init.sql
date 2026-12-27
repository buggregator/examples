-- Every movement of the stock since the shop opened: 5 million rows.
CREATE TABLE movements (
    id       bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    sku      text        NOT NULL,
    quantity int         NOT NULL,
    note     text        NOT NULL,
    moved_at timestamptz NOT NULL
);

INSERT INTO movements (sku, quantity, note, moved_at)
SELECT 'NW-' || (n % 2000), CASE WHEN n % 3 = 0 THEN 3 ELSE -1 END,
       CASE WHEN n % 3 = 0 THEN 'delivery from the supplier, warehouse 1' ELSE 'sold in the web shop, order ' || n END,
       timestamptz '2020-01-01' + n * interval '1 minute'
FROM generate_series(1, 5000000) AS n;

VACUUM ANALYZE movements;
