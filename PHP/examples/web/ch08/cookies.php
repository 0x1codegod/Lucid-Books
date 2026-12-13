<?php
declare(strict_types=1);
$visits = (int)($_COOKIE['visits'] ?? 0) + 1;
setcookie('visits', (string)$visits, [
    'expires'  => time() + 86400,
    'path'     => '/',
    'httponly' => true,       // JavaScript cannot read it
    'samesite' => 'Lax',      // not sent on cross-site POSTs
]);
echo "Visit number $visits\n";
