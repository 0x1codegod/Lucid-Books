<?php
declare(strict_types=1);
session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));      // one unguessable token per session
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sent = (string)($_POST['csrf'] ?? '');
    if (!hash_equals($_SESSION['csrf'], $sent)) {       // hash_equals compares in constant time
        http_response_code(403);
        exit("Forbidden: bad token\n");
    }
    exit("Saved\n");
}
?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
  <button>Save</button>
</form>
