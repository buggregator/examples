import { Stripe } from 'stripe';
import { orders } from './orders.js';

const secret = process.env.STRIPE_WEBHOOK_SECRET;

export function webhook(req, res) {
  let event;
  try {
    const body = JSON.stringify(req.body);
    const signature = req.headers['stripe-signature'];
    event = Stripe.webhooks.constructEvent(body, signature, secret);
  } catch (error) {
    return res.status(400).send(error.message);
  }

  if (event.type === 'checkout.session.completed') {
    const order = orders.get(event.data.object.client_reference_id);
    order.paid = true;
    order.parcels += 1;
  }

  res.json({ received: true });
}
