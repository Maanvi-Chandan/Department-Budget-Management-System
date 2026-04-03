<?php
session_start();
include "db.php";

if (isset($_POST['reset'])) {
    $eid = $_POST['eid'];
    $newpass = $_POST['newpass'];

    // Check if EID exists
    $sql = "SELECT * FROM admins WHERE eid='$eid'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {

        // Update password only for that EID
        $update = "UPDATE admins SET password='$newpass' WHERE eid='$eid'";
        if (mysqli_query($conn, $update)) {
            $success = "Password reset successfully for Department: $eid";
        } else {
            $error = "Error updating password!";
        }

    } else {
        $error = "Invalid EID!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-4">

                    <h4 class="text-center mb-4 text-gray-800">Reset HOD Password</h4>

                    <?php if (!empty($error)) { ?>
                        <div class="alert alert-danger text-center"><?= $error ?></div>
                    <?php } ?>

                    <?php if (!empty($success)) { ?>
                        <div class="alert alert-success text-center"><?= $success ?></div>
                    <?php } ?>

                    <form action="" method="POST">

                        <div class="form-group">
                            <input type="text" name="eid" class="form-control form-control-user"
                                   placeholder="Enter department(ex: aiml, cse, ise)" required>
                        </div>

                        <div class="form-group">
                            <input type="password" name="newpass" class="form-control form-control-user"
                                   placeholder="Enter New Password" required>
                        </div>

                        <input type="submit" name="reset"
                               class="btn btn-primary btn-user btn-block"
                               value="Reset Password">

                    </form>

                    <hr>
                    <div class="text-center">
                        <a class="small" href="index.php">Back to Login</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
