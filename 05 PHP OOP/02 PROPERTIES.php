
<?php 
class Person{
    public $id;
    public $name;
    public $dob;
}

$student = new Person();

$student->id   = 101;
$student->name = "Yan Phayu";
$student->dob  = "13-08-2007";

echo $student->id . "<br>";
echo $student->name . "<br>";
echo $student->dob . "<br>";
?>