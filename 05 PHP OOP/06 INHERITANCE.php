
<?php 
class Phone{
    public $speaker;

    public function __construct($speaker = 'jbl')
    {
        $this->speaker = $speaker;
    }

    public function speaker_action(){
        return $this->speaker . " use for listen to music and call.";
    }
}
class Apple extends Phone{
    public $password;

    public function __construct($speaker = 'jbl',$password = '4pin')
    {
        parent::__construct($speaker);
        $this->password = $password;
    }

    public function password_action(){
        return $this->password . " use for unlock phone's password.";
    }
}

$apple = new Apple("samsung","face id");
echo $apple->speaker_action() . "<br>";
echo $apple->password_action() . "<br>";
?>