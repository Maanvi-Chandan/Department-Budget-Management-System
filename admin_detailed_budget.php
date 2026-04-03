<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include "db.php";
$departments = ["CSE(AI&ML)", "CSE", "ISE", "ECE", "EEE", "AIDS"];
$selectedDept = $_GET['dept'] ?? '';
function getDetailedReport($conn, $deptName) {
    $sql = "SELECT main_category, sub_category, sub_item, budget_sanctioned, spent_amount,
                   (budget_sanctioned - spent_amount) AS balance
            FROM budget_report
            WHERE dept='$deptName'
            ORDER BY main_category, sub_category, sub_item";
    return $conn->query($sql);
}
function getDeptSummary($conn, $deptName) {
    $sql = "SELECT SUM(budget_sanctioned) AS total_sanctioned, 
                   SUM(spent_amount) AS total_spent,
                   SUM(budget_sanctioned - spent_amount) AS total_balance
            FROM budget_report
            WHERE dept='$deptName'";
    return $conn->query($sql)->fetch_assoc();
}
function getExpenseEntries($conn, $deptName) {
    $sql = "SELECT id, sub_category, sub_item, balance, spent_amount, dept, ay, details, pdf, created_at
            FROM expense_entries
            WHERE dept='$deptName'
            ORDER BY created_at DESC";
    return $conn->query($sql);
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Detailed Budget</title>
<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
<link href="css/sb-admin-2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .sidebar-custom{
        position:fixed;top:0;left:0;width:250px;height:100vh;
        background:#4e73df;padding-top:70px;color:white;
    }
    .sidebar-custom a{
        padding:12px 20px;margin:5px 10px;color:white;
        text-decoration:none;border-radius:6px;display:block;
    }
    .sidebar-custom a:hover{background:#3b5ecf;}
    #dept-box{display:block;}
    .dept-link{padding-left:40px;font-size:14px;}
    .content-wrapper{margin-left:250px;padding:20px;}
    .dept-summary table, .expense-table table{width:100%; border-collapse:collapse; margin-bottom:20px;}
    .dept-summary th, .dept-summary td, .expense-table th, .expense-table td{border:1px solid #ccc; padding:8px; text-align:center;}
    .dept-summary th, .expense-table th{background:#f0f0f0;}
    .main-header{background:#d1ecf1;font-weight:bold;font-size:18px;}
    .sub-header{background:#e2e3f3;font-weight:bold;}
    .subtotal-row{background:#f8d7da;font-weight:bold;}
    .maintotal-row{background:#c3e6cb;font-weight:bold;}
    .grandtotal-row{background:#b3d7ff;font-weight:bold;font-size:16px;}
</style>
<script>
function toggleDepts(){
    let b = document.getElementById("dept-box");
    b.style.display = (b.style.display==="block") ? "none" : "block";
}
document.addEventListener("DOMContentLoaded", ()=>{
    document.getElementById("dept-box").style.display = "block";
});
</script>
</head>
<body>
<div class="sidebar-custom">
    <div style="padding:15px 20px; font-weight:bold; font-size:16px; color:white;">
        ADMIN DASHBOARD
    </div>

    <a href="admin_dashboard.php"><i class="fas fa-chart-pie"></i> Overall Budget</a>

    <a href="admin_detailed_budget.php" class="active">
        <i class="fas fa-list"></i> Detailed Budget
    </a>
    <div id="dept-box">
        <?php foreach($departments as $d): ?>
            <a href="admin_detailed_budget.php?dept=<?=urlencode($d)?>" class="dept-link">
                <?= $d ?>
            </a>
        <?php endforeach; ?>
    </div>
    <a href="admin_utilisation.php"><i class="fas fa-balance-scale"></i> Utilisation Comparison</a>

    <a href="logout.php" style="display:block; padding:12px 20px; margin:10px; color:white; background:#e74a3b; text-align:center; text-decoration:none; border-radius:6px;">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>
<div class="content-wrapper">
<div class="container mt-4">

<h3 class="text-dark mb-4 text-center">Detailed Budget</h3>
<div style="text-align:right; margin-bottom:15px;">
    <div class="dropdown">
        <button class="btn btn-success dropdown-toggle" type="button" data-toggle="dropdown">
            Download
        </button>
        <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="download_detailed_budget.php?format=csv&dept=<?=urlencode($selectedDept)?>">CSV</a>
            <a class="dropdown-item" href="download_detailed_budget.php?format=excel&dept=<?=urlencode($selectedDept)?>">Excel</a>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($selectedDept == ''): ?>
    <h1 class="text-center text-primary mb-4" style="font-size:32px;font-weight:bold;">
        WELCOME TO DETAILED BUDGET PAGE
    </h1>
    <div class="dept-summary">
        <table>
            <thead>
                <tr>
                    <th>Metrics</th>
                    <?php foreach($departments as $dept): ?>
                        <th><?= $dept ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Total Sanctioned</th>
                    <?php foreach($departments as $dept):
                        $summary = getDeptSummary($conn, $dept); ?>
                        <td><?= number_format($summary['total_sanctioned'],2) ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th>Total Spent</th>
                    <?php foreach($departments as $dept):
                        $summary = getDeptSummary($conn, $dept); ?>
                        <td><?= number_format($summary['total_spent'],2) ?></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th>Total Balance</th>
                    <?php foreach($departments as $dept):
                        $summary = getDeptSummary($conn, $dept); ?>
                        <td><?= number_format($summary['total_balance'],2) ?></td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
        </table>
    </div>
    <div style="display:flex; justify-content:space-around; flex-wrap:wrap; margin-top:30px;">
    <?php foreach($departments as $dept):
        $summary = getDeptSummary($conn, $dept);
        $utilPercent = ($summary['total_sanctioned']>0) ? round(($summary['total_spent'] / $summary['total_sanctioned'])*100,2) : 0;
    ?>
        <div style="flex:0 0 15%; text-align:center; margin-bottom:20px;">
            <h6><?= $dept ?></h6>
            <canvas id="chart_<?= md5($dept) ?>" width="120" height="120"></canvas>
            <script>
            new Chart(document.getElementById("chart_<?= md5($dept) ?>"), {
                type: 'pie',
                data: {
                    labels: ['Utilised','Remaining'],
                    datasets: [{
                        data: [<?= $utilPercent ?>, <?= 100-$utilPercent ?>],
                        backgroundColor: ['#4e73df','#1cc88a']
                    }]
                },
                options: { responsive:false, plugins:{ legend:{ position:'bottom', labels:{boxWidth:10,font:{size:10}} } } }
            });
            </script>
        </div>
    <?php endforeach; ?>
    </div>
<?php else: ?>
    <?php $result = getDetailedReport($conn, $selectedDept); ?>
    <div class="card shadow mb-5">
        <div class="card-header bg-info text-white text-center">
            <h5 class="m-0 font-weight-bold"><?= $selectedDept ?></h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                    <?php
                    $currentMain = "";
                    $currentSub = "";
                    $subSan = $subSpent = $subBal = 0;
                    $mainSan = $mainSpent = $mainBal = 0;
                    $grandSan = $grandSpent = $grandBal = 0;
                    while ($row = $result->fetch_assoc()):
                        $main = $row["main_category"];
                        $sub  = $row["sub_category"];
                        $san = $row["budget_sanctioned"];
                        $spent = $row["spent_amount"];
                        $bal = $row["balance"];
                        if ($main !== $currentMain) {
                            if ($currentMain !== "") {
                                echo "<tr class='subtotal-row'>
                                        <td>Sub Total</td>
                                        <td>".number_format($subSan,2)."</td>
                                        <td>".number_format($subSpent,2)."</td>
                                        <td>".number_format($subBal,2)."</td>
                                        <td></td>
                                      </tr>";
                                echo "<tr class='maintotal-row'>
                                        <td>$currentMain</td>
                                        <td>".number_format($mainSan,2)."</td>
                                        <td>".number_format($mainSpent,2)."</td>
                                        <td>".number_format($mainBal,2)."</td>
                                        <td></td>
                                      </tr>";
                                echo "<tr><td colspan='5'>&nbsp;</td></tr>";
                            }
                            $mainSan = $mainSpent = $mainBal = 0;
                            $subSan = $subSpent = $subBal = 0;
                            echo "<tr class='main-header'><td colspan='5'>$main</td></tr>";
                            echo "<tr><td colspan='5'>&nbsp;</td></tr>";
                            $currentMain = $main;
                            $currentSub = "";
                        }
                        if ($sub !== $currentSub) {
                            if ($currentSub !== "") {
                                echo "<tr class='subtotal-row'>
                                        <td>Sub Total</td>
                                        <td>".number_format($subSan,2)."</td>
                                        <td>".number_format($subSpent,2)."</td>
                                        <td>".number_format($subBal,2)."</td>
                                        <td></td>
                                      </tr>";
                                echo "<tr><td colspan='5'>&nbsp;</td></tr>";
                            }
                            echo "<tr class='sub-header'><td colspan='5'>$sub</td></tr>";
                            echo "<tr class='table-secondary'>
                                    <th style='width:40%'>Sub Item</th>
                                    <th style='width:20%'>Sanctioned</th>
                                    <th style='width:20%'>Spent</th>
                                    <th style='width:20%'>Balance</th>
                                    <th style='width:10%'>%</th>
                                  </tr>";
                            $subSan = $subSpent = $subBal = 0;
                            $currentSub = $sub;
                        }
                        $subSan += $san;
                        $subSpent += $spent;
                        $subBal += $bal;
                        $mainSan += $san;
                        $mainSpent += $spent;
                        $mainBal += $bal;
                        $grandSan += $san;
                        $grandSpent += $spent;
                        $grandBal += $bal;
                        $util = ($san == 0) ? 0 : ($spent / $san) * 100;
                    ?>
                    <tr>
                            <td><?= $row["sub_item"] ?></td>
                            <td><?= number_format($san,2) ?></td>
                            <td><?= number_format($spent,2) ?></td>
                            <td><?= number_format($bal,2) ?></td>
                            <td><?= number_format($util,2) ?>%</td>
                        </tr>
                    <?php endwhile; ?>
                    <tr class="subtotal-row">
                        <td>Sub Total</td>
                        <td><?= number_format($subSan,2) ?></td>
                        <td><?= number_format($subSpent,2) ?></td>
                        <td><?= number_format($subBal,2) ?></td>
                        <td></td>
                    </tr>
                    <tr class="maintotal-row">
                        <td><?= $currentMain ?></td>
                        <td><?= number_format($mainSan,2) ?></td>
                        <td><?= number_format($mainSpent,2) ?></td>
                        <td><?= number_format($mainBal,2) ?></td>
                        <td></td>
                    </tr>
                    <tr><td colspan='5'>&nbsp;</td></tr>
                    <tr class="grandtotal-row">
                        <td>GRAND TOTAL</td>
                        <td><?= number_format($grandSan,2) ?></td>
                        <td><?= number_format($grandSpent,2) ?></td>
                        <td><?= number_format($grandBal,2) ?></td>
                        <td></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <?php $summary = getDeptSummary($conn, $selectedDept);
            $utilPercent = ($summary['total_sanctioned']>0) ? round(($summary['total_spent'] / $summary['total_sanctioned'])*100,2) : 0; ?>
            <div style="max-width:400px;margin:20px auto;">
                <canvas id="chart_<?= md5($selectedDept) ?>"></canvas>
                <script>
                new Chart(document.getElementById("chart_<?= md5($selectedDept) ?>"), {
                    type: 'pie',
                    data: {
                        labels: ['Utilised','Remaining'],
                        datasets: [{
                            data: [<?= $utilPercent ?>, <?= 100-$utilPercent ?>],
                            backgroundColor: ['#4e73df','#1cc88a']
                        }]
                    },
                    options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
                });
                </script>
            </div>
            <div class="expense-table">
                <h4 class="text-center mt-4 mb-3">Expense Entries</h4>
                <table>
                    <thead>
                        <tr>
                            <th>SL No.</th>
                            <th>Sub Category</th>
                            <th>Sub Item</th>
                            <th>Balance at entry</th>
                            <th>Spent Amount</th>
                            <th>Dept</th>
                            <th>AY</th>
                            <th>Details</th>
                            <th>PDF</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sl = 1;
                    $expenses = getExpenseEntries($conn, $selectedDept);
                    while($row = $expenses->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $sl++ ?></td>
                            <td><?= $row['sub_category'] ?></td>
                            <td><?= $row['sub_item'] ?></td>
                            <td><?= number_format($row['balance'],2) ?></td>
                            <td><?= number_format($row['spent_amount'],2) ?></td>
                            <td><?= $row['dept'] ?></td>
                            <td><?= $row['ay'] ?></td>
                            <td><?= $row['details'] ?></td>
                            <td>
                                <?php if(!empty($row['pdf'])): ?>
                                <a href="<?= $row['pdf'] ?>" target="_blank">View</a>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['created_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>
</div>
</div>
</body>
</html>