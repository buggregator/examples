import express from 'express';
import { page } from './page.js';
import { webhook } from './webhook.js';

const app = express();

app.use(express.json());

app.get('/', page);
app.post('/webhooks/stripe', webhook);

app.listen(3000, () => console.log('The shop listens on port 3000'));
