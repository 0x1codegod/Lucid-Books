<?php
declare(strict_types=1);

function double(int $n): int
{
    return $n * 2;
}

echo double(4), "\n";
try {
    echo double("4");       // with strict_types, a string is NOT quietly converted
} catch (TypeError $e) {
    echo "TypeError caught\n";
}
