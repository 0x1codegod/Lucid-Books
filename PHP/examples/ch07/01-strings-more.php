<?php
$csv = "ada,24,Abuja";
[$name, $age, $city] = explode(",", $csv);
echo ucfirst($name), " ($age) lives in $city\n";
echo str_pad("7", 3, "0", STR_PAD_LEFT), " ", wordwrap("The quick brown fox", 10, "\n", true), "\n";
echo ucfirst(strtolower("HELLO")), " ", lcfirst("World"), " ", nl2br("a\nb"), "\n";
echo similar_text("World", "Word"), " ", levenshtein("kitten", "sitting"), " ", strcmp("a", "b"), "\n";
var_dump(preg_match('/^\d{4}-\d{2}-\d{2}$/', '2026-12-25'));
echo preg_replace('/\s+/', ' ', "too    many   spaces"), "\n";
echo strtr("Hi NAME", ["NAME" => "Amaka"]), " ", substr_count("banana", "a"), " ", ucwords("hello wide world"), "\n";
echo htmlspecialchars('<a href="x">Tom & Jerry</a>'), "\n";
echo md5("lucid") === md5("lucid") ? "hashes match" : "no", "\n";
