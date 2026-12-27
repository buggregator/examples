<?php

use GuzzleHttp\Client;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

const BASKET = [
    ['sku' => 'NW-104', 'name' => 'Oak table', 'price' => 1299],
    ['sku' => 'NW-218', 'name' => 'Oak chair', 'price' => 189],
    ['sku' => 'NW-377', 'name' => 'Desk lamp', 'price' => 79],
    ['sku' => 'NW-645', 'name' => 'Wool rug', 'price' => 249],
    ['sku' => 'NW-812', 'name' => 'Bookshelf', 'price' => 420],
    ['sku' => 'NW-951', 'name' => 'Wall mirror', 'price' => 115],
];

$app = AppFactory::create();

$app->get('/', fn (Request $request, Response $response) => page($response));

$app->post('/orders', 'placeOrder');

$app->run();

function placeOrder(Request $request, Response $response): Response
{
    $started = microtime(true);

    $stock = new Client(['base_uri' => 'http://stock:8081']);
    $stock->post('/reservations', ['json' => ['skus' => array_column(BASKET, 'sku')]]);

    return page($response, microtime(true) - $started);
}

function page(Response $response, ?float $seconds = null): Response
{
    ob_start();
    require __DIR__ . '/page.php';
    $response->getBody()->write(ob_get_clean());

    return $response;
}
