<?php
session_start();
include "db.php";

$dept = $_SESSION['dept'];
$ay = "2025-26";

$format = isset($_GET['format']) ? $_GET['format'] : 'csv';

// Fetch expenses for this dept
$result = mysqli_query($conn, "SELECT * FROM expense_entries WHERE dept='$dept' ORDER BY id DESC");

if ($format == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="expenses.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['SL No.', 'Sub Category', 'Sub Item', 'Balance', 'Spent Amount', 'Dept', 'AY', 'Details', 'PDF', 'Created At']);

    $sl = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $sl++,
            $row['sub_category'],
            $row['sub_item'],
            $row['balance'],
            $row['spent_amount'],
            $row['dept'],
            $row['ay'],
            $row['details'],
            $row['pdf'],
            $row['created_at']
        ]);
    }
    fclose($output);

} elseif ($format == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=expenses.xls");

    echo "<table border='1'>";
    echo "<tr><th>SL No.</th><th>Sub Category</th><th>Sub Item</th><th>Balance</th><th>Spent Amount</th><th>Dept</th><th>AY</th><th>Details</th><th>PDF</th><th>Created At</th></tr>";
    $sl = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$sl}</td>
            <td>{$row['sub_category']}</td>
            <td>{$row['sub_item']}</td>
            <td>{$row['balance']}</td>
            <td>{$row['spent_amount']}</td>
            <td>{$row['dept']}</td>
            <td>{$row['ay']}</td>
            <td>{$row['details']}</td>
            <td>{$row['pdf']}</td>
            <td>{$row['created_at']}</td>
        </tr>";
        $sl++;
    }
    echo "</table>";
} else {
    echo "Invalid format!";
}
