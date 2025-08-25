<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
    exit();
}


include 'navbar.php';
include 'db.php';

$sql="select * from users";


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report</title>
     <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>



<div class="container mt-5" >
    <div class="row g-5">
        
     <div class="col-lg-3 col-md-12 col-sm-12">
       <div class="card border border-black border-3">
        <div class="card-body">
          <h5 class="card-title text-center">Total User Accounts</h5>
          <h1 class="card-text text-center"><?= $conn->query("select count(username) from users")->fetch_row() [0] ?> </h1>
        </div>
       </div>
     </div>


      <div class="col-lg-3 col-md-12 col-sm-12">
       <div class="card border border-black border-3">
        <div class="card-body">
          <h5 class="card-title text-center">Total Kuraasta La qabsaday</h5>
          <h1 class="card-text text-center"><?= $conn->query("select count(position) from xogta")->fetch_row() [0] ?> </h1>
        </div>
       </div>
     </div>

      <div class="col-lg-3 col-md-12 col-sm-12">
       <div class="card border border-black border-3">
        <div class="card-body">
          <h5 class="card-title text-center">Total Dadka soo codsaday</h5>
          <h1 class="card-text text-center"><?= $conn->query("select count(phone_number) from xogta")->fetch_row() [0] ?> </h1>
        </div>
       </div>
     </div>
    
    
    
    
    
    </div>

</div>
  


<script src="bootstrap.bundle.min.js"></script>
</body>
</html>