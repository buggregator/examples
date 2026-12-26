# Claude Code debugs PHP with Xdebug

A small shop with one bug. Claude Code finds it with a real debugger: it sets a breakpoint, requests the page, reads the
variables, fixes the code and sends the same request again. [Buggregator](https://github.com/buggregator/server) takes the
connection from Xdebug and gives it to the agent over MCP.

The cart holds a table (€1,299.00), four chairs (€89.00 each) and a lamp (€42.00). The total should be €1,697.00.
The page says €399.00. There is no exception and nothing in the log.

## Run it

You need Docker and [Claude Code](https://code.claude.com/docs). The ports 8000, 8001 and 8080 must be free.

```bash
git clone https://github.com/buggregator/examples.git
cd examples/claude-code-xdebug
docker compose up -d --build
```

- The cart: http://localhost:8080/cart
- Buggregator, the Xdebug page: http://localhost:8000/xdebug

Start Claude Code in the `shop` folder:

```bash
cd shop
claude
```

It asks whether you trust the folder. Then paste this:

> The cart at http://localhost:8080/cart shows a total of €399.00. It should be €1,697.00. Find out why with the Xdebug
> tools of Buggregator: set a breakpoint, step, read the variables. Then fix the code and run the same request again.

Keep the Xdebug page open next to it: you see the line where PHP stopped, the variables and the agent's calls.

To start again: `git restore src`. To stop: `docker compose down`, in the folder with `compose.yaml`.

## What is set up

| File | What it does |
|---|---|
| `compose.yaml` | Buggregator with MCP and the Xdebug proxy turned on, and the shop |
| `docker/xdebug.ini` | Xdebug connects to the `buggregator` container, port 9003, only for a request with `XDEBUG_TRIGGER=1` |
| `shop/.mcp.json` | tells Claude Code where Buggregator is |
| `shop/.claude/settings.json` | allows the Buggregator tools, editing files in `src` and `curl`; denies `docker` |
| `shop/CLAUDE.md` | what the agent has to know about this project |

**Cursor:** put the same server into `.cursor/mcp.json`:

```json
{ "mcpServers": { "buggregator": { "url": "http://localhost:8001/mcp" } } }
```

## Good to know

- The agent sends real requests to the app. Do this on your own machine, not in production.
- `XDEBUG_PROXY_MODE: standalone` means that no IDE takes part. With an IDE connected, the IDE drives the session and the
  agent only reads it: see [Xdebug in the Buggregator docs](https://docs.buggregator.dev/config/xdebug.html).
- An edit reaches the page in about a second.

Made with Buggregator 2.23.0, PHP 8.4.27, Xdebug 3.4.2 and Claude Code 2.1.358.
All names and prices are made up.
