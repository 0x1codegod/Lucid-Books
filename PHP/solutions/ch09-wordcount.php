<?php
declare(strict_types=1);
$path = sys_get_temp_dir() . '/lucid-words.txt';
file_put_contents($path, "the cat and the hat and the bat");
$counts = array_count_values(str_word_count(strtolower((string)file_get_contents($path)), 1));
arsort($counts);
foreach (array_slice($counts, 0, 3, true) as $word => $n) echo "$word: $n\n";
unlink($path);
