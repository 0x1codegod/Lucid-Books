<?php
[$first, $second] = ["red", "green", "blue"];
echo "$first $second\n";
['name' => $name, 'city' => $city] = ['name' => 'Seyi', 'city' => 'Lagos'];
echo "$name from $city\n";
[$a, $b] = [1, 2];
[$a, $b] = [$b, $a];                       // swap
echo "$a $b\n";

function total(int ...$numbers): int { return array_sum($numbers); }
echo total(1, 2, 3), " ", total(...[10, 20, 30]), "\n";
print_r([...[1, 2], ...[3, 4]]);
print_r([...['a' => 1], ...['b' => 2]]);   // string keys allowed since PHP 8.1
