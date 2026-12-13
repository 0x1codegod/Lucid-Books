<?php
$hash = password_hash('choose-a-long-random-password', PASSWORD_DEFAULT);
echo strlen($hash) >= 60 ? "hash is long enough to store\n" : "too short\n";
var_dump(password_verify('choose-a-long-random-password', $hash));
var_dump(password_verify('wrong', $hash));
var_dump(password_get_info($hash)['algoName']);
var_dump(str_starts_with($hash, '$2y$'));
// Two hashes of the same password differ, because each has its own random salt:
var_dump($hash === password_hash('choose-a-long-random-password', PASSWORD_DEFAULT));
