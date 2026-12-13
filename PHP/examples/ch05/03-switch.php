<?php
$fruit = "orange";
switch ($fruit) {
    case "mango":
        echo "Yellow\n";
        break;
    case "orange":
        echo "Orange\n";
        break;
    default:
        echo "Unknown\n";
}

switch (1) {
    case 1:
        echo "one\n";
    case 2:
        echo "two (fell through)\n";
        break;
}
