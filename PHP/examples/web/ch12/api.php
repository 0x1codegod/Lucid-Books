<?php
declare(strict_types=1);
require __DIR__ . '/../../config.php';

function respond(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body, JSON_UNESCAPED_SLASHES);
    exit;
}

$pdo    = db();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null) {
        $s = $pdo->prepare("SELECT id, name, category, price, stock FROM products WHERE id = ?");
        $s->execute([$id]);
        $row = $s->fetch();
        if (!$row) respond(404, ['error' => 'Product not found']);
        $row['price'] = (float)$row['price'];
        respond(200, ['data' => $row]);
    }
    $rows = $pdo->query("SELECT id, name, price FROM products ORDER BY id LIMIT 3")->fetchAll();
    respond(200, ['data' => array_map(fn($r) => ['id' => (int)$r['id'], 'name' => $r['name'], 'price' => (float)$r['price']], $rows)]);
}

if ($method === 'POST') {
    if (!str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        respond(415, ['error' => 'Send JSON']);
    }
    try {
        $in = json_decode(file_get_contents('php://input'), true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        respond(400, ['error' => 'Invalid JSON']);
    }
    $name  = trim((string)($in['name'] ?? ''));
    $price = filter_var($in['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $errors = [];
    if ($name === '') $errors['name'] = 'Required';
    if ($price === false || $price < 0) $errors['price'] = 'Must be zero or more';
    if ($errors) respond(422, ['error' => 'Validation failed', 'fields' => $errors]);

    $pdo->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, 'Uncategorised', ?, 0)")->execute([$name, $price]);
    respond(201, ['data' => ['id' => (int)$pdo->lastInsertId(), 'name' => $name, 'price' => $price]]);
}

header('Allow: GET, POST');
respond(405, ['error' => 'Method not allowed']);
