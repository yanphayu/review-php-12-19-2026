<?php 
$user_id = $_POST['user_id']??"";
if(empty($user_id)){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete</title>
</head>
<body>
    <h2>Delete</h2>
    <hr>
    <span>Delete id: <?= $user_id ?></span>
    <form action="../PROCESS/delete_process.php" method="post">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <button type="submit">Yes</button>
    </form>
    <a href="index.php">Cancel</a>
</body>
</html>