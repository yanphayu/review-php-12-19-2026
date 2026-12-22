<?php

require_once '../CONFIG/03 PDO.php';

try{
    if(!$con){
        throw new Exception("Database connected failed");
    }

    // $sql = "INSERT INTO users(user_name) VALUE(?)";
    $sql = "INSERT INTO users(user_name) VALUE(:name)";

    $stmt = $con->prepare($sql);

    // $stmt->execute(["user_".uniqid().""]);
    // $stmt->execute([
    //     ":name" => "user_".uniqid()
    // ]);
    $stmt->bindValue(":name","user_".uniqid(),PDO::PARAM_STR);
    $stmt->execute();

    echo "<p>Inserted successfully</p>";
}
catch(PDOException $e){
    echo "Query failed: " . $e->getMessage();
}
catch(Exception $e){
    echo "Connected failed: " . $e->getMessage();
}