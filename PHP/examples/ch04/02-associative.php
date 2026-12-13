<?php
$student = ["name" => "Ngozi", "age" => 20, "city" => "Enugu"];
echo $student["name"], " is ", $student["age"], "\n";
$student["level"] = 200;
unset($student["city"]);
foreach ($student as $key => $value) {
    echo "$key = $value\n";
}
var_dump(array_key_exists("age", $student), isset($student["city"]));
print_r(array_keys($student));
print_r(array_flip(["a" => 1, "b" => 2]));
