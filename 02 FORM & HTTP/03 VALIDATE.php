
<?php 
if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $text = $_POST['text'] ?? "";

    if(empty($text)){
        echo "No text";
    }
    else{
        echo htmlspecialchars($text);
    }
}

?>