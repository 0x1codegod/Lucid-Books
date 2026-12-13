<?php
var_dump(5 == "5", 5 === "5", 5 != "5", 5 !== "5");
var_dump(0 == "a", "1" == "01", "10" == "1e1", 100 == "1e2");
var_dump(null == false, null === false, [] == false);
var_dump(1 <=> 2, 2 <=> 2, 3 <=> 2);       // the "spaceship": -1, 0 or 1
var_dump("apple" < "banana", "10" < "9", 10 < 9);
