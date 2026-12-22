<?php

include '../FILES/product.php';
// include '../FILES/product.php'; will error because redeclare

$product = new Product("coca",0.5,10);
echo "total : " . $product->calculate_total();

echo "<h1>Welcome</h1>";