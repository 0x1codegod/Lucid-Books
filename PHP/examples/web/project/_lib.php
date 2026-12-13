<?php
declare(strict_types=1);
require __DIR__ . '/../../config.php';

session_start();

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES); }

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfCheck(): void
{
    $expected = (string)($_SESSION['csrf'] ?? '');
    // An empty expected token must never match an empty submitted one.
    if ($expected === '' || !hash_equals($expected, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Forbidden');
    }
}

const CATEGORIES = ['Stationery', 'Electronics', 'Home', 'Bags'];

/** Validate the add-product form. Returns [clean values, errors]. */
function validateProduct(array $in): array
{
    $clean = [
        'name'     => trim((string)($in['name'] ?? '')),
        'category' => (string)($in['category'] ?? ''),
        'price'    => filter_var($in['price'] ?? null, FILTER_VALIDATE_FLOAT),
        'stock'    => filter_var($in['stock'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]),
    ];
    $errors = [];
    if ($clean['name'] === '' || mb_strlen($clean['name']) > 80) $errors['name'] = 'Name is required (80 characters at most).';
    if (!in_array($clean['category'], CATEGORIES, true))       $errors['category'] = 'Choose a category from the list.';
    if ($clean['price'] === false || $clean['price'] < 0)       $errors['price'] = 'Price must be a number, zero or more.';
    if ($clean['stock'] === false)                              $errors['stock'] = 'Stock must be a whole number, zero or more.';
    return [$clean, $errors];
}
