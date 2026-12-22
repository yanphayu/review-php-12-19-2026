
<?php 
class Phone{
    public $name = "";

    public function call(){
        echo $this->name . " is calling<br>";
    }
}

$oppo = new Phone();
$vivo = new Phone();

$oppo->name = "Oppo A9";
$vivo->name = "Vivo y90";

$oppo->call();
$vivo->call();
?>