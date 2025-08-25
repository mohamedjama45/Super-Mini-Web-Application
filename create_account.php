<?php

session_start();

if(!isset($_SESSION['username'])){
  header("location:login.php");
  exit();
}

include 'db.php';
include 'navbar.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $username=$_POST['username'];
  $password=$_POST['password'];
  $role=$_POST['role'];

  $sql="insert into users(username,password,role) values ('$username','$password','$role')";
  $result=$conn->query($sql);
}

$conn->close();



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
</head>
<body>

<div class="container mt-5 d-flex justify-content-center align-items-center">
    <div class="row w-100 ">
        <div class="col-lg-6 col-md-12 col-sm-12">
             <form method="post">
                <div class="card shadow">
                  <div class="card-body">
                    <h2>Create Account</h2>
                    <label class="form-label" for="username">username</label>
                    <input type="text"name=username class="form-control">
                    <label class="form-label" for="password">Password</label>
                    <input type="text"name=password class="form-control">
                    <label class="form-label" for="role">Role</label>
                    <select name="role" id="" class="form-control">
                        <option value="admin">admin</option>
                        <option value="darawal">darawal</option>
                    </select>
                    <button type="submit" class="btn btn-dark mt-4 w-100">Submit</button>
                  </div>
                </div>
             </form>
        </div>
    </div>
</div>

    
</body>
</html>