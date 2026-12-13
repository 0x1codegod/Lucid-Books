<?php
declare(strict_types=1);
require __DIR__ . '/_lib.php';

$pdo = db();

$q    = trim((string)($_GET['q'] ?? ''));
$page = max(1, (int)filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['default' => 1]]));
$per  = 5;

$count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ?");
$count->execute(['%' . $q . '%']);
$total = (int)$count->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min($page, $pages);

$stmt = $pdo->prepare("SELECT id, name, category, price, stock FROM products WHERE name LIKE :q ORDER BY id LIMIT :n OFFSET :o");
$stmt->bindValue(':q', '%' . $q . '%');
$stmt->bindValue(':n', $per, PDO::PARAM_INT);
$stmt->bindValue(':o', ($page - 1) * $per, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Lucid Catalogue</title></head>
<body>
<h1>Lucid Catalogue</h1>
<?php if ($flash): ?><p class="flash"><?= e($flash) ?></p><?php endif ?>
<form method="get"><input name="q" value="<?= e($q) ?>"><button>Search</button></form>
<table>
<?php foreach ($products as $p): ?>
  <tr><td><?= e($p['name']) ?></td><td><?= e($p['category']) ?></td><td><?= number_format((float)$p['price'], 2) ?></td><td><?= (int)$p['stock'] ?></td></tr>
<?php endforeach ?>
<?php if (!$products): ?><tr><td>No products match "<?= e($q) ?>".</td></tr><?php endif ?>
</table>
<p>Page <?= $page ?> of <?= $pages ?> (<?= $total ?> products) · <a href="add.php">Add a product</a></p>
</body>
</html>
