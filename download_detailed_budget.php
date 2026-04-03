<?php
session_start();
include "db.php";

$format = $_GET['format'] ?? 'csv';
$dept   = $_GET['dept'] ?? '';

$departments = ["CSE(AI&ML)", "CSE", "ISE", "ECE", "EEE", "AIDS"];

function getDeptSummary($conn, $deptName) {
    $sql = "SELECT 
                SUM(budget_sanctioned) AS total_sanctioned,
                SUM(spent_amount) AS total_spent,
                SUM(budget_sanctioned - spent_amount) AS total_balance
            FROM budget_report
            WHERE dept=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $deptName);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getDetailed($conn, $deptName) {
    $sql = "SELECT main_category, sub_category, sub_item,
                   budget_sanctioned, spent_amount,
                   (budget_sanctioned - spent_amount) AS balance
            FROM budget_report
            WHERE dept=?
            ORDER BY main_category, sub_category, sub_item";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $deptName);
    $stmt->execute();
    return $stmt->get_result();
}

$data = [];

# ===========================
# MODE 1 → ALL DEPARTMENTS
# ===========================
if ($dept == "") {

    $header = ["Metrics"];
    foreach ($departments as $d) $header[] = $d;
    $data[] = $header;

    $row1 = ["Total Sanctioned"];
    $row2 = ["Total Spent"];
    $row3 = ["Total Balance"];

    foreach ($departments as $d) {
        $s = getDeptSummary($conn, $d);
        $row1[] = $s['total_sanctioned'];
        $row2[] = $s['total_spent'];
        $row3[] = $s['total_balance'];
    }

    $data[] = $row1;
    $data[] = $row2;
    $data[] = $row3;

    $filename = "detailed_budget_all_departments";
}

# ===========================
# MODE 2 → SINGLE DEPARTMENT
# EXACT TABLE WITH SUBTOTALS
# ===========================
else {

    $result = getDetailed($conn, $dept);

    $data[] = ["Main Category", "Sub Category", "Sub Item", "Sanctioned", "Spent", "Balance", "% Utilisation"];

    $currentMain = "";
    $currentSub = "";

    $subSan = $subSpent = $subBal = 0;
    $mainSan = $mainSpent = $mainBal = 0;

    while ($row = $result->fetch_assoc()) {

        $main = $row["main_category"];
        $sub  = $row["sub_category"];

        if ($main !== $currentMain && $currentMain != "") {
            $data[] = ["", "Sub Total", "", $subSan, $subSpent, $subBal, ""];
            $data[] = ["Main Total", $currentMain, "", $mainSan, $mainSpent, $mainBal, ""];
            $data[] = [""];
            $subSan = $subSpent = $subBal = 0;
            $mainSan = $mainSpent = $mainBal = 0;
        }

        if ($sub !== $currentSub && $currentSub != "") {
            $data[] = ["", "Sub Total", "", $subSan, $subSpent, $subBal, ""];
            $data[] = [""];
            $subSan = $subSpent = $subBal = 0;
        }

        if ($main !== $currentMain) {
            $data[] = ["MAIN: $main", "", "", "", "", "", ""];
            $currentMain = $main;
            $currentSub = "";
        }

        if ($sub !== $currentSub) {
            $data[] = ["", "SUB: $sub", "", "", "", "", ""];
            $currentSub = $sub;
        }

        $san = $row["budget_sanctioned"];
        $spent = $row["spent_amount"];
        $bal = $row["balance"];

        $subSan += $san;     $subSpent += $spent;     $subBal += $bal;
        $mainSan += $san;    $mainSpent += $spent;    $mainBal += $bal;

        $percent = ($san > 0) ? round(($spent / $san) * 100, 2) : 0;

        $data[] = [
            "",
            "",
            $row["sub_item"],
            $san,
            $spent,
            $bal,
            $percent."%"
        ];
    }

    # Final subtotals
    $data[] = ["", "Sub Total", "", $subSan, $subSpent, $subBal, ""];
    $data[] = ["Main Total", $currentMain, "", $mainSan, $mainSpent, $mainBal, ""];

    $filename = "detailed_budget_" . preg_replace("/[^A-Za-z0-9]/", "_", $dept);
}

# ===========================
# EXPORT CSV
# ===========================
if ($format == "csv") {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=$filename.csv");
    $out = fopen("php://output", "w");
    foreach ($data as $row) fputcsv($out, $row);
    fclose($out);
    exit;
}

# ===========================
# EXPORT EXCEL (TSV)
# ===========================
if ($format == "excel") {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=$filename.xls");
    foreach ($data as $row) echo implode("\t", $row) . "\n";
    exit;
}

echo "Invalid format";
?>
