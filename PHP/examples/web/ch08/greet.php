<?php
declare(strict_types=1);
// GET data arrives in $_GET. Never print it without escaping.
$name = trim($_GET['name'] ?? 'stranger');
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Greeting</title></head>
<body><h1>Hello, <?= htmlspecialchars($name, ENT_QUOTES) ?>!</h1></body></html>
