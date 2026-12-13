<?php
for ($n = 1; $n <= 8; $n++) {
    if ($n === 5) break;
    echo "break demo: $n\n";
}
for ($n = 1; $n <= 8; $n++) {
    if ($n % 2 === 0) continue;            // skip even numbers
    echo "continue demo: $n\n";
}
for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= 3; $j++) {
        if ($j === 2) continue 2;          // continue the OUTER loop
        echo "$i-$j ";
    }
}
echo "\n";
