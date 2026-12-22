<?php

$localhost = "localhoSt";
$username = "root";
$password = "";
$database = "learn_php";

$con = null;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $con = new mysqli(
        $localhost,
        $username,
        $password,
        $database
    );

    echo "Connected successfully";
} catch (mysqli_sql_exception $e) {
    echo "Connected failed: " . $e->getMessage();
}