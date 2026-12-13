<?php
$name = "Amaka";
$age = 19;
$Name = "A different variable";      // names are case sensitive

echo "Hello, $name. You are $age.\n";        // double quotes: variables are filled in
echo 'Hello, $name.' . "\n";                  // single quotes: printed exactly as written

$user = ['city' => 'Abuja'];
echo "City: {$user['city']}\n";
echo "Same name, different case: $Name\n";

$age = $age + 1;                              // variables can change
echo "Next year: $age\n";
