import { orders } from './orders.js';

const euro = cents => new Intl.NumberFormat('en-IE', { style: 'currency', currency: 'EUR' }).format(cents / 100);

export function page(req, res) {
  const rows = [...orders].map(([id, o]) => `<tr id="${id}">
    <td><b>${id}</b><small>${o.item}</small></td>
    <td>${euro(o.total)}</td>
    <td><span class="${o.paid ? 'paid' : 'waiting'}">${o.paid ? 'Paid' : 'Waiting for payment'}</span></td>
    <td class="${o.parcels > 1 ? 'wrong' : ''}">${o.parcels}</td></tr>`).join('');
  res.send(`<!doctype html><html lang="en"><meta charset="utf-8"><title>Northwind: orders</title>
<meta name="viewport" content="width=device-width">
<style>
  body { margin: 0; background: #f4f1ec; color: #2a2622; font: 22px/1.4 system-ui, 'Noto Sans', sans-serif; }
  main { max-width: 960px; margin: 56px auto; background: #fff; border-radius: 18px; padding: 36px 44px 30px; box-shadow: 0 2px 14px #0001; }
  h1 { margin: 0 0 18px; font-size: 34px; } table { width: 100%; border-collapse: collapse; }
  th { text-align: left; color: #7a7168; font-size: 17px; font-weight: 600; padding: 8px 0; }
  td { border-top: 1px solid #e9e3da; padding: 16px 0; } small { display: block; color: #7a7168; font-size: 18px; }
  span { border-radius: 99px; padding: 5px 16px; font-size: 19px; font-weight: 600; }
  .paid { background: #d8f0e0; color: #14603a; } .waiting { background: #f7e8c6; color: #6d4a05; } .wrong { color: #b3261e; font-weight: 700; }
</style>
<main><h1>Orders</h1><table><tr><th>Order</th><th>Total</th><th>Payment</th><th>Parcels sent</th></tr>${rows}</table></main></html>`);
}
