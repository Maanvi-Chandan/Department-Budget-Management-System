<?php
session_start();
include "db.php";

$dept = $_SESSION['dept'] ?? 'Unknown';
$ay   = $_SESSION['ay'] ?? '2025-26';
$format = isset($_GET['format']) ? strtolower($_GET['format']) : 'csv';

// ✅ Fetch SkillLab Nonrecurring records for this dept & academic year
$sql = "SELECT sub_category, sub_item, budget_sanctioned, spent_amount, 
        (budget_sanctioned - spent_amount) AS balance,
        (CASE WHEN budget_sanctioned>0 THEN ROUND((spent_amount/budget_sanctioned)*100,2) ELSE 0 END) AS percent_utilization
        FROM budget_report
        WHERE main_category='Skilllab Nonrecurring' AND dept=? AND ay=?
        ORDER BY sub_category, id";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $dept, $ay);
$stmt->execute();
$result = $stmt->get_result();

// Prepare data array
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'Sub Category' => $row['sub_category'],
        'Sub Item' => $row['sub_item'],
        'Sanctioned' => $row['budget_sanctioned'],
        'Spent' => $row['spent_amount'],
        'Balance' => $row['balance'],
        '% Utilization' => $row['percent_utilization'] . '%'
    ];
}

// ---------------- CSV Output ----------------
if ($format == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="skilllab_nonrecurring_budget.csv"');

    $output = fopen('php://output', 'w');
    if (!empty($data)) {
        fputcsv($output, array_keys($data[0]));
    }
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}

// ---------------- Excel Output ----------------
if ($format == 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="skilllab_nonrecurring_budget.xls"');

    if (!empty($data)) {
        // Excel header row (force text)
        echo implode("\t", array_map(fn($v) => '="'.$v.'"', array_keys($data[0]))) . "\n";
    }

    foreach ($data as $row) {
        $escaped = array_map(fn($v) => '="'.$v.'"', array_values($row));
        echo implode("\t", $escaped) . "\n";
    }
    exit();
}

// Invalid format fallback
echo "Invalid format.";
