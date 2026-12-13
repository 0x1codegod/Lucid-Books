<?php
function factorial(int $n): int
{
    return $n <= 1 ? 1 : $n * factorial($n - 1);
}
echo factorial(5), "\n";

function flatten(array $items): array
{
    $result = [];
    foreach ($items as $item) {
        $result = is_array($item) ? [...$result, ...flatten($item)] : [...$result, $item];
    }
    return $result;
}
echo implode(",", flatten([1, [2, [3, 4]], 5])), "\n";
