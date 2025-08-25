<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>

 


<div class="container d-flex justify-content-center align-items-center vh-100">

     
    
 <div class="row w-100">
    
   <div class="col-lg-4 col-md-12 col-sm-12 mx-auto">
    <div class="card shadow mt-5 me-3">
        <h1 class="text-center mt-3">Login</h1>
      <div class="card-body">
         <form action="login.php" method="post">
            <label for="username" class="form-label">username</label>
            <input type="text" class="form-control" id="username" name="username" >
             <label for="username" class="form-label">password</label>
            <input type="text" class="form-control" id="password" name="password" >
            
            <div class="text-center">
                <button type="submit" class="btn btn-dark mt-3 justify-content-center">Submit</button>
            </div>

         </form>
      </div>
    </div>

   </div>
 
 </div>
</div>




 <script src="bootstrap.bundle.min.js"></script>    
</body>
</html>