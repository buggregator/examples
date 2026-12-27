# Example events for buggregator

You can use this repo to test buggregator with prepared events.

### Installation

Just clone this repo, run `composer intsall` and configure env variables.

```
php artisan serve
```

Open browser url http://127.0.0.1:8000

![photo_2021-10-08_13-14-32](https://user-images.githubusercontent.com/773481/136540042-fb052f71-512b-4447-b91f-9ac14f0d3f09.jpg)

## More examples

- [claude-code-xdebug](claude-code-xdebug): Claude Code finds a PHP bug with Xdebug, over MCP. A project of its own, with Docker Compose.
- [opentelemetry-php-go](opentelemetry-php-go): a slow order through a PHP and a Go service, in one OpenTelemetry trace. A project of its own, with Docker Compose.
- [stripe-webhooks](stripe-webhooks): catch a Stripe webhook once, replay it and fix the handler. No Stripe account needed. A project of its own, with Docker Compose.
- [xdebug-docker](xdebug-docker): Xdebug in Docker from zero, then step through PHP in the browser. A project of its own, with Docker Compose.
- [ai-agent-calls](ai-agent-calls): see what an AI agent really sends to the model: messages, tools, retries, tokens. No API key needed. A project of its own, with Docker Compose.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
