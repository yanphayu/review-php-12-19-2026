<?php

require_once '../config/database.php';

$field_id = $_POST['field_id'] ?? '';
$field_name = $_POST['field_name'] ?? '';

if(empty($field_id) || empty($field_name)){
    header('Location: ../app/update.php');
    exit;
}

try{
    if(!$con){
        throw new Exception("Database connected failed");
    }

    $sql = '
    UPDATE users
    SET user_name = :name
    WHERE user_id = :id
    ';

    $stmt = $con->prepare($sql);

    $stmt->bindParam(":id",$field_id,PDO::PARAM_INT);
    $stmt->bindParam(":name",$field_name,PDO::PARAM_STR);

    $stmt->execute();

    header('Location: ../app/index.php');
    exit;
}
catch(PDOException $e){
    echo "<p>Query failed: ".$e->getMessage()."</p>";
}
catch(Exception $e){
    echo "<p>Connected failed: ".$e->getMessage()."</p>";
}