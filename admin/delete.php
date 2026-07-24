<?php
require_once 'handle.php';
if (isset($_GET["id"])){
    $uid = trim($_GET["id"]);
    $db= new handle();
    $stmt=$db->tosql()->prepare('delete from new where uid=?');
    $stmt->execute([$uid]);
    if (($stmt->rowCount())>0){
        header("Location: index.php");
        exit();
    }else{
        echo 'Error in deletion ';
    }
}
?>