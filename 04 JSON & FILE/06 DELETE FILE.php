
<?php 
$data = file_get_contents("00 JSON.json");
$users = json_decode($data,true);

$users = array_filter($users,function ($value) {
    return $value['name'] != 'Hong';
});

$users = array_values($users);

file_put_contents("00 JSON.json",json_encode($users,JSON_PRETTY_PRINT));
?>