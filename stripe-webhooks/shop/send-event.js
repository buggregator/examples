// Plays Stripe: sends event.json to Buggregator, signed by Stripe's own library. No Stripe account is needed.
// usage: node send-event.js [url]
import fs from 'node:fs';
import { Stripe } from 'stripe';

const url = process.argv[2] ?? 'http://buggregator:8000/webhooks/stripe';
const body = fs.readFileSync(new URL('./event.json', import.meta.url), 'utf8').trimEnd();
const signature = Stripe.webhooks.generateTestHeaderString({ payload: body, secret: process.env.STRIPE_WEBHOOK_SECRET });

const answer = await fetch(url, {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json; charset=utf-8',
    'Stripe-Signature': signature,
    'X-Buggregator-Event': 'http-dump',
  },
  body,
});
console.log(`checkout.session.completed sent, answer ${answer.status}`);
