<?php
require_once '../CONFIG/03 PDO.php';

try{
    if(!$con){
        throw new Exception("Database connected failed");
    }

    $sql = "create table if not exists users(
        user_id int primary key auto_increment,
        user_name varchar(100) not null
    )";

    $stmt = $con->prepare($sql);

    $stmt->execute();

    echo "<p>Created successfully</p>";
}
catch(PDOException $e){
    echo "Query failed: " . $e->getMessage();
}
catch(Exception $e){
    echo "Connected failed: " . $e->getMessage();
}