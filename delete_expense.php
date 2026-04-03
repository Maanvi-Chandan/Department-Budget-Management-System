<?php
session_start();
include "db.php";

if (isset($_POST['expense_id'], $_POST['sub_item'], $_POST['spent_amount'])) {

    $id = intval($_POST['expense_id']);
    $sub_item = mysqli_real_escape_string($conn, $_POST['sub_item']);
    $spent = floatval($_POST['spent_amount']);
    $pdf = $_POST['pdf_file'] ?? '';
    $dept = isset($_SESSION['dept']) ? mysqli_real_escape_string($conn, $_SESSION['dept']) : '';

    // 1️⃣ Delete the expense entry from expense_entries table
    $delete_sql = "DELETE FROM expense_entries 
                   WHERE id = $id 
                     AND dept = '$dept' 
                   LIMIT 1";
    mysqli_query($conn, $delete_sql);

    // 2️⃣ Rollback spent amount in budget_report for this department
    $update_sql = "UPDATE budget_report 
                   SET spent_amount = GREATEST(spent_amount - $spent, 0)
                   WHERE sub_item = '$sub_item'
                     AND dept = '$dept'
                   LIMIT 1";
    mysqli_query($conn, $update_sql);

    // 3️⃣ Delete uploaded PDF if it exists
    if (!empty($pdf) && file_exists($pdf)) {
        unlink($pdf);
    }

    // 4️⃣ Confirmation and redirect
    echo "<script>
        alert('Expense entry deleted successfully!');
        window.location.href='add_expenses.php';
    </script>";
    exit;
}
?>
