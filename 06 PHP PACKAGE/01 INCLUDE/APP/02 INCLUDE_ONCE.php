
<?php
// no error because include only one time
include_once '../FILES/product.php';
include_once '../FILES/product.php';

$product = new Product("coca",0.5,10);
echo "total : " . $product->calculate_total();