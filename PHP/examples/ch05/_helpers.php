<?php
declare(strict_types=1);

const SITE_NAME = "Lucid Shop";

function greet(string $name): string
{
    return "Welcome to " . SITE_NAME . ", $name";
}
