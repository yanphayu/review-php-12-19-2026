
<?php 
class Student{
    public $name;
    public $dob;

    public function __construct($name = "unkown",$dob = "dd-mm-yyyy")
    {
        $this->name = $name;
        $this->dob  = $dob;
    }

    public function display(){
        echo $this->name . " : " . $this->dob . "<br>";
    }
}

$student1 = new Student("Yan Phayu","13-08-2007");
$student2 = new Student("Hong Houng","13-08-2008");
$student3 = new Student("Koy Jang","10-08-2006");
$student4 = new Student();

$student1->display();
$student2->display();
$student3->display();
$student4->display();
?>