
<?php 
$users = json_decode(
    file_get_contents('../STORAGE/data.json'),
    true
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h2 align="center">CRUD</h2>
    <hr>
    <h3 align="center"><a href="create.php">Create</a></h3>
    <hr>
    <table align="center" border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>ACTION</th>
        </tr>
        
        <?php 
        foreach($users as $user){
            echo '
            <tr>
                <td>'.$user['id'].'</td>
                <td>'.$user['name'].'</td>
                <td>
                    <form action="update.php" method="post" style="display: inline;">
                        <input type="hidden" name="user_id" value="'.$user['id'].'">
                        <button>UPDATE</button>
                    </form>
                    <form action="delete.php" method="post" style="display: inline;">
                        <input type="hidden" name="user_id" value="'.$user['id'].'">
                        <button>DELETE</button>
                    </form>
                </td>
            </tr>
            ';
        }
        ?>
    </table>
</body>
</html>