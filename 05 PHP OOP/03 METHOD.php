<?php

class Product{
    public $name;
    public $qty;
    public $price;

    public function calculate_total(){
        return $this->qty * $this->price;
    }
}

$p1 = new Product();

$p1->name = "coca";
$p1->qty  = 100;
$p1->price= 0.6;
$total = $p1->calculate_total();

echo 'Name : ' . $p1->name . "<br>";
echo 'Qty  : ' . $p1->qty . "<br>";
echo 'Price: ' . $p1->price . "$<br>";
echo 'Total: ' . $total . "$<br>";