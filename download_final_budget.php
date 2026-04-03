<?php
session_start();
include "db.php";

// Get dept from session
$dept = $_SESSION['dept'];

// Check format
$format = isset($_GET['format']) ? strtolower($_GET['format']) : 'csv';

// Fetch data
$sql = "SELECT main_category,
               SUM(budget_sanctioned) AS total_sanctioned,
               SUM(spent_amount) AS total_spent,
               SUM(budget_sanctioned - spent_amount) AS total_balance
        FROM budget_report
        WHERE dept = '$dept'
        AND main_category IN ('Dept Recurring','Dept Nonrecurring','Skilllab Recurring','Skilllab Nonrecurring')
        GROUP BY main_category
        ORDER BY main_category";

$result = $conn->query($sql);

// Prepare data array
$data = [];
while ($row = $result->fetch_assoc()) {
    $percent = ($row['total_sanctioned'] > 0) ? round(($row['total_spent'] / $row['total_sanctioned']) * 100, 2) : 0;
    $data[] = [
        'Main Category' => $row['main_category'],
        'Sanctioned' => $row['total_sanctioned'],
        'Spent' => $row['total_spent'],
        'Balance' => $row['total_balance'],
        '% Utilization' => $percent . '%'
    ];
}

// Add final grand total
$final_sanctioned = 0;
$final_spent = 0;
$final_balance = 0;
foreach ($data as $d) {
    $final_sanctioned += $d['Sanctioned'];
    $final_spent += $d['Spent'];
    $final_balance += $d['Balance'];
}
$final_percent = ($final_sanctioned > 0) ? round(($final_spent / $final_sanctioned) * 100, 2) : 0;
$data[] = [
    'Main Category' => 'Final Grand Total',
    'Sanctioned' => $final_sanctioned,
    'Spent' => $final_spent,
    'Balance' => $final_balance,
    '% Utilization' => $final_percent . '%'
];

// Output CSV
if ($format == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="final_budget.csv"');

    $output = fopen('php://output', 'w');
    // Headers
    if (!empty($data)) {
        fputcsv($output, array_keys($data[0]));
    }
    // Data rows
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}

// Output Excel (simple tab-separated values)
if ($format == 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="final_budget.xls"');

    // Output headers
    if (!empty($data)) {
        echo implode("\t", array_keys($data[0])) . "\n";
    }
    // Output data
    foreach ($data as $row) {
        echo implode("\t", array_values($row)) . "\n";
    }
    exit();
}

// Invalid format
echo "Invalid format specified.";
