<?php
$counter = 10;                    // global

function noAccess(): void
{
    echo isset($counter) ? "can see\n" : "cannot see the global\n";
}
noAccess();

function withGlobal(): void
{
    global $counter;              // allowed, but avoid: pass values in instead
    $counter++;
}
withGlobal();
echo $counter, "\n";

function visits(): int
{
    static $count = 0;            // remembered between calls
    return ++$count;
}
echo visits(), visits(), visits(), "\n";
