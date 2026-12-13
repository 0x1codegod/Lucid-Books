<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
$pdo = db();

try {
    $pdo->prepare("INSERT INTO customers (first_name, last_name, email) VALUES (?, ?, ?)")
        ->execute(['Dup', 'Licate', 'amaka.obi@example.com']);          // email is UNIQUE
} catch (PDOException $e) {
    echo "Caught PDOException, SQLSTATE ", $e->getCode(), "\n";
    // Log $e->getMessage() on the server. Never show it to visitors: it reveals your schema.
}
try {
    $pdo->query("SELECT * FROM no_such_table");
} catch (PDOException $e) {
    echo "Caught again\n";
}
