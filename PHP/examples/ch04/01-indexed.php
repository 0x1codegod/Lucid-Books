<?php
$fruits = ["mango", "orange", "pawpaw"];
echo $fruits[0], " ", $fruits[2], " ", count($fruits), "\n";
$fruits[] = "banana";                 // add at the end
$fruits[1] = "lime";                  // change one
echo implode(", ", $fruits), "\n";
echo end($fruits), " ", $fruits[array_key_last($fruits)], "\n";
unset($fruits[0]);                    // remove: positions are NOT renumbered
print_r($fruits);
print_r(array_values($fruits));       // renumber from 0
echo $fruits[9] ?? "no item 9", "\n";
