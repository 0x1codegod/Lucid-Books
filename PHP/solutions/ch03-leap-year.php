<?php
function isLeap(int $year): bool
{
    return ($year % 4 === 0 && $year % 100 !== 0) || $year % 400 === 0;
}
foreach ([1900, 2000, 2024, 2026] as $y) {
    echo $y, ": ", isLeap($y) ? "leap" : "not leap", "\n";
}
