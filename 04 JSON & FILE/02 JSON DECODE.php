
<?php 
$json = '[ { "id": 101, "name": "Yu" }, { "id": 102, "name": "Yong" } ]';

$users = json_decode($json,true);

foreach($users as $user){
    echo $user['id'] . ' : ' . $user['name'] . '<br>';
}

?>