<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
$pdo = db();

$ins = $pdo->prepare("INSERT INTO customers (first_name, last_name, email, city) VALUES (?, ?, ?, ?)");
$ins->execute(['Bola', 'Ige', 'bola.ige@example.com', 'Ibadan']);
$id = (int)$pdo->lastInsertId();
echo "new id: $id\n";

$upd = $pdo->prepare("UPDATE customers SET city = ? WHERE id = ?");
$upd->execute(['Lagos', $id]);
echo "updated: ", $upd->rowCount(), "\n";

$del = $pdo->prepare("DELETE FROM customers WHERE id = ?");
$del->execute([$id]);
echo "deleted: ", $del->rowCount(), "\n";
echo "left: ", $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn(), "\n";
