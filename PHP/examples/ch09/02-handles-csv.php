<?php
declare(strict_types=1);
$path = sys_get_temp_dir() . '/lucid-products.csv';

$out = fopen($path, 'w');
fputcsv($out, ['name', 'price']);
fputcsv($out, ['Notebook, A5', 800]);       // fputcsv quotes the comma for you
fputcsv($out, ['Pen', 150]);
fclose($out);
echo file_get_contents($path);

$in = fopen($path, 'r');
$header = fgetcsv($in);
while (($row = fgetcsv($in)) !== false) {
    $item = array_combine($header, $row);
    echo "{$item['name']} => {$item['price']}\n";
}
fclose($in);
unlink($path);
