<!doctype html>
<html lang="en">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width">
<title>Your stay</title>
<link rel="stylesheet" href="/style.css">
<main>
    <h1>Your stay</h1>
    <dl>
        <dt>Check-in</dt>
        <dd><?= date('l, j F Y', strtotime($stay->checkIn)) ?></dd>
        <dt>Check-out</dt>
        <dd><?= date('l, j F Y', strtotime($stay->checkOut)) ?></dd>
        <dt>Nights, €120 each</dt>
        <dd><?= $nights ?></dd>
        <dt class="total">Total</dt>
        <dd class="total">€<?= $total ?></dd>
    </dl>
</main>
