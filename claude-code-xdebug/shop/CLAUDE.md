# Northwind shop

- PHP 8.4 runs in Docker. This folder is `/app` in the container.
- The cart page: http://localhost:8080/cart
- Xdebug sends its sessions to Buggregator. It starts only for a request with `XDEBUG_TRIGGER=1`
  in the query. A request that stops at a breakpoint does not answer until you continue it.
