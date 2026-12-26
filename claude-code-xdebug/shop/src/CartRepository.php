<?php

declare(strict_types=1);

namespace Northwind;

use PDO;

final readonly class CartRepository
{
    public function __construct(private PDO $db)
    {
    }

    /** @param array<string, int> $quantities sku => quantity */
    public function load(array $quantities): Cart
    {
        $product = $this->db->prepare('SELECT name, price, price_label FROM products WHERE sku = ?');
        $lines = [];

        foreach ($quantities as $sku => $quantity) {
            $product->execute([$sku]);
            $row = $product->fetch(PDO::FETCH_ASSOC);
            $lines[] = new CartLine($row['name'], $row['price'], $row['price_label'], $quantity);
        }

        return new Cart($lines);
    }
}
