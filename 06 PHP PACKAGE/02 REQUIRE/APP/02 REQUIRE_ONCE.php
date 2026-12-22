
<?php

require_once '../FILES/product.php';// app will shutdown when file not found
require_once '../FILES/product.php';// no error redeclare

$product = new Product("coca",0.5,10);
echo "total : " . $product->calculate_total();

echo "<h1>Welcome</h1>";