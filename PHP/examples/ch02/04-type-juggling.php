<?php
var_dump("5" + 3);                 // text that looks like a number is converted
var_dump("5" . 3);                 // the dot joins text
var_dump("2.5" * 2);
var_dump((int) "42abc");           // casting reads the leading digits
var_dump((bool) "0", (bool) "", (bool) "false", (bool) [], (bool) 0.0);
var_dump((string) 12.0, (float) "1e3", intval("0x1A", 16), (int) 7.9);
try {
    var_dump("hello" + 1);
} catch (TypeError $e) {
    echo get_class($e), ": ", $e->getMessage(), "\n";
}
