<?php
require_once '../config/database.php';

$user_name = $_POST['field_name'] ?? '';

if(empty($user_name)){
    header('Location: ../app/create.php');
    exit;
}

try{
    if(!$con){
        throw new Exception("Database connected failed");
    }

    $sql = 'INSERT INTO users(user_name) value(:name)';

    $stmt = $con->prepare($sql);

    $stmt->bindParam(":name",$user_name,PDO::PARAM_STR);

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