<?php
declare(strict_types=1);
$dir  = sys_get_temp_dir() . '/lucid-ch09';
@mkdir($dir);
$file = "$dir/notes.txt";

file_put_contents($file, "first line\n", LOCK_EX);                 // create or overwrite
file_put_contents($file, "second line\n", FILE_APPEND | LOCK_EX);  // add to the end
echo file_get_contents($file);
echo count(file($file, FILE_IGNORE_NEW_LINES)), " lines, ", filesize($file), " bytes\n";
var_dump(file_exists($file), is_dir($dir), pathinfo($file, PATHINFO_EXTENSION));
var_dump(@file_get_contents("$dir/missing.txt"));
unlink($file);
rmdir($dir);
