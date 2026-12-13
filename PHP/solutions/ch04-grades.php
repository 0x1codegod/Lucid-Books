<?php
$scores = ["Ada" => 82, "Tunde" => 64, "Ngozi" => 91, "Seyi" => 48];
arsort($scores);
foreach ($scores as $name => $score) {
    echo "$name: $score\n";
}
$passed = array_filter($scores, fn($s) => $s >= 50);
echo count($passed), " passed, average ", round(array_sum($passed) / count($passed), 1), "\n";
