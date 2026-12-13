<?php
declare(strict_types=1);

/**
 * Connect to the lucid_shop database (the sample database from Lucid MySQL).
 * Settings come from environment variables so that no password sits in your code.
 */
function db(): PDO
{
    $dsn  = getenv('LUCID_DSN')  ?: 'mysql:host=127.0.0.1;dbname=lucid_shop;charset=utf8mb4';
    $user = getenv('LUCID_USER') ?: 'shop_app';
    $pass = getenv('LUCID_PASS') ?: '';

    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // errors become exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // rows come back as arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                    // real prepared statements
    ]);
}
