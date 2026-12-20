
<?php 
session_start();

$fix_name = "Yu";
$fix_pass = "1234";

$name = $_POST['name'] ?? "";
$pass = $_POST['password'] ?? "";

if($_POST['name'] == $fix_name && $_POST['password'] == '1234'){
    $_SESSION['name'] = $_POST['name'];
    header('Location: 05 DASHBOARD.php');
    exit;
}
else{
    $_SESSION['credential'] = 'Wrong name or password.';
    header('Location: 03 LOGIN.php');
    exit;
}

?>