<?php
echo "5" + "3", "\n";           // + always adds
echo "5" . "3", "\n";           // . always joins
echo "Sum: " . 1 + 2, "\n";      // PHP 8: + happens first, so this is "Sum: 3"
echo "Sum: " . (1 + 2), "\n";
$total = 800 * 3;
echo "Total: " . $total . " naira\n";
echo "Total: $total naira\n";
