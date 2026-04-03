<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$format = isset($_GET['format']) ? strtolower($_GET['format']) : 'csv';

$departments = ["CSE(AI&ML)", "CSE", "ISE", "ECE", "EEE", "AIDS"];

// Fetch all main categories
$main_categories = [];
$sql = "SELECT DISTINCT main_category FROM budget_report ORDER BY main_category";
$res = $conn->query($sql);
while ($row = $res->fetch_assoc()) {
    $main_categories[] = $row['main_category'];
}

// Prepare utilisation data
$utilisation = [];

foreach ($main_categories as $category) {
    foreach ($departments as $dept) {

        $q = "SELECT SUM(budget_sanctioned) as total_budget,
                     SUM(spent_amount) as total_spent
              FROM budget_report
              WHERE main_category='$category' AND dept='$dept'";

        $r = $conn->query($q)->fetch_assoc();

        $budget = floatval($r['total_budget']);
        $spent  = floatval($r['total_spent']);

        $percent = ($budget > 0) ? round(($spent / $budget) * 100, 2) : 0;

        $utilisation[$category][$dept] = $percent;
    }
}

// --------------------- CSV OUTPUT ---------------------
if ($format === 'csv') {

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="utilisation_report.csv"');

    $output = fopen("php://output", "w");

    // Header row
    $header = array_merge(["Main Category"], $departments);
    fputcsv($output, $header);

    // Data rows
    foreach ($main_categories as $cat) {
        $row = [$cat];

        foreach ($departments as $dept) {
            $row[] = $utilisation[$cat][$dept] . "%";
        }

        fputcsv($output, $row);
    }

    fclose($output);
    exit();
}

// --------------------- EXCEL OUTPUT ---------------------
if ($format === 'excel') {

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"utilisation_report.xls\"");

    // Header row
    echo implode("\t", array_map(fn($v) => '="'.$v.'"', array_merge(["Main Category"], $departments))) . "\n";

    // Data rows
    foreach ($main_categories as $cat) {
        $row = [$cat];

        foreach ($departments as $dept) {
            $row[] = $utilisation[$cat][$dept] . "%";
        }

        echo implode("\t", array_map(fn($v) => '="'.$v.'"', $row)) . "\n";
    }

    exit();
}

echo "Invalid format.";
