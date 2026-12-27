// Three made-up orders, kept in memory: a restart starts them again.
export const orders = new Map([
  ['NW-1041', { item: 'Floor lamp', total: 4200, paid: true, parcels: 1 }],
  ['NW-1042', { item: 'Oak table', total: 129900, paid: false, parcels: 0 }],
  ['NW-1043', { item: 'Two chairs', total: 17800, paid: false, parcels: 0 }],
]);
