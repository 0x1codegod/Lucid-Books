<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';

$pdo = db();
$rows = $pdo->query("SELECT id, name, price FROM products ORDER BY id LIMIT 3")->fetchAll();
foreach ($rows as $row) {
    printf("%d  %-14s %10s\n", $row['id'], $row['name'], number_format((float)$row['price'], 2));
}
echo count($rows), " rows\n";
