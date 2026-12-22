<?php

$con = null;

try{
    $con = new PDO(
        'mysql:localhost=localhost;dbname=php_db',
        'root',
        '1234'
    );
}
catch(PDOException $e){
    echo "<p>Connected failed: ".$e->getMessage()."</p>";
}