<?php
declare(strict_types=1);
require __DIR__ . '/_lib.php';

$errors = [];
$old = ['name' => '', 'category' => '', 'price' => '', 'stock' => '0'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    [$clean, $errors] = validateProduct($_POST);
    $old = array_map(fn($v) => (string)($v === false ? '' : $v), $clean) + $old;
    $old['price'] = (string)($_POST['price'] ?? '');
    $old['stock'] = (string)($_POST['stock'] ?? '');

    if (!$errors) {
        $stmt = db()->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute([$clean['name'], $clean['category'], $clean['price'], $clean['stock']]);
        $_SESSION['flash'] = 'Added "' . $clean['name'] . '".';
        header('Location: /web/project/index.php', true, 303);
        exit;
    }
    http_response_code(422);
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Add a product</title></head>
<body>
<h1>Add a product</h1>
<?php foreach ($errors as $field => $msg): ?><p class="error" data-field="<?= e($field) ?>"><?= e($msg) ?></p><?php endforeach ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
  <input name="name" value="<?= e($old['name']) ?>">
  <select name="category">
    <?php foreach (CATEGORIES as $c): ?><option<?= $old['category'] === $c ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach ?>
  </select>
  <input name="price" value="<?= e($old['price']) ?>">
  <input name="stock" value="<?= e($old['stock']) ?>">
  <button>Save</button>
</form>
</body>
</html>
