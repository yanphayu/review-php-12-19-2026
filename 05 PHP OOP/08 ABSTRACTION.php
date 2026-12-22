<?php

abstract class Vehicle{
    public $brand;

    public function __construct($brand = 'unkown')
    {
        $this->brand = $brand;
    }

    abstract public function action();
}

class Car extends Vehicle{
    public function action()
    {
        echo $this->brand . " is starting.<br>";
    }
}

class Moto extends Vehicle{
    public function action()
    {
        echo $this->brand . " is starting.<br>";
    }
}

$car = new Car("Toyota");
$car->action();

$moto = new Moto("Honda");
$moto->action();

$vehicles = [
    new Car("Tesla"),
    new Moto("Beat")
];

foreach($vehicles as $vehicle){
    $vehicle->action();
}