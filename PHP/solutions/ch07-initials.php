<?php
function initials(string $fullName): string
{
    $parts = preg_split('/\s+/', trim($fullName));
    return strtoupper(implode('', array_map(fn($p) => $p[0], $parts)));
}
echo initials("shedrack okpako"), " ", initials("  ada   lovelace byron "), "\n";
