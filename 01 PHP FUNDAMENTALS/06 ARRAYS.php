
<?php 
$indexArr = ["str",10,9.99,true];
foreach($indexArr as $index => $value){
    echo $index . ' : ' . $value . '<br>';
}
echo '<hr>';


$assArr = [
    "name" => "Yan Phayu",
    "dob" => "13-08-2027"
];
foreach($assArr as $key => $value){
    echo $key . ' : ' . $value . '<br>';
}
echo '<hr>';


$multiArr = [
    [
        "name" => "Yan Phayu",
        "dob" => "13-08-2027"
    ],
    [
        "name" => "Rasmus Lerdorf",
        "dob" => "22-11-1968"
    ]
];
foreach($multiArr as $arr){
    echo $arr['name'] . ' : ' . $arr['dob'] . '<br>';
}
echo '<hr>';


[$myStr,$myInt,$myFloat,$myBool] = $indexArr;
echo $myStr . ',' .
     $myInt . ',' .
     $myFloat . ',' .
     $myBool . '<br>';
echo '<hr>';


$a = [1,2,3];
$b = [4,5,6];
$result = [...$a,...$b];
print_r($result);
?>