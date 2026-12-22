<?php 
class ATM{
    private $balance;

    public function getBalance(){
        return $this->balance;
    }

    public function setBalance($balance){
        if($balance < 0){
            $this->balance = 0;
        }
        else{
            $this->balance = $balance;
        }
    }

    public function __construct($balance)
    {
        $this->setBalance($balance);
    }
}

$aceleda = new ATM(-100);
echo "Balance : " . $aceleda->getBalance() . "<br>";

$aceleda->setBalance(100);
echo "Balance : " . $aceleda->getBalance() . "<br>";
?>