<?php
session_start();

// Handle logout request
if(isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

// --- Department list ---
$departments = ["CSE(AI&ML)","CSE","ISE","ECE","EEE","AIDS"];

// --- Selected Dept ---
$selectedDept = $_GET['dept'] ?? '';

function getDeptReport($conn, $deptName) {
    $sql = "SELECT main_category,
                   SUM(budget_sanctioned) AS total_sanctioned,
                   SUM(spent_amount) AS total_spent,
                   SUM(budget_sanctioned - spent_amount) AS total_balance
            FROM budget_report
            WHERE dept = '$deptName'
            AND main_category IN ('Dept Recurring','Dept Nonrecurring','Skilllab Recurring','Skilllab Nonrecurring')
            GROUP BY main_category";
    $result = $conn->query($sql);
    $rows = [];
    $final = ["sanctioned"=>0,"spent"=>0,"balance"=>0];
    while ($r = $result->fetch_assoc()) {
        $rows[] = $r;
        $final["sanctioned"] += $r["total_sanctioned"];
        $final["spent"] += $r["total_spent"];
        $final["balance"] += $r["total_balance"];
    }
    return ["rows"=>$rows, "final"=>$final];
}

function getDeptSummary($conn, $deptName) {
    $sql = "SELECT SUM(budget_sanctioned) AS total_sanctioned,
                   SUM(spent_amount) AS total_spent,
                   SUM(budget_sanctioned - spent_amount) AS total_balance
            FROM budget_report
            WHERE dept='$deptName'";
    return $conn->query($sql)->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Overall Budget</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .sidebar-custom {
            position: fixed; top:0; left:0; width:250px; height:100vh;
            background:#4e73df; padding-top:70px; color:white;
            display:flex; flex-direction:column; justify-content:space-between;
        }
        .sidebar-custom a {
            display:block; padding:12px 20px; margin:5px 10px; color:white;
            text-decoration:none; border-radius:6px;
        }
        .sidebar-custom a:hover{background:#3b5ecf;}
        #dept-box{display:block;}
        .dept-link{padding-left:40px; font-size:14px;}
        .content-wrapper{margin-left:250px;padding:20px;}
        .dept-summary table{width:100%; border-collapse:collapse; margin-bottom:20px;}
        .dept-summary th, .dept-summary td{border:1px solid #ccc; padding:8px; text-align:center;}
        .dept-summary th{background:#f0f0f0;}
        .table-primary{background:#b3d7ff;font-weight:bold;}
        .logout-btn {
            display:block; padding:12px 20px; margin:10px;
            color:white; background:#e74a3b; text-align:center;
            text-decoration:none; border-radius:6px;
        }
        .logout-btn:hover {background:#c0392b;}
    </style>

    <script>
        function toggleDepts() {
            let box = document.getElementById("dept-box");
            if(box.style.display==="block") {
                window.location.href = "admin_dashboard.php";
            } else {
                box.style.display="block";
            }
        }
    </script>
</head>

<body>

<div class="sidebar-custom">
    <div>
        <!-- Sidebar Header -->
        <div style="padding:15px 20px; font-weight:bold; font-size:16px; color:white;">
            ADMIN DASHBOARD
        </div>

        <a href="#" onclick="toggleDepts()" class="active">
            <i class="fas fa-chart-pie"></i> Overall Budget
        </a>

        <div id="dept-box">
            <?php foreach($departments as $d): ?>
                <a href="admin_dashboard.php?dept=<?= urlencode($d) ?>" class="dept-link">
                    <?= $d ?>
                </a>
            <?php endforeach; ?>
        </div>

        <a href="admin_detailed_budget.php"><i class="fas fa-list"></i> Detailed Budget</a>
        <a href="admin_utilisation.php"><i class="fas fa-balance-scale"></i> Utilisation Comparison</a>
    </div>

    <!-- Logout Button -->
    <a href="?action=logout" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<div class="content-wrapper">
<div class="container mt-4">
    <h3 class="text-dark mb-4 text-center">Overall Budget</h3>

    <?php if($selectedDept == ''): ?>

        <h1 class="text-center text-primary mb-4" style="font-size:32px;font-weight:bold;">
            WELCOME TO OVERALL BUDGET PAGE
        </h1>

        <!-- UPDATED ALL-DEPARTMENTS SUMMARY (DEPTS AS COLUMNS) -->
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
                        <td><b>Total Sanctioned</b></td>
                        <?php foreach($departments as $dept):
                            $summary = getDeptSummary($conn, $dept); ?>
                            <td><?= number_format($summary['total_sanctioned'],2) ?></td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td><b>Total Spent</b></td>
                        <?php foreach($departments as $dept):
                            $summary = getDeptSummary($conn, $dept); ?>
                            <td><?= number_format($summary['total_spent'],2) ?></td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td><b>Total Balance</b></td>
                        <?php foreach($departments as $dept):
                            $summary = getDeptSummary($conn, $dept); ?>
                            <td><?= number_format($summary['total_balance'],2) ?></td>
                        <?php endforeach; ?>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- NEW DROPDOWN + APPROVED COPY -->
        <div class="card p-4 shadow" style="max-width:400px; margin:30px auto;">

            <h5 class="text-center mb-3">Download Department Approved Copy</h5>

            <form method="GET">
                <select name="approved_dept" class="form-control mb-3" required>
                    <option value="">-- Select Department --</option>
                    <?php foreach($departments as $dept): ?>
                        <option value="<?= $dept ?>"><?= $dept ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-primary btn-block">
                    Show Download Button
                </button>
            </form>

            <?php  
            if(isset($_GET['approved_dept'])) {

                $d = $_GET['approved_dept'];
                $filePath = "approved_pdfs/" . $d . ".pdf";

                if(file_exists($filePath)) {
                    echo "
                        <a href='$filePath' download 
                           class='btn btn-success btn-block mt-3'>
                           Download $d Approved Copy
                        </a>
                    ";
                } else {
                    echo "<p class='text-danger mt-3 text-center'>
                            File not found for $d
                          </p>";
                }
            }
            ?>

            <!-- 🌟 ADDED: OVERALL BUDGET DOWNLOAD BUTTON (GREEN) -->
            <div class="dropdown mt-4 text-center">
                <button class="btn btn-success dropdown-toggle" 
                        type="button" id="overallDownloadBtn" 
                        data-bs-toggle="dropdown">
                    Download Overall Budget
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="download_overall_budget.php?format=csv">CSV</a></li>
                    <li><a class="dropdown-item" href="download_overall_budget.php?format=excel">Excel</a></li>
                </ul>
            </div>

        </div>

    <?php else:

        $report = getDeptReport($conn, $selectedDept);
        $rows = $report["rows"];
        $final = $report["final"];
    ?>

        <div class="card shadow mb-5">
            <div class="card-header bg-info text-white">

                <!-- 🌟 ADDED: GREEN DOWNLOAD BUTTON FOR DEPT -->
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold"><?= $selectedDept ?></h5>

                    <div class="dropdown">
                        <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Download
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" 
                                   href="download_overall_budget.php?dept=<?= urlencode($selectedDept) ?>&format=csv">
                                   CSV
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" 
                                   href="download_overall_budget.php?dept=<?= urlencode($selectedDept) ?>&format=excel">
                                   Excel
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>



            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-secondary">
                            <tr>
                                <th>Main Category</th>
                                <th>Sanctioned</th>
                                <th>Spent</th>
                                <th>Balance</th>
                                <th>% Utilization</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($rows as $r):
                            $percent = ($r["total_sanctioned"]>0)? round(($r["total_spent"]/$r["total_sanctioned"])*100,2):0;
                        ?>
                            <tr>
                                <td><?= $r["main_category"] ?></td>
                                <td><?= number_format($r["total_sanctioned"],2) ?></td>
                                <td><?= number_format($r["total_spent"],2) ?></td>
                                <td><?= number_format($r["total_balance"],2) ?></td>
                                <td><?= $percent ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                            <tr class="table-primary">
                                <td>Final Total</td>
                                <td><?= number_format($final["sanctioned"],2) ?></td>
                                <td><?= number_format($final["spent"],2) ?></td>
                                <td><?= number_format($final["balance"],2) ?></td>
                                <td><?= ($final["sanctioned"]>0)? round(($final["spent"]/$final["sanctioned"])*100,2):0 ?>%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- PIE CHART -->
                <div style="max-width:400px;margin:0 auto;">
                    <canvas id="chart_<?= md5($selectedDept) ?>"></canvas>
                </div>

                <script>
                    new Chart(document.getElementById("chart_<?= md5($selectedDept) ?>"), {
                        type:'pie',
                        data:{
                            labels: <?= json_encode(array_column($rows,'main_category')) ?>,
                            datasets:[{
                                data: <?= json_encode(array_map(function($r){return ($r['total_sanctioned']>0)? round(($r['total_spent']/$r['total_sanctioned'])*100,2):0;},$rows)); ?>,
                                backgroundColor:['#4e73df','#1cc88a','#36b9cc','#f6c23e']
                            }]
                        },
                        options:{ responsive:true, plugins:{ legend:{ position:'bottom' } } }
                    });
                </script>

            </div>
        </div>

    <?php endif; ?>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
