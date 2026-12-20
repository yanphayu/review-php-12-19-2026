
<?php 
setcookie('key','value',time()+3600,"/");
// setcookie('key','',time()-3600,"/");// reset

echo $_COOKIE['key'];

?>