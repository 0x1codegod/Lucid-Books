<?php
function average(float ...$numbers): float
{
    return array_sum($numbers) / count($numbers);
}
echo average(70, 80, 90), "\n";
$scores = [60, 70];
echo average(...$scores, ...[80]), "\n";

function describe(string $name, int $age, string $city = "Abuja"): string
{
    return "$name, $age, $city";
}
echo describe(...['name' => 'Ada', 'age' => 24]), "\n";
