<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
$pdo = db();

$sql = "SELECT id, first_name, city FROM customers WHERE id <= 2 ORDER BY id";
print_r($pdo->query($sql)->fetch());                              // one row
echo json_encode($pdo->query("SELECT id, first_name FROM customers WHERE id <= 2 ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR)), "\n";   // two columns: id => name
var_dump($pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn());
var_dump($pdo->query("SELECT * FROM customers WHERE id = 999")->fetch());   // no row: false

class Customer { public int $id; public string $first_name; public ?string $city; }
$c = $pdo->query($sql)->fetchObject(Customer::class);
echo $c::class, " ", $c->first_name, "\n";
