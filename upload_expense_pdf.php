<?php
session_start();
include "db.php";
if (isset($_POST['expense_id']) && isset($_FILES['pdf_file'])) {
    $id = intval($_POST['expense_id']);
    if ($_FILES['pdf_file']['error'] === 0 && $_FILES['pdf_file']['type'] == "application/pdf") {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $newFile = $targetDir . time() . "_" . basename($_FILES["pdf_file"]["name"]);
        move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $newFile);
        mysqli_query($conn, "UPDATE expense_entries SET pdf='$newFile' WHERE id=$id LIMIT 1");
        header("Location: add_expenses.php?uploaded=1");
        exit();
    } else {
        echo "Invalid file.";
    }
}
?>