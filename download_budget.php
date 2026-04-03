<?php
session_start();
include "db.php";

$dept = $_SESSION['dept'];
$format = isset($_GET['format']) ? $_GET['format'] : 'csv';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Fetch matching records
$sql = "SELECT * FROM budget_report WHERE dept='$dept'";
if (!empty($search)) {
    $sql .= " AND sub_item LIKE '%$search%'";
}
$sql .= " ORDER BY main_category, sub_category, id";

$result = mysqli_query($conn, $sql);

if ($format == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="budget_report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Main Category', 'Sub Category', 'Sub Item', 'Sanctioned', 'Spent', 'Balance', '% Utilization']);

    while ($row = mysqli_fetch_assoc($result)) {
        $balance = $row['budget_sanctioned'] - $row['spent_amount'];
        $percent = ($row['budget_sanctioned'] > 0) ? round(($row['spent_amount'] / $row['budget_sanctioned']) * 100, 2) : 0;

        fputcsv($output, [
            $row['main_category'],
            $row['sub_category'],
            $row['sub_item'],
            $row['budget_sanctioned'],
            $row['spent_amount'],
            $balance,
            $percent . '%'
        ]);
    }
    fclose($output);

} elseif ($format == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=budget_report.xls");

    echo "<table border='1'>
            <tr>
                <th>Main Category</th><th>Sub Category</th><th>Sub Item</th>
                <th>Sanctioned</th><th>Spent</th><th>Balance</th><th>% Utilization</th>
            </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        $balance = $row['budget_sanctioned'] - $row['spent_amount'];
        $percent = ($row['budget_sanctioned'] > 0) ? round(($row['spent_amount'] / $row['budget_sanctioned']) * 100, 2) : 0;

        echo "<tr>
            <td>{$row['main_category']}</td>
            <td>{$row['sub_category']}</td>
            <td>{$row['sub_item']}</td>
            <td>{$row['budget_sanctioned']}</td>
            <td>{$row['spent_amount']}</td>
            <td>{$balance}</td>
            <td>{$percent}%</td>
        </tr>";
    }

    echo "</table>";
} else {
    echo "Invalid format!";
}
