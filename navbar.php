<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin View</title>
     <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-warning sticky-top">
        <div class="container">

            <a href="" class="navbar-brand text-black fw-bold fs-3">Company</a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainMenu">
                <img src="menus-removebg-preview.png" alt="" style="height: 35px;">
            </button>

            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav mx-auto">
                   <li class="nav-item">
                    <a href="admin.php" class="nav-link text-dark fw-bold ">Dashboard</a>
                   </li>
                   <li class="nav-item">
                    <a href="create_account.php" class="nav-link text-dark fw-bold">Create Account</a>
                   </li>
                   <li class="nav-item">
                    <a href="" class="nav-link text-dark fw-bold">Notifications</a>
                   </li>
                   <li class="nav-item">
                    <a href="report.php" class="nav-link text-dark fw-bold">Report</a>
                   </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                  <li class="nav-item">
                    <a href="logout.php" class="btn btn-dark fw-bold pb-2">Logout</a>
                  </li>
                </ul>

            </div>

        </div>

    </nav>


 <script src="bootstrap.bundle.min.js"></script>
</body>
</html>