<?php

require '../FILES/Food/product.php';
require '../FILES/Sport/product.php';

$food = new Food\Product("Pork",2,10);
$sport = new Sport\Product("Shoes",10,2);

echo "Food total : " . $food->calculate_total() . "<br>";
echo "Sport total : " . $sport->calculate_total() . "<br>";