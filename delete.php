<?php


include 'db.php';

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $conn->query("delete from xogta where id=$id");
}

header("location:admin.php");
exit();

?>