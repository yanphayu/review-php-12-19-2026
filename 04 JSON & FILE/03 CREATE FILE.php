
<?php 
$data = file_get_contents("00 JSON.json");
$arr  = json_decode($data,true);

array_push($arr,['id'=>uniqid(),'name' => 'Yu']);

file_put_contents("00 JSON.json",json_encode($arr,JSON_PRETTY_PRINT));

?>