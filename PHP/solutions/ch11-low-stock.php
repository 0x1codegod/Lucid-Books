<?php
declare(strict_types=1);
require __DIR__ . '/../examples/config.php';

$stmt = db()->prepare("SELECT name, stock FROM products WHERE stock < ? ORDER BY stock, name");
$stmt->execute([30]);
foreach ($stmt as $p) echo str_pad($p['name'], 18), $p['stock'], "\n";
