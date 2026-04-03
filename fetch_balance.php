<?php
session_start();
include "db.php";

if (isset($_POST['sub_item'], $_POST['sub_category'])) {
    $subItem = mysqli_real_escape_string($conn, $_POST['sub_item']);
    $subCategory = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $dept = isset($_SESSION['dept']) ? mysqli_real_escape_string($conn, $_SESSION['dept']) : '';

    // Fetch budget details for this sub item under the same department
    $query = "SELECT budget_sanctioned, spent_amount 
              FROM budget_report 
              WHERE sub_item = '$subItem' 
                AND sub_category = '$subCategory'
                AND dept = '$dept'
              LIMIT 1";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $balance = (float)$row['budget_sanctioned'] - (float)$row['spent_amount'];
        echo $balance;
    } else {
        echo 0;
    }
}
?>
