<?php
$a = null;
$b = 0;
$c = "";
var_dump(isset($a), isset($b), is_null($a));
var_dump(empty($a), empty($b), empty($c), empty("0"), empty("a"));
$user = ['name' => 'Tunde'];
echo $user['city'] ?? 'unknown city', "\n";          // ?? is "use this if missing or null"
$config = null;
echo $config?->host ?? 'no host', "\n";                // ?-> stops safely on null
$name ??= "Guest";
echo $name, "\n";
