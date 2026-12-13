<?php
$roll = random_int(1, 6);
var_dump($roll >= 1 && $roll <= 6);
var_dump(strlen(bin2hex(random_bytes(8))));
$deck = ['a', 'b', 'c', 'd'];
shuffle($deck);
var_dump(count($deck));
echo round(2.5), round(3.5), round(-2.5), " ", round(1.955, 2), " ", floor(-1.5), " ", sqrt(16), " ", pi() > 3.14, "\n";
echo number_format(1234.5), " ", number_format(0.5), " ", 10 <=> 5, " ", PHP_EOL;
echo str_repeat("=", 10), "\n";
