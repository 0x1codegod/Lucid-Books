<?php
$nums = [5, 12, 8, 130, 44];
var_dump(in_array(8, $nums), in_array("8", $nums, true), array_search(130, $nums));
echo array_sum($nums), " ", max($nums), " ", min($nums), "\n";
print_r(array_slice($nums, 1, 3));
$items = ["a", "b", "c", "d"];
array_splice($items, 1, 2, ["X"]);        // at 1, remove 2, insert "X"
echo implode(",", $items), "\n";
array_push($items, "e", "f");
echo array_pop($items), array_shift($items), "\n";
array_unshift($items, "first");
echo implode(",", $items), "\n";
print_r(array_merge([1, 2], [3, 4]));
print_r(array_unique([3, 1, 3, 2, 1]));
print_r(range(1, 10, 3));
print_r(array_reverse([1, 2, 3]));
print_r(array_chunk([1, 2, 3, 4, 5], 2));
