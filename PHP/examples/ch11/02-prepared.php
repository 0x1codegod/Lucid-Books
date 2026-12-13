<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
$pdo = db();

$category = "Stationery";
$stmt = $pdo->prepare("SELECT name, stock FROM products WHERE category = ? AND stock > ? ORDER BY name");
$stmt->execute([$category, 100]);
foreach ($stmt as $row) echo "{$row['name']}: {$row['stock']}\n";

// Named placeholders read better when there are several values.
$stmt = $pdo->prepare("SELECT first_name FROM customers WHERE city = :city AND id > :min ORDER BY id");
$stmt->execute(['city' => 'Abuja', 'min' => 1]);
echo implode(", ", $stmt->fetchAll(PDO::FETCH_COLUMN)), "\n";

// The classic attack, harmlessly bound as data:
$evil = "x' OR '1'='1";
$stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE email = ?");
$stmt->execute([$evil]);
echo "rows matching the attack string: ", $stmt->fetchColumn(), "\n";
