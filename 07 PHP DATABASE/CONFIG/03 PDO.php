<?php

$database_type = "mysql";
$localhost = "localhost";
$database = "php_db";
$username = "root";
$password = "1234";
$dsn = "$database_type:host=$localhost;dbname=$database";

$con = null;

try{
    $con = new PDO(
        $dsn,
        $username,
        $password
    );

    $con->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "<p>Connected successfully</p>";
}
catch(PDOException $e){
    echo "Connected failed: " . $e->getMessage();
}