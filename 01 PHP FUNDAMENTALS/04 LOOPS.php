
<?php
for($i = 0; $i < 5; $i++){
    echo $i . ' ';
}

echo '<hr>';

$i = 0;
while($i < 5){
    echo $i . ' ';
    $i++;
}

echo '<hr>';

$i = 0;
do{
    echo $i . ' ';
    $i++;
}while($i < 5);

echo '<hr>';

$nums = [10,20,30,40,50];
foreach($nums as $value){
    echo $value . '<br>';
}
foreach($nums as $index => $value){
    echo $index . " : " . $value . '<br>';
}

?>