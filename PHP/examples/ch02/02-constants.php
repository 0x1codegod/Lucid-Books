<?php
const VAT_RATE = 0.075;
define('SHOP_NAME', 'Lucid Shop');

echo SHOP_NAME, " charges ", VAT_RATE * 100, "% VAT\n";
var_dump(defined('SHOP_NAME'), defined('MISSING'));
echo PHP_VERSION_ID >= 80000 ? "PHP 8 or newer\n" : "Old PHP\n";
echo M_PI, "\n";
echo PHP_INT_MAX, "\n";
