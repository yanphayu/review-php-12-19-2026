<?php

$user_id = $_POST['user_id'] ?? "";

if(empty($user_id)){
    header("Location: ../APP/update.php");
    exit;
}

$users = json_decode(
    file_get_contents("../STORAGE/data.json"),
    true
);

$users = array_filter($users,function ($value) use ($user_id) {
    return $value['id'] != $user_id;
});

$users = array_values($users);

file_put_contents(
    "../STORAGE/data.json",
    json_encode($users,JSON_PRETTY_PRINT)
);
header("Location: ../APP/index.php");
exit;
