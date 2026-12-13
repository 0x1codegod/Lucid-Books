<?php
$nums = [5, 12, 8, 130, 44];
sort($nums);  echo implode(" ", $nums), "\n";
rsort($nums); echo implode(" ", $nums), "\n";

$prices = ["notebook" => 800, "pen" => 150, "lamp" => 6500];
asort($prices);  echo json_encode($prices), "\n";     // sort by value, keep keys
arsort($prices); echo json_encode($prices), "\n";
ksort($prices);  echo json_encode($prices), "\n";     // sort by key

$people = [["n" => "Tunde", "age" => 31], ["n" => "Ada", "age" => 24], ["n" => "Ngozi", "age" => 27]];
usort($people, fn($a, $b) => $a["age"] <=> $b["age"]);
echo implode(", ", array_column($people, "n")), "\n";
