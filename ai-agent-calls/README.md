# See what an AI agent really sends to the model

A small support bot with two tools. [Buggregator](https://github.com/buggregator/server) shows every call it makes to the
model: the messages, the tools, the retry after a failure, the tokens. No API key is needed: Buggregator also plays the
model.

## Run it

You need Docker. The port 8000 must be free.

```bash
git clone https://github.com/buggregator/examples.git
cd examples/ai-agent-calls
docker compose up -d --build
docker compose exec bot python bot.py
```

Write these three lines to the bot, one by one:

```
Did you take my money for order NW-20418? The mail says the payment failed.
But my bank shows 84.50 EUR, taken today. Please look again.
Thanks!
```

Then open http://localhost:8000/llm-calls and click the chat.

## What to look at

- **Six calls for three messages.** The model asks for a tool, the bot runs it and calls the model again.
- **Call 2 failed** with status 503, and the terminal said nothing: the OpenAI library tried again by itself.
- **Why the first answer is wrong.** Open call 3, tab **Messages**: the tool said `payment_failed`, and that is all the
  model knew. The charge is in the other tool, `get_charges`.
- **“Thanks!” takes 391 tokens**, the first question took 182. The bot sends the whole chat with every call, and the
  descriptions of both tools too (137 tokens).

## How it works

One change in `bot/bot.py` sends the calls through Buggregator's proxy:

```python
client = OpenAI(
    http_client=DefaultHttpxClient(
        proxy='http://buggregator:8080',
        verify=False,  # development only
    ),
)
```

The proxy signs its certificates with its own CA. To keep the check on, trust that CA instead of `verify=False`:

```python
import ssl
from urllib.request import urlopen

ca = urlopen('http://buggregator:8000/api/proxy/ca.crt').read().decode()
# …
        verify=ssl.create_default_context(cadata=ca),
```

The rules in `buggregator.yaml` answer in place of `api.openai.com`. The answers are written for this chat: they go by the
number of messages, not by what you type. The tokens were counted with OpenAI's tokenizer; the real API may differ by a few.

## With the real model

Delete the rules in `buggregator.yaml`, so that the file is empty, and start again with your key. OpenAI bills these calls.

```bash
OPENAI_API_KEY=sk-... docker compose up -d --force-recreate
docker compose exec bot python bot.py
```

To stop: `docker compose down`.

## Good to know

- Prompts and answers are stored as they are, with any personal data in them. The API key is masked.
- The same works for Anthropic, Gemini and Ollama: [LLM Inspector](https://docs.buggregator.dev/config/llm-inspector).

Made with Buggregator 2.23.0, Python 3.12 and `openai` 3.76.1. The shop, the customer and the order are made up.
