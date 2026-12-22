
<?php 
class Greet{
    public static function greet($time){
        echo "Good " . $time . "<br>";
    }
}

Greet::greet('morning');

?>