
<?php

$id = $_POST['user_id'] ?? "";
$name = $_POST['name'] ?? "";

if(empty($id) || empty($name)){
    header("Location: ../APP/update.php");
    exit;
}

$users = json_decode(
    file_get_contents("../STORAGE/data.json"),
    true
);

foreach($users as &$user){
    if($user['id'] == $id){
        $user['name'] = $name;
    }
}

file_put_contents(
    "../STORAGE/data.json",
    json_encode($users,JSON_PRETTY_PRINT)
);
header("Location: ../APP/index.php");
exit;
