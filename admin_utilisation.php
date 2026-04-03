<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$departments = ["CSE(AI&ML)","CSE","ISE","ECE","EEE","AIDS"];

$sql = "SELECT DISTINCT main_category FROM budget_report";
$result = $conn->query($sql);

$main_categories = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $main_categories[] = $row['main_category'];
    }
}

$utilisation = [];

foreach($main_categories as $category) {
    foreach($departments as $dept) {
        $sql = "SELECT SUM(budget_sanctioned) as total_budget, SUM(spent_amount) as total_spent
                FROM budget_report
                WHERE main_category='$category' AND dept='$dept'";
        $res = $conn->query($sql);
        $row = $res->fetch_assoc();
        $total_budget = floatval($row['total_budget']);
        $total_spent = floatval($row['total_spent']);
        $percent = ($total_budget > 0) ? round(($total_spent/$total_budget)*100, 2) : 0;
        $utilisation[$category][$dept] = $percent;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Overall Utilisation of Departments</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .sidebar-custom {
            position: fixed; top:0; left:0; width:250px; height:100vh;
            background:#4e73df; padding-top:70px; color:white;
        }
        .sidebar-custom a {
            display:block; padding:12px 20px; margin:5px 10px; color:white;
            text-decoration:none; border-radius:6px;
        }
        .sidebar-custom a:hover{background:#3b5ecf;}
        .content-wrapper{margin-left:250px;padding:20px;}
        table {width:100%; border-collapse: collapse; margin-top:20px;}
        table, th, td {border:1px solid #ddd;}
        th, td {padding:10px; text-align:center;}
        th {background:#4e73df; color:white;}
        #totalChartContainer {width:80%; max-width:800px; margin:20px auto;}
    </style>
</head>
<body>

<div class="sidebar-custom">
    <div style="padding:15px 20px; font-weight:bold; font-size:16px; color:white;">
        ADMIN DASHBOARD
    </div>

    <a href="admin_dashboard.php"><i class="fas fa-chart-pie"></i> Overall Budget</a>
    <a href="admin_detailed_budget.php"><i class="fas fa-list"></i> Detailed Budget</a>
    <a href="admin_utilisation.php" class="active"><i class="fas fa-balance-scale"></i> Utilisation Comparison</a>

    <a href="logout.php" style="display:block; padding:12px 20px; margin:10px; color:white; background:#e74a3b; text-align:center; text-decoration:none; border-radius:6px;">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<div class="content-wrapper">
    <h2 class="text-center mb-4" style="font-weight:bold;">OVERALL UTILISATION OF DEPARTMENTS</h2>

    <!-- ✅ DOWNLOAD BUTTON ADDED HERE -->
    <div style="text-align:right; margin-bottom:15px;">
        <div class="dropdown">
            <button class="btn btn-success dropdown-toggle" type="button" data-toggle="dropdown">
                Download
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="download_utilisation.php?format=csv">CSV</a>
                <a class="dropdown-item" href="download_utilisation.php?format=excel">Excel</a>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- END DOWNLOAD BUTTON -->

    <table>
        <thead>
            <tr>
                <th>Main Category</th>
                <?php foreach($departments as $dept): ?>
                    <th><?php echo $dept; ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach($main_categories as $category): ?>
                <tr>
                    <td><?php echo $category; ?></td>
                    <?php foreach($departments as $dept): ?>
                        <td class="utilisation"><?php echo $utilisation[$category][$dept]; ?>%</td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            <tr id="total-utilisation">
                <td><strong>Total Utilisation</strong></td>
                <?php foreach($departments as $dept): ?>
                    <td class="total-dept">0%</td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>

    <div id="totalChartContainer">
        <canvas id="totalUtilisationChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const departments = <?php echo json_encode($departments); ?>;
    const table = document.querySelector('table');
    const totalUtilisation = [];

    departments.forEach((dept, deptIndex) => {
        let sum = 0;
        const rows = table.querySelectorAll('tbody tr:not(#total-utilisation)');
        rows.forEach(row => {
            const cell = row.cells[deptIndex + 1];
            const value = parseFloat(cell.textContent.replace('%','')) || 0;
            sum += value;
        });
        totalUtilisation.push(sum.toFixed(2));
        table.querySelectorAll('#total-utilisation .total-dept')[deptIndex].textContent = sum.toFixed(2) + '%';
    });

    const canvas = document.getElementById('totalUtilisationChart');
    const headerHeight = document.querySelector('.content-wrapper h2').offsetHeight;
    const tableHeight = table.offsetHeight;
    const sidebarHeight = window.innerHeight;
    const padding = 60;
    const chartHeight = sidebarHeight - headerHeight - tableHeight - padding;
    canvas.height = chartHeight > 200 ? chartHeight : 200;

    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: departments,
            datasets: [{
                label: 'Total Utilisation (%)',
                data: totalUtilisation,
                backgroundColor: 'rgba(78, 115, 223, 0.7)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: value => value + "%" }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: context => context.parsed.y + "%"
                    }
                }
            }
        }
    });
});
</script>

</body>
</html>
