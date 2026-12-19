
<?php 
if(true){
    echo 'True' . '<br>';
}

echo '<hr>';

if(false){
    echo 'True' . '<br>';
}else{
    echo 'False' . '<br>';
}

echo '<hr>';

if(false){
    echo 'True' . '<br>';
}
else if(true){
    echo 'False True' . '<br>';
}
else{
    echo 'False' . '<br>';
}

echo '<hr>';

switch("admin"){
    case "instructor":
        echo 'Instructor' . '<br>';
        break;

    case 'admin':
        echo "Admin" . '<br>';
        break;

    default:
        echo "Who?" . '<br>';
}

echo '<hr>';

echo match(1){
    1 => 'Mon',
    2 => 'Tue',
    default => 'Day?'
} . '<br>';
?>