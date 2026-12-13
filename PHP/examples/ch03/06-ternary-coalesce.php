<?php
$score = 64;
echo $score >= 50 ? "pass" : "fail", "\n";

$nickname = "";
echo $nickname ?: "Guest", "\n";             // ?: replaces anything falsy
$user = ['score' => 0];
echo $user['score'] ?? 100, "\n";            // ?? replaces only missing or null
echo $user['score'] ?: 100, "\n";
echo $user['rank'] ?? 'unranked', "\n";
