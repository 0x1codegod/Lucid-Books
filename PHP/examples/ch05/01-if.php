<?php
$age = 20;
if ($age >= 18) {
    echo "Adult\n";
}
if ($age < 18) {
    echo "Minor\n";            // never runs
} elseif ($age < 65) {
    echo "Working age\n";
} else {
    echo "Senior\n";
}
