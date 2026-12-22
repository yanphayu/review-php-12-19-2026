<?php
class Vehicle{
    public $brand;
    public $year;

    public function __construct($brand='unkown',$year='yyyy')
    {
        $this->brand = $brand;
        $this->year = $year;
    }

    public function toString($op = ',')
    {
        return $this->brand . $op . $this->year; 
    }
}
class Car extends Vehicle{
    public $color;

    public function __construct($brand = 'unkown', $year = 'yyyy',$color = 'transparent')
    {
        parent::__construct($brand, $year);
        $this->color = $color;
    }

    public function toString($op = ',')
    {
        return $this->brand . $op . $this->year . $op . $this->color; 
    }
}

$car1 = new Car("Toyota",2000,"lightgray");
$car2 = new Car("Tesla",2010,"black");

echo $car1->toString() . '<br>';
echo $car2->toString() . '<br>';
