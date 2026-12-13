<?php
try {
    echo intdiv(10, 0);
} catch (DivisionByZeroError $e) {
    echo get_class($e), ": ", $e->getMessage(), "\n";
}

try {
    undefined_function();
} catch (Error $e) {
    echo get_class($e), ": ", $e->getMessage(), "\n";
}

echo "The script keeps going.\n";
