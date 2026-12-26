<?php

declare(strict_types=1);

namespace Northwind;

final readonly class CartLine
{
    public function __construct(
        public string $name,
        public string $price,
        public string $priceLabel,
        public int $quantity,
    ) {
    }
}
