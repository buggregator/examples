<?php

declare(strict_types=1);

use Northwind\CartRepository;

spl_autoload_register(function (string $class): void {
    require __DIR__ . '/../src/' . substr($class, strlen('Northwind\\')) . '.php';
});

if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) !== '/cart') {
    http_response_code(404);
    exit("Not found\n");
}

// A signed-in shopper's cart. A real shop reads it from the session.
$quantities = ['NW-TBL-01' => 1, 'NW-CHR-04' => 4, 'NW-LMP-02' => 1];

$cart = (new CartRepository(new PDO('sqlite:/data/shop.db')))->load($quantities);
$total = number_format($cart->total() / 100, 2);

require __DIR__ . '/../src/cart.phtml';
