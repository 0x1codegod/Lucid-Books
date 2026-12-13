<?php
$name = "ada lovelace";
echo strlen($name), " ", strtoupper($name), " ", ucwords($name), "\n";
echo substr($name, 0, 3), " ", str_replace("a", "A", $name), "\n";
var_dump(str_contains($name, "love"), str_starts_with($name, "ada"), str_ends_with($name, "x"));
echo trim("  padded  "), "|", strrev("abc"), "|", str_repeat("ab", 3), "\n";
print_r(explode(" ", $name));
echo implode(", ", ["one", "two", "three"]), "\n";
echo sprintf("%s paid %05.1f naira (%d%%)", "Tunde", 12.5, 50), "\n";
echo number_format(1234567.891, 2), " ", number_format(1234567.891, 2, ',', '.'), "\n";
echo strlen("é"), " ", mb_strlen("é"), "\n";      // bytes versus characters

$text = <<<TEXT
Heredoc: {$name} keeps its
line breaks and variables.
TEXT;
echo $text, "\n";
echo <<<'RAW'
Nowdoc: $name is not replaced.
RAW;
echo "\n";
