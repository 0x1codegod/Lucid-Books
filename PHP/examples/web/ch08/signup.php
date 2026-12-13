<?php
declare(strict_types=1);
session_start();

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES); }

$errors = [];
$old = ['name' => '', 'email' => '', 'age' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']  = trim((string)($_POST['name']  ?? ''));
    $old['email'] = trim((string)($_POST['email'] ?? ''));
    $old['age']   = trim((string)($_POST['age']   ?? ''));

    if ($old['name'] === '' || mb_strlen($old['name']) > 60) $errors[] = 'Name is required (60 characters at most).';
    if (filter_var($old['email'], FILTER_VALIDATE_EMAIL) === false) $errors[] = 'Enter a valid email address.';
    if (filter_var($old['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 13, 'max_range' => 120]]) === false) $errors[] = 'Age must be a whole number from 13 to 120.';

    if (!$errors) {
        $_SESSION['flash'] = 'Welcome, ' . $old['name'] . '!';
        header('Location: /web/ch08/signup.php', true, 303);     // Post/Redirect/Get
        exit;
    }
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Sign up</title></head>
<body>
<?php if ($flash): ?><p class="flash"><?= e($flash) ?></p><?php endif ?>
<?php foreach ($errors as $err): ?><p class="error"><?= e($err) ?></p><?php endforeach ?>
<form method="post" action="/web/ch08/signup.php">
  <input name="name" value="<?= e($old['name']) ?>">
  <input name="email" value="<?= e($old['email']) ?>">
  <input name="age" value="<?= e($old['age']) ?>">
  <button>Join</button>
</form>
</body></html>
