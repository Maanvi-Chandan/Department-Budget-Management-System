<?php
session_start();
include "db.php";

if (isset($_POST['user'], $_POST['password'])) {
    $user = trim($_POST['user']);
    $pass = trim($_POST['password']);

    // Prepared statement for security
    $stmt = $conn->prepare("SELECT * FROM admins WHERE eid = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // ✅ Store sessions
        $_SESSION['user'] = strtoupper($row['name']);      // user-friendly display
        $_SESSION['role'] = strtoupper($row['role']);      // standard format

        // ⭐ FIX APPLIED — Store department in UPPERCASE to avoid mismatches
        $_SESSION['dept'] = strtoupper($row['dept']);      

        echo "<script>
                alert('LOGIN SUCCESSFUL !!!');
                window.location.href='dashboard.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('INVALID USERNAME OR PASSWORD !!!');
                window.location.href='index.php';
              </script>";
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
