<?php

require '../FILES/Food/product.php';
require '../FILES/Sport/product.php';

use Food\Product as FoodProduct;
use Sport\Product as SportProduct;

$food = new FoodProduct("Pork",2,150);
$sport = new SportProduct("Shoes",10,20);

echo "Food total : " . $food->calculate_total() . "<br>";
echo "Sport total : " . $sport->calculate_total() . "<br>";