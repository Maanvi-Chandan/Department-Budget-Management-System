<?php
session_start();
include "db.php";

if (isset($_POST['admin_login'])) {

    $pass = $_POST['admin_password'];

    // Check admin credentials
    $sql = "SELECT * FROM admins WHERE role='admin' AND password='$pass'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {

        $_SESSION['admin'] = "loggedin";
        header("Location: admin_dashboard.php");
        exit();

    } else {
        echo "<script>
                alert('Incorrect Admin Password!');
                window.location='index.php';
              </script>";
    }
}
?>
