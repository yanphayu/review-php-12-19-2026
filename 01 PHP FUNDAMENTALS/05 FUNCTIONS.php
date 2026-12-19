
<?php 
// ------------------------
function myFun1(){
    echo "This is function no param and no return<br>";
}
myFun1();
echo '<hr>';

// ------------------------
function myFun2($param){
    echo "This is function have param and no return<br>";
    echo "Param : " . $param . '<br>';
}
myFun2("Good morning");
echo '<hr>';

// ------------------------
function myFun3($param){
    return "This is function have param and return<br>"
         . "Param : " . $param . '<br>';
}
echo myFun3("God damn");
echo '<hr>';

// ------------------------
$myFun4 = function(){
    echo "This is anonymous function<br>";
};
$myFun4();
echo '<hr>';

// ------------------------
$myFun5 = fn() => "This is arrow function but nahh it's return always<br>";
echo $myFun5();
?>