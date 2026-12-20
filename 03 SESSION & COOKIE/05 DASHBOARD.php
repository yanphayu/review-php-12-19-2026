
<?php 
session_start();

if(!isset($_SESSION['name'])){
    header('Location: 03 LOGIN.html');
    exit;
}

echo 'Welcome to dashboard ' . htmlspecialchars($_SESSION['name']);

?>