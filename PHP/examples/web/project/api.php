<?php
declare(strict_types=1);
require __DIR__ . '/_lib.php';

header('Content-Type: application/json; charset=utf-8');
$rows = db()->query("SELECT id, name, category, price, stock FROM products ORDER BY id")->fetchAll();
echo json_encode(array_map(fn($r) => [
    'id' => (int)$r['id'], 'name' => $r['name'], 'category' => $r['category'],
    'price' => (float)$r['price'], 'stock' => (int)$r['stock'],
], $rows));
