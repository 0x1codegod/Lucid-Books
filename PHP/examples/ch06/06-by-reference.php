<?php
function addOne(int $n): int { $n++; return $n; }
function addOneRef(int &$n): void { $n++; }

$x = 5;
addOne($x);          echo $x, "\n";    // unchanged: PHP passes a copy
addOneRef($x);       echo $x, "\n";    // changed: & passes the variable itself

function addItem(array $list, string $item): array
{
    $list[] = $item;
    return $list;                      // return a new array instead of changing the old one
}
$a = ["x"];
$b = addItem($a, "y");
echo count($a), count($b), "\n";
