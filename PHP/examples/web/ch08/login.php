<?php
declare(strict_types=1);
// Passwords: store only a hash, check with password_verify().
$stored = password_hash('choose-a-long-random-password', PASSWORD_DEFAULT);   // normally read from the database

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (password_verify((string)($_POST['password'] ?? ''), $stored)) {
        session_regenerate_id(true);               // new session id after login blocks session fixation
        $_SESSION['user'] = 'ada';
        exit("Logged in as ada\n");
    }
    http_response_code(401);
    exit("Wrong password\n");
}
echo isset($_SESSION['user']) ? "Hello {$_SESSION['user']}\n" : "Not logged in\n";
