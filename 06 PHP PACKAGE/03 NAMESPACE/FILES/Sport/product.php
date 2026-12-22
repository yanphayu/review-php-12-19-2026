<?php
namespace Sport;

class Product{
    public $name;
    public $price;
    public $qty;

    public function __construct($name = "unkown",$price = 0.00,$qty = 0)
    {
        $this->name = $name;
        $this->price = $price;
        $this->qty = $qty;
    }

    public function calculate_total(){
        return $this->price * $this->qty;
    }
}