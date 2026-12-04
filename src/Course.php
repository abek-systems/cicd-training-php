<?php
declare(strict_types=1);
function courseTotal(int $seats, int $price): int
{
    if ($seats < 1 || $seats > 100 || $price < 0) {
        throw new InvalidArgumentException('Choose 1–100 seats and a non-negative price.');
    }
    return $seats * $price;
}
