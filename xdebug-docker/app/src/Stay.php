<?php

final class Stay
{
    public function __construct(
        public readonly string $checkIn,
        public readonly string $checkOut,
    ) {
    }

    public function nights(): int
    {
        $from = strtotime($this->checkIn);
        $to = strtotime($this->checkOut);

        $seconds = $to - $from;
        $days = $seconds / 86400;

        return (int) $days;
    }
}
