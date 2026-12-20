<?php

$data = file_get_contents("00 JSON.json");
$users = json_decode($data,true);

foreach($users as $user){
    echo $user['id'] . ' : ' . $user['name'] . '<br>';
}

