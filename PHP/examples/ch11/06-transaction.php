<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
$pdo = db();

function placeOrder(PDO $pdo, int $customerId, int $productId, int $qty): int
{
    $pdo->beginTransaction();
    try {
        $p = $pdo->prepare("SELECT price, stock FROM products WHERE id = ?");
        $p->execute([$productId]);
        $product = $p->fetch();
        if (!$product || $product['stock'] < $qty) throw new DomainException("Not enough stock");

        $pdo->prepare("INSERT INTO orders (customer_id, ordered_on, status) VALUES (?, '2026-06-01', 'pending')")->execute([$customerId]);
        $orderId = (int)$pdo->lastInsertId();
        $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)")
            ->execute([$orderId, $productId, $qty, $product['price']]);
        $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$qty, $productId]);

        $pdo->commit();                 // all three changes happen together...
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();               // ...or none of them do
        throw $e;
    }
}
$stockOf = function (int $id) use ($pdo) {
    $s = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $s->execute([$id]);
    return $s->fetchColumn();
};

echo "order ", placeOrder($pdo, 1, 3, 2), ", lamp stock now ", $stockOf(3), "\n";
try { placeOrder($pdo, 1, 10, 1); } catch (DomainException $e) { echo $e->getMessage(), "\n"; }
echo "orders: ", $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(), "\n";
