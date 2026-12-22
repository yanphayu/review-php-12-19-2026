<?php
require_once '../config/database.php';

$users = null;
try{
    if(!$con){
        throw new Exception("Database connected failed");
    }

    $sql = "SELECT * FROM users";

    $stmt = $con->prepare($sql);

    $stmt->execute();

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
catch(PDOException $e){
    echo "<p>Query failed: ".$e->getMessage()."</p>";
}
catch(Exception $e){
    echo "<p>Connected failed: ".$e->getMessage()."</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
    <style>form{display: inline-block;}</style>
</head>
<body>
    <h3 align="center">CRUD DATABASE</h3>
    <hr>
    <h4 align="center"><a href="create.php">Create</a></h4>
    <hr>
    <table border="1" align="center" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
        <?php 
        foreach($users as $user){
            echo '
            <tr>
                <td>'.$user['user_id'].'</td>
                <td>'.$user['user_name'].'</td>
                <td>
                    <form method="post" action="update.php">
                        <input type="hidden" name="field_id" value="'.$user['user_id'].'">
                        <input type="hidden" name="field_name" value="'.$user['user_name'].'">
                        <button>Update</button>
                    </form>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="field_id" value="'.$user['user_id'].'">
                        <input type="hidden" name="field_name" value="'.$user['user_name'].'">
                        <button>Delete</button>
                    </form>
                </td>
            </tr>
            ';
        }
        ?>
    </table>
</body>
</html>