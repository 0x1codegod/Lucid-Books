<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
$pdo = db();

function page(PDO $pdo, int $page, int $perPage = 5): array
{
    $stmt = $pdo->prepare("SELECT id, name FROM products ORDER BY id LIMIT :n OFFSET :off");
    $stmt->bindValue(':n', $perPage, PDO::PARAM_INT);                 // LIMIT needs real integers
    $stmt->bindValue(':off', ($page - 1) * $perPage, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
$total = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
echo "pages: ", (int)ceil($total / 5), "\n";
foreach ([1, 3] as $n) echo "page $n: ", implode(", ", array_column(page($pdo, $n), 'name')), "\n";
