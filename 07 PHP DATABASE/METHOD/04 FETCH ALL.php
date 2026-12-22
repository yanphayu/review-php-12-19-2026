<?php

require_once '../CONFIG/03 PDO.php';

try{
    if(!$con){
        throw new Exception("Database connected failed");
    }

    $sql = "SELECT * FROM users";

    $stmt = $con->prepare($sql);

    $stmt->execute();

    $users = $stmt->fetchALL(PDO::FETCH_ASSOC);

    foreach($users as $user){
        foreach($user as $key=>$value){
            echo $key . " : " . $value . "<br>";
        }
    }
}
catch(PDOException $e){
    echo "Query failed: " . $e->getMessage();
}
catch(Exception $e){
    echo "Connected failed: " . $e->getMessage();
}