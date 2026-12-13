<?php
declare(strict_types=1);

function total(array $items, float $vatRate = 0.075): float
{
    $subtotal = array_sum(array_map(fn(array $i) => $i['price'] * $i['qty'], $items));
    return round($subtotal * (1 + $vatRate), 2);
}
$cart = [['price' => 800, 'qty' => 3], ['price' => 150, 'qty' => 5]];
echo number_format(total($cart), 2), "\n";
echo number_format(total($cart, 0), 2), "\n";
