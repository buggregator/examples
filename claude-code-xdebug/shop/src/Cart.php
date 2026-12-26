<?php

declare(strict_types=1);

namespace Northwind;

final readonly class Cart
{
    /** @param list<CartLine> $lines */
    public function __construct(public array $lines)
    {
    }

    /** The total in cents. */
    public function total(): int
    {
        $total = 0;

        foreach ($this->lines as $line) {
            $price = (float) $line->price;
            $cents = (int) round($price * 100);
            $total += $cents * $line->quantity;
        }

        return $total;
    }
}
