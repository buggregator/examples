# Xdebug in Docker: a setup that works

A small booking page with one bug, and Xdebug set up from zero in Docker Compose. No IDE is needed: PHP stops on a line,
and you step through it in the browser, on the Xdebug page of [Buggregator](https://github.com/buggregator/server).

## Run it

You need Docker. The ports 8000 and 8080 must be free.

```bash
git clone https://github.com/buggregator/examples.git
cd examples/xdebug-docker
docker compose up -d --build
```

- The booking page: http://localhost:8080
- Buggregator, the Xdebug page: http://localhost:8000/xdebug

From Friday to Monday is three nights. The page says two. To see why:

1. On the Xdebug page, type `/var/www/html/src/Stay.php:13` into **Breakpoints** and click **Add**.
2. Open http://localhost:8080/?XDEBUG_TRIGGER=1. The page keeps loading: PHP waits on that line.
3. On the Xdebug page, click **Step over** and watch the variables.

To stop: `docker compose down`.

## The three files

| File | What it does |
|---|---|
| `Dockerfile` | adds Xdebug to the official PHP image |
| `xdebug.ini` | `mode = debug`; `start_with_request = trigger`: only a request with `XDEBUG_TRIGGER` starts the debugger; `client_host = buggregator`: the name of the service in `compose.yaml` |
| `compose.yaml` | the app, and Buggregator with its Xdebug proxy listening on `0.0.0.0:9003` |

After a change in `xdebug.ini`, run `docker compose up -d --build` again.

## It does not stop?

1. `docker compose exec app php -v` must show `with Xdebug`.
2. The request must carry `XDEBUG_TRIGGER`.
3. `docker compose logs app`: «Could not connect to debugging client. Tried: …» shows the address Xdebug tried.
   - `localhost`: `client_host` is not set. Inside the container, localhost is the container itself.
   - `host.docker.internal`: your computer. On plain Linux this name needs `extra_hosts: ["host.docker.internal:host-gateway"]`,
     and an IDE has to listen there on port 9003.
   - `buggregator`: the name is right, so look at `XDEBUG_PROXY_ADDR`. Without it, Buggregator listens only inside its own container.
4. The path of the breakpoint is the one inside the container: `/var/www/html/…`.

Keep this on your own machine: everyone who can open the Xdebug page can step through your requests.
More: [Xdebug in the Buggregator docs](https://docs.buggregator.dev/config/xdebug.html).

Made with Buggregator 2.23.0, PHP 8.5.14 and Xdebug 3.5.3. The booking and the prices are made up.
