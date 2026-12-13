<?php
declare(strict_types=1);

function vat(int|float $amount, ?float $rate = null): float
{
    return $amount * ($rate ?? 0.075);
}
echo vat(1000), " ", vat(1000, 0.05), "\n";

function firstWord(string $text): string|false
{
    $parts = explode(" ", trim($text));
    return $parts[0] !== "" ? $parts[0] : false;
}
var_dump(firstWord("hello world"), firstWord("   "));

function logIt(string $m): void { echo "[log] $m\n"; }
var_dump(logIt("done"));

try {
    vat("1000");
} catch (TypeError) {
    echo "TypeError: vat() wants a number\n";
}
