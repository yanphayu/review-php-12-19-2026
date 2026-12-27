<?php

$con = null;

try{
    $con = new PDO(
        'mysql:host=localhost;dbname=php_db',
        'root',
        '1234'
    );

    $sql = 'select * from users';

    $stmt = $con->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($users as $user){
        echo "{$user['user_id']} : {$user['user_name']}<br>";
    }
}
catch(PDOException $e){
    echo $e->getMessage();
}