<?php
$loggedIn = true;
$isAdmin = false;
var_dump($loggedIn && $isAdmin, $loggedIn || $isAdmin, !$loggedIn, $loggedIn xor $isAdmin);

$a = true and false;       // careful: "and" binds more weakly than "="
$b = (true and false);
$c = true && false;
var_dump($a, $b, $c);       // use && and || to avoid surprises

function expensive(): bool { echo "(called)"; return true; }
var_dump(false && expensive());   // short-circuit: the right side never runs
var_dump(true || expensive());
