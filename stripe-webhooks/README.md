# Stripe webhooks on localhost: catch, replay, fix

A small shop with two bugs in its Stripe webhook. [Buggregator](https://github.com/buggregator/server) catches the webhook
once, and you send it to the shop again and again until the code is right. No Stripe account and no payment is needed: a
script plays Stripe, with a test event signed by Stripe's own library.

## Run it

You need Docker. The ports 3000 and 8000 must be free.

```bash
git clone https://github.com/buggregator/examples.git
cd examples/stripe-webhooks
docker compose up -d --build
docker compose exec shop node send-event.js
```

- The shop's orders: http://localhost:3000
- Buggregator, the caught requests: http://localhost:8000/http-dump

Open the request in Buggregator, click **Replay**, type `http://shop:3000/webhooks/stripe` and click **Send request**.
The answer is `400`: `No signatures found matching the expected signature for payload`.

## Bug 1: the signature does not match

The signature is made from the exact bytes of the body. Here `express.json()` parses the body, and `webhook.js` turns it
back into text without the spaces and line breaks: 537 bytes instead of 723. Give the route the raw body instead.

`shop/server.js`, above `app.use(express.json())`, in place of the old route:

```js
app.post('/webhooks/stripe', express.raw({ type: 'application/json' }), webhook);
```

`shop/webhook.js`:

```js
const body = req.body;
```

Then `docker compose restart shop`, and **Send again** in Buggregator: `200`, the order is paid, one parcel is sent.

In other languages the rule is the same: check the raw body, for example `file_get_contents('php://input')` in PHP or
`request.get_data()` in Flask.

## Bug 2: two deliveries, two parcels

Click **Send again** once more: `200`, and now two parcels. Stripe may deliver the same event
[more than once](https://docs.stripe.com/webhooks#handle-duplicate-events). Remember the ids you have handled.

`shop/webhook.js`, above the function:

```js
const seen = new Set();
```

and after the signature check:

```js
if (seen.has(event.id)) {
  return res.json({ received: true, duplicate: true });
}
seen.add(event.id);
```

The set is lost at a restart. In a real app keep the ids in your database, in the same transaction as the order.

To start again: `git restore shop`, then `docker compose restart shop`. To stop: `docker compose down`.

## With your own Stripe account

Let the [Stripe CLI](https://docs.stripe.com/stripe-cli) forward the events to Buggregator instead of your app:

```bash
stripe listen \
  --events checkout.session.completed \
  --forward-to localhost:8000/webhooks/stripe \
  --headers "X-Buggregator-Event: http-dump"
```

It prints a signing secret: put it into `STRIPE_WEBHOOK_SECRET` in `compose.yaml` and run `docker compose up -d`.
The shop knows only its own orders: create the Checkout Session with `client_reference_id` set to `NW-1042`, else it answers `500`.

## Good to know

- Stripe's library accepts a signature for five minutes. After that the same replay answers
  `Timestamp outside the tolerance zone`. Send a fresh event: run `send-event.js` again, or `stripe events resend <event id>`.
- A replay is a real request. Look twice before you send it to a live server.
- The address in **Replay** is the one Buggregator sees. It runs in Docker, so for an app outside of Docker use
  `host.docker.internal` instead of `localhost`. On plain Linux, add
  `extra_hosts: ["host.docker.internal:host-gateway"]` to the `buggregator` service.

Made with Buggregator 2.23.0, Node 22, Express 5.3.0 and `stripe` 23.4.0. The shop and the orders are made up.
