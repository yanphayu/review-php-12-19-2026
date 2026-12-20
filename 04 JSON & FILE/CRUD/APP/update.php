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
    <title>Update</title>
</head>
<body>
    <h2>Update</h2>
    <hr>
    <span>update id: <?= $user_id ?></span>
    <form action="../PROCESS/update_process.php" method="post">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <input type="text" name="name" placeholder="name...">
        <button type="submit">Update</button>
    </form>
    <a href="index.php">Cancel</a>
</body>
</html>