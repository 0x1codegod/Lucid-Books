<?php
$double = fn(int $n): int => $n * 2;        // arrow function: one expression, sees outer variables
echo $double(4), "\n";

$rate = 0.075;
$withVat = fn(float $p): float => $p * (1 + $rate);   // $rate is captured automatically
echo $withVat(1000), "\n";

$counter = function () {
    static $count = 0;
    return ++$count;
};
echo $counter(), $counter(), "\n";

$prefix = "ID-";
$label = function (int $n) use ($prefix): string {     // a normal closure lists what it needs
    return $prefix . $n;
};
echo $label(7), "\n";

function makeMultiplier(int $factor): Closure
{
    return fn(int $n): int => $n * $factor;
}
$triple = makeMultiplier(3);
echo $triple(5), "\n";
echo implode(",", array_map($triple, [1, 2, 3])), "\n";
