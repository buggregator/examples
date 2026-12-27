<!doctype html>
<html lang="en">
<meta charset="utf-8">
<title>Northwind</title>
<link rel="stylesheet" href="/style.css">
<link rel="icon" href="data:,">
<h1>Northwind</h1>
<?php if ($seconds === null): ?>
<h2>Your basket</h2>
<?php else: ?>
<h2 class="done">Order placed <span id="took"><?= number_format($seconds, 2) ?> s</span></h2>
<?php endif ?>
<table>
<?php foreach (BASKET as $item): ?>
<tr><td><?= $item['name'] ?><td><?= $item['sku'] ?><td>€<?= $item['price'] ?>

<?php endforeach ?>
<tr class="total"><td>Total<td><td>€<?= array_sum(array_column(BASKET, 'price')) ?>

</table>
<form method="post" action="/orders"><button>Place order</button></form>
</html>
