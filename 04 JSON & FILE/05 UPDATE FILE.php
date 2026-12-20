
<?php 
$data = file_get_contents("00 JSON.json");
$users = json_decode($data,true);

foreach($users as &$user){
    if($user['name'] == 'Haha'){
        $user['name'] = 'Hong';
    }
}

file_put_contents("00 JSON.json",json_encode($users,JSON_PRETTY_PRINT));

?>