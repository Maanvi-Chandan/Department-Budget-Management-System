<?php
session_start();
include "db.php";

if (isset($_POST['sub_category'])) {
    $subCategory = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $dept = isset($_SESSION['dept']) ? mysqli_real_escape_string($conn, $_SESSION['dept']) : '';

    // Fetch sub-items belonging to this sub-category for the logged-in department
    $query = "SELECT sub_item 
              FROM budget_report 
              WHERE sub_category = '$subCategory' 
                AND dept = '$dept'
              ORDER BY id ASC";   // <-- FIX HERE (keeps same order)

    $result = mysqli_query($conn, $query);

    $options = "<option value=''>Select Sub Item</option>";
    $count = 1;

    while ($row = mysqli_fetch_assoc($result)) {
        $item = htmlspecialchars($row['sub_item']);
        $options .= "<option value='{$item}'>{$count}. {$item}</option>";
        $count++;
    }

    echo $options;
}
?>
