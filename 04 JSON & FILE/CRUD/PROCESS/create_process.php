
<?php

$name = $_POST['name'] ?? "";

if(empty($name)){
    header("Location: ../APP/create.php");
    exit;
}

$users = json_decode(
    file_get_contents("../STORAGE/data.json"),
    true
);

array_push($users,['id'=>uniqid(),'name'=>$name]);

file_put_contents(
    "../STORAGE/data.json",
    json_encode($users,JSON_PRETTY_PRINT)
);
header("Location: ../APP/index.php");
exit;
