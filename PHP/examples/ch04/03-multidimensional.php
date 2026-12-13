<?php
$menu = [
    ["dish" => "Jollof rice", "price" => 1500, "tags" => ["rice", "spicy"]],
    ["dish" => "Pounded yam", "price" => 2200, "tags" => ["swallow"]],
    ["dish" => "Suya",        "price" =>  800, "tags" => ["grill", "spicy"]],
];
echo $menu[1]["dish"], " costs ", $menu[1]["price"], "\n";
echo $menu[0]["tags"][1], "\n";
foreach ($menu as $item) {
    echo str_pad($item["dish"], 14), number_format($item["price"]), "\n";
}
echo array_sum(array_column($menu, "price")), "\n";
print_r(array_column($menu, "price", "dish"));
