
<?php

require '../FILES/product.php';// app will shutdown when file not found
// require '../FILES/product.php'; error redeclare

$product = new Product("coca",0.5,10);
echo "total : " . $product->calculate_total();

echo "<h1>Welcome</h1>";