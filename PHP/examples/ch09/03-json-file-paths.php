<?php
declare(strict_types=1);
// basename() strips any directory part, which stops "../../etc/passwd" tricks.
$upload = "../../etc/passwd";
echo basename($upload), "\n";

$base = sys_get_temp_dir() . '/lucid-safe';
@mkdir($base);
file_put_contents("$base/a.txt", "ok");
function safeRead(string $base, string $name): ?string
{
    $path = realpath($base . '/' . $name);                       // resolves ../ and symlinks
    if ($path === false || !str_starts_with($path, realpath($base) . DIRECTORY_SEPARATOR)) {
        return null;                                             // outside the folder: refuse
    }
    return file_get_contents($path);
}
var_dump(safeRead($base, 'a.txt'), safeRead($base, '../lucid-safe/../../etc/passwd'));
unlink("$base/a.txt");
rmdir($base);
