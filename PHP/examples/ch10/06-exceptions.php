<?php
declare(strict_types=1);

class OutOfStockException extends RuntimeException {}

function reserve(int $stock, int $qty): int
{
    if ($qty > $stock) throw new OutOfStockException("Wanted $qty, have $stock");
    return $stock - $qty;
}
try {
    echo reserve(5, 2), "\n";
    echo reserve(5, 9), "\n";
    echo "not reached\n";
} catch (OutOfStockException $e) {
    echo "Caught: ", $e->getMessage(), "\n";
} catch (Exception $e) {
    echo "Other\n";
} finally {
    echo "finally always runs\n";
}
try { intdiv(1, 0); } catch (DivisionByZeroError $e) { echo $e->getMessage(), "\n"; }
try { (function (int $x) {})("abc"); } catch (TypeError $e) { echo "TypeError caught\n"; }
