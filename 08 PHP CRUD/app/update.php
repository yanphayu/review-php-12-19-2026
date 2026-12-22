<?php

$field_id = $_POST['field_id'] ?? '';
$field_name = $_POST['field_name'] ?? '';

if(empty($field_id) || empty($field_name)){
    header('Location: index.php');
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
    <h3 align="center">Update</h3>
    <hr>
    <form action="../process/update.php" method="post" align="center">
        <input type="hidden" name="field_id" value="<?= $field_id ?>">
        <input type="text" name="field_name" value="<?= $field_name ?>" placeholder="New name">
        <button>Update</button>
    </form>
    <hr>
    <h4 align="center"><a href="index.php">Back</a></h4>
</body>
</html>