<?php
$prices = [800, 150, 6500, 4200];
print_r(array_map(fn($p) => $p * 1.075, $prices));
print_r(array_filter($prices, fn($p) => $p < 1000));          // keys are kept
print_r(array_values(array_filter($prices, fn($p) => $p < 1000)));
echo array_reduce($prices, fn($sum, $p) => $sum + $p, 0), "\n";

$names = ["ada", "tunde"];
$ages = [24, 31];
print_r(array_combine($names, $ages));
print_r(array_map(fn($n, $a) => "$n ($a)", $names, $ages));
echo implode(", ", array_map('ucfirst', $names)), "\n";
