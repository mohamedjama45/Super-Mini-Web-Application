<?php

session_start();
include 'db.php';
include 'navbar.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$sql="select * from xogta";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>

<h3 class="text-center mt-4 fw-bold">Xogta Dadka Soo codsaday Safarada</h3>


    


    <table class="table table-bordered table-striped ms-3">
    <tr>
      
       
        <th>Phone</th>
        <th>Booska</th>
        <th>Meesha Aad ka safrayso</th>
        <th>Meesha Aad u safrayso</th>
        <th>Maalinta Aad safrayso</th>
        <th>Xiliga Aad baxayso</th>
        <th>Actions</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM xogta");

while($row = $result->fetch_assoc()){
    echo "<tr>";
    
   
    echo "<td>" . $row['phone_number'] . "</td>";
    echo "<td>" . $row['position'] . "</td>";
    echo "<td>" . $row['city_from'] . "</td>";
    echo "<td>" . $row['city_to'] . "</td>";
    echo "<td>" . $row['departure_day'] . "</td>";
    echo "<td>" . $row['departure_time'] . "</td>";

    echo "<td>

   <a class='btn btn-dark' href='update.php?id=".$row['id']."' role='button'>Update</a>

  <a class='btn btn-warning' href='delete.php?id=".$row['id']."' onclick=\"return confirm('Ma rabtaa inaad Delete dhahdo')\" role='button'>Delete</a>
    
    
   </td>";

    
    echo "</tr>";
}
?>
</table>


<script src="bootstrap.bundle.min.js"></script>
</body>
</html>



