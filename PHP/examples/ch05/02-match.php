<?php
function grade(int $score): string
{
    return match (true) {
        $score >= 70 => "A",
        $score >= 60 => "B",
        $score >= 50 => "C",
        default      => "F",
    };
}
echo grade(85), grade(64), grade(50), grade(12), "\n";

$day = 3;
$name = match ($day) {
    1 => "Monday",
    2 => "Tuesday",
    3, 4 => "Midweek",          // several values can share an answer
    default => "Another day",
};
echo $name, "\n";

try {
    echo match ("x") { "a" => 1 };    // no match and no default
} catch (\UnhandledMatchError $e) {
    echo get_class($e), "\n";
}
