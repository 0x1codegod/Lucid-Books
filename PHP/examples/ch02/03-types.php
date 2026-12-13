<?php
$values = [42, 8.062, "text", true, null, [1, 2], ["a" => 1]];
foreach ($values as $v) {
    echo str_pad(gettype($v), 8), json_encode($v), "\n";
}
var_dump(42, 3.14, "hi", false, null);
var_dump([1, "two"]);
var_dump(PHP_INT_MAX + 1);        // too big for an int: becomes a float
