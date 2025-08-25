<?php
session_start();
include 'db.php';

$username=$_POST['username'];
$password=$_POST['password'];

$sql="select * from users where username='$username' and password= '$password'";
$result=$conn->query($sql);

if($result->num_rows> 0){
    $row=$result->fetch_assoc();

    $_SESSION['username']=$row['username'];
    
      $_SESSION['role']=$row['role'];

      if($row['role'] == 'admin'){
        header("location:admin.php");
      }elseif($row['role'] == 'darawal'){
           header("location:darawal.php");
      }
      exit();
}else{
       header("location:form.php");  
}

$conn->close();


?>
