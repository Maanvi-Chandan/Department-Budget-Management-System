<?php
session_start();
include "db.php";
$format = isset($_GET['format']) ? strtolower($_GET['format']) : 'csv';
$dept   = $_GET['dept'] ?? ''; 
$departments = ["CSE(AI&ML)", "CSE", "ISE", "ECE", "EEE", "AIDS"];
function getDeptDetailedTable($conn, $deptName) {
    $sql = "SELECT main_category,
                   SUM(budget_sanctioned) AS sanctioned,
                   SUM(spent_amount) AS spent,
                   SUM(budget_sanctioned - spent_amount) AS balance
            FROM budget_report
            WHERE dept = ?
            AND main_category IN ('Dept Recurring','Dept Nonrecurring','Skilllab Recurring','Skilllab Nonrecurring')
            GROUP BY main_category
            ORDER BY FIELD(main_category,
                'Dept Recurring',
                'Dept Nonrecurring',
                'Skilllab Recurring',
                'Skilllab Nonrecurring'
            )";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $deptName);
    $stmt->execute();
    return $stmt->get_result();
}
function getDeptFinalTotal($conn, $deptName) {
    $sql = "SELECT 
                SUM(budget_sanctioned) AS sanctioned,
                SUM(spent_amount) AS spent,
                SUM(budget_sanctioned - spent_amount) AS balance
            FROM budget_report
            WHERE dept = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $deptName);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
function getSummary($conn, $deptName) {
    $sql = "SELECT 
                SUM(budget_sanctioned) AS sanctioned,
                SUM(spent_amount) AS spent,
                SUM(budget_sanctioned - spent_amount) AS balance
            FROM budget_report
            WHERE dept = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $deptName);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
$data = [];
if ($dept != "") {
    $table = getDeptDetailedTable($conn, $dept);
    $final = getDeptFinalTotal($conn, $dept);
    $data[] = ["Main Category", "Sanctioned", "Spent", "Balance", "% Utilization"];
    while ($row = $table->fetch_assoc()) {
        $percent = ($row['sanctioned'] > 0)
                    ? round(($row['spent'] / $row['sanctioned']) * 100, 2)
                    : 0;
        $data[] = [
            $row['main_category'],
            $row['sanctioned'],
            $row['spent'],
            $row['balance'],
            $percent . "%"
        ];
    }
    $finalPercent = ($final['sanctioned'] > 0)
                    ? round(($final['spent'] / $final['sanctioned']) * 100, 2)
                    : 0;
    $data[] = [
        "Final Total",
        $final['sanctioned'],
        $final['spent'],
        $final['balance'],
        $finalPercent . "%"
    ];
    $filename = "overall_budget_" . preg_replace('/[^A-Za-z0-9]/', '_', $dept);
}
else {
    $header = ["Metrics"];
    foreach ($departments as $d) $header[] = $d;
    $data[] = $header;
    $row1 = ["Total Sanctioned"];
    $row2 = ["Total Spent"];
    $row3 = ["Total Balance"];
    foreach ($departments as $d) {
        $s = getSummary($conn, $d);
        $row1[] = $s['sanctioned'];
        $row2[] = $s['spent'];
        $row3[] = $s['balance'];
    }
    $data[] = $row1;
    $data[] = $row2;
    $data[] = $row3;
    $filename = "overall_budget_all_departments";
}
if ($format == "csv") {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename={$filename}.csv");

    $out = fopen("php://output", "w");
    foreach ($data as $row) fputcsv($out, $row);
    fclose($out);
    exit();
}
if ($format == "excel") {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename={$filename}.xls");

    foreach ($data as $row) {
        echo implode("\t", $row) . "\n";
    }
    exit();
}
echo "Invalid format.";
?>