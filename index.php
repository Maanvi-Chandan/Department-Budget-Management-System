<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Budget Management - Login</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-7 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <h1 class="h4 text-gray-900">Welcome to Budget Management System</h1>
                    </div>

                    <!-- USER LOGIN FORM -->
                    <form action="check.php" method="POST">
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user" name="user" placeholder="Username" required>
                        </div>

                        <div class="form-group">
                            <input type="password" class="form-control form-control-user" name="password" placeholder="Password" required>
                        </div>

                        <input class="btn btn-info btn-user btn-block" type="submit" name="login" value="Log In">
                    </form>

                    <hr>

                    <!-- FORGOT PASSWORD -->
                    <div class="text-center mb-3">
                        <a href="forgot.php" class="btn btn-sm btn-light">Forgot Password</a>
                    </div>

                    <!-- ⭐ ADMIN LOGIN BUTTON -->
                    <div class="text-center mt-3">
                        <button class="btn btn-warning btn-user btn-block" data-toggle="modal" data-target="#adminModal">
                            Admin Login
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- ⭐ ADMIN LOGIN MODAL -->
<div class="modal fade" id="adminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Admin Login</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <form action="admin_check.php" method="POST">
                    <div class="form-group">
                        <input type="password" name="admin_password"
                               class="form-control form-control-user"
                               placeholder="Enter Admin Password"
                               required>
                    </div>

                    <input type="submit" name="admin_login"
                           class="btn btn-primary btn-user btn-block"
                           value="Login as Admin">
                </form>
            </div>

        </div>
    </div>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

</body>
</html>
