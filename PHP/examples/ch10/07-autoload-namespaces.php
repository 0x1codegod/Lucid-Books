<?php
declare(strict_types=1);

use Lucid\Shop\Cart;

// A minimal PSR-4 style autoloader: the namespace Lucid\Shop\Cart lives in _src/Lucid/Shop/Cart.php
spl_autoload_register(function (string $class): void {
    echo "autoload: $class\n";
    $file = __DIR__ . '/_src/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) require $file;
});

echo "before use\n";
$cart = (new Cart())->add('NB-1', 2)->add('PEN-9');
echo $cart->count(), " items in ", Cart::class, "\n";
