<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
$pdo = db();

$sql = "SELECT c.first_name, c.last_name, SUM(oi.quantity * oi.unit_price) AS spent
        FROM customers c
        JOIN orders o ON o.customer_id = c.id AND o.status = 'delivered'
        JOIN order_items oi ON oi.order_id = o.id
        GROUP BY c.id, c.first_name, c.last_name
        ORDER BY spent DESC, c.id
        LIMIT 3";
foreach ($pdo->query($sql) as $r) {
    printf("%-14s %12s\n", $r['first_name'] . ' ' . $r['last_name'], number_format((float)$r['spent'], 2));
}
