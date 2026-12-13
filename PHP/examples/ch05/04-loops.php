<?php
$n = 1;
while ($n <= 3) {
    echo "while $n\n";
    $n++;
}
$tries = 10;
do {
    echo "do-while runs once\n";
    $tries++;
} while ($tries < 5);
for ($i = 0; $i <= 10; $i += 5) {
    echo "for $i\n";
}
