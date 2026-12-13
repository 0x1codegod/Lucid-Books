<?php
$colours = ["red", "green", "blue"];
foreach ($colours as $colour) {
    echo $colour, "\n";
}
$prices = ["notebook" => 800, "pen" => 150];
foreach ($prices as $item => $price) {
    echo "$item costs $price\n";
}
foreach ($colours as $i => &$c) {          // & lets you change the original
    $c = strtoupper($c);
}
unset($c);                                  // always unset a reference after the loop
echo implode(",", $colours), "\n";
foreach ([[1, 'a'], [2, 'b']] as [$num, $letter]) {
    echo "$num$letter ";
}
echo "\n";
