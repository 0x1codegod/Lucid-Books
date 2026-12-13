<?php
function area(float $width, float $height): float
{
    return $width * $height;
}
echo area(3, 4), "\n";
echo area(2.5, 4), "\n";

function greet(string $name, string $greeting = "Hello"): string
{
    return "$greeting, $name!";
}
echo greet("Amaka"), "\n";
echo greet("Amaka", "Welcome"), "\n";
echo greet(greeting: "Good evening", name: "Tunde"), "\n";   // named arguments
