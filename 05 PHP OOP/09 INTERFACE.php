
<?php
interface Engine{
    public function startEngine();
}
interface Musice{
    public function startMusic();
}
class Car implements Engine,Musice{
    public function startEngine()
    {
        echo "Engine is starting.<br>";        
    }
    public function startMusic()
    {
        echo "Music is playing.<br>";
    }
}

$car = new Car();
$car->startEngine();
$car->startMusic();