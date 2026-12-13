<?php
declare(strict_types=1);
$product = ['id' => 1, 'name' => 'Notebook A5', 'price' => 800.5, 'tags' => ['paper', 'school'], 'note' => null, 'inStock' => true];
echo json_encode($product), "\n";
echo json_encode($product, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
echo json_encode([1, 2, 3]), json_encode([]), json_encode(new stdClass), json_encode([1 => 'a']), "\n";
echo json_encode("Café ₦"), " ", json_encode("Café ₦", JSON_UNESCAPED_UNICODE), "\n";

$back = json_decode('{"name":"Pen","qty":"5","dims":{"w":2}}', true);       // true => arrays
var_dump($back['dims']['w'], $back['qty']);
$obj = json_decode('{"name":"Pen"}');                                      // default => objects
echo $obj->name, "\n";
var_dump(json_decode('{bad json}'), json_last_error_msg());
try {
    json_decode('{bad json}', true, 512, JSON_THROW_ON_ERROR);              // prefer exceptions
} catch (JsonException $e) {
    echo "JsonException: ", $e->getMessage(), "\n";
}
