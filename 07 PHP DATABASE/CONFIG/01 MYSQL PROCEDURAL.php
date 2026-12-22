<?php
$localhost = "localhost";
$username = "root";
$password = "";
$database = "learn_php";

$con = null;

try{
    $con = mysqli_connect(
        $localhost,
        $username,
        $password,
        $database
    );

    if(!$con){
        throw new Exception(mysqli_connect_errno());
    }

    echo "Connected successfully";
}catch(Exception $e){
    echo "Connected failed: " . $e->getMessage();
}