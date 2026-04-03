<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

$dept_display = strtoupper($_SESSION['dept']);
$role_display = strtoupper($_SESSION['role']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>DEPARTMENT BUDGET PLANNER</title>

<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
<link href="css/sb-admin-2.min.css" rel="stylesheet">

<style>
.card-button {
    text-decoration: none;
    display: block;
}
.card-button .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-button .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
}

/* SIZE REDUCED FURTHER TO REMOVE SCROLL */
#myPieChart {
    max-height: 360px !important;
}

/* ADD SMALL GAP ABOVE DOWNLOAD BUTTON */
.download-btn-wrapper {
    margin-top: 15px;
    text-align: center;
}

/* Center loader */
.chart-loader {
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:160px;
}
</style>
</head>

<body id="page-top">
<div id="wrapper">

    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
            <div class="sidebar-brand-text mx-3">DEPARTMENT BUDGET</div>
        </a>

        <hr class="sidebar-divider my-0">
        <div class="sidebar-heading">DEPARTMENT BUDGET</div>
        <li class="nav-item"><a class="nav-link" href="dept_budget_nonrecurring.php"><i class="fas fa-fw fa-coins"></i><span>Department-Budget Non-Recurring</span></a></li>
        <li class="nav-item"><a class="nav-link" href="dept_budget_recurring.php"><i class="fas fa-fw fa-sync-alt"></i><span>Department-Budget Recurring</span></a></li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">SKILL LABS & TRAINING</div>
        <li class="nav-item"><a class="nav-link" href="skilllabs_budget_nonrecurring.php"><i class="fas fa-fw fa-briefcase"></i><span>Skill Labs, Career Guidance - Non-Recurring</span></a></li>
        <li class="nav-item"><a class="nav-link" href="skilllabs_budget_recurring.php"><i class="fas fa-fw fa-redo-alt"></i><span>Skill Labs, Career Guidance - Recurring</span></a></li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">ACTIONS</div>
        <li class="nav-item"><a class="nav-link" href="add_expenses.php"><i class="fas fa-fw fa-plus"></i><span>Add Expenses</span></a></li>
        <li class="nav-item"><a class="nav-link" href="expenses.php"><i class="fas fa-fw fa-search"></i><span>Search Expenses</span></a></li>
        <li class="nav-item"><a class="nav-link" href="final_budget.php"><i class="fas fa-fw fa-chart-line"></i><span>Final Budget Report</span></a></li>

        <hr class="sidebar-divider d-none d-md-block">
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <div class="d-flex align-items-center ms-3">
                    <h5 class="fw-bold text-primary mb-0">
                        <?php echo $dept_display . " DEPARTMENT BUDGET"; ?>
                    </h5>
                </div>

                <div class="ms-auto"></div>

                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-danger btn-sm py-0 px-2" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>

                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                <?php echo $dept_display . " (" . $role_display . ")"; ?>
                            </span>
                            <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in">
                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid">

                <div class="row text-center justify-content-center">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="dept_budget_nonrecurring.php" class="card-button">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Department Budget Non-Recurring</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="dept_budget_recurring.php" class="card-button">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Department Budget Recurring</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="skilllabs_budget_nonrecurring.php" class="card-button">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Skill Labs, Career Guidance - Non-Recurring</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="skilllabs_budget_recurring.php" class="card-button">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Skill Labs, Career Guidance - Recurring</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row text-center justify-content-center">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="add_expenses.php" class="card-button">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Add Expenses</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="expenses.php" class="card-button">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Search Expenses</div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <a href="final_budget.php" class="card-button">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Final Budget Report</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- GRAPH ROW -->
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8 d-flex justify-content-center">
                        <div class="card shadow mb-2 w-100">
                            <div class="card-header py-2">
                                <h6 class="m-0 font-weight-bold text-primary">Amount Spent - Category Breakdown</h6>
                            </div>
                            <div class="card-body">
                                <div id="chartArea" class="chart-pie pt-2 pb-1 d-flex justify-content-center">
                                    <div class="chart-loader" id="chartLoader">Loading chart…</div>
                                    <canvas id="myPieChart" style="max-width:100%; display:none;"></canvas>
                                </div>
                                <div id="chartNote" class="text-center small text-muted mt-2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DOWNLOAD BUTTON WITH GAP ADDED -->
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'HOD') { ?>
                <div class="row justify-content-center download-btn-wrapper">
                    <div class="col-xl-4 col-lg-4">
                        <a href="approved_pdfs/<?php echo $_SESSION['dept']; ?>.pdf" 
                           target="_blank" 
                           class="btn btn-primary w-100">
                            Download <?php echo $_SESSION['dept']; ?> Approved Copy
                        </a>
                    </div>
                </div>
                <?php } ?>

            </div>

        </div>

        <?php include "footer.php"; ?>
    </div>

</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js is already in vendor; keep it -->
<script src="vendor/chart.js/Chart.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

<script>
(function(){
    // Category labels must match DB values exactly
    const labels = [
        "Dept Recurring",
        "Dept Nonrecurring",
        "Skilllab Recurring",
        "Skilllab Nonrecurring"
    ];

    // Colors (keeps your theme)
    const colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'];
    const hoverColors = ['#2e59d9', '#17a673', '#2c9faf', '#dda20a'];

    fetch('fetch_pie_data.php', { credentials: 'same-origin' })
        .then(resp => {
            if (!resp.ok) throw new Error('Network response was not ok');
            return resp.json();
        })
        .then(data => {
            // Ensure keys exist and produce values in same order as labels
            const values = labels.map(l => {
                return (typeof data[l] !== 'undefined') ? parseFloat(data[l]) : 0;
            });

            const total = values.reduce((a,b) => a + b, 0);

            // Hide loader, show canvas
            document.getElementById('chartLoader').style.display = 'none';
            const canvas = document.getElementById('myPieChart');
            canvas.style.display = '';

            // If all zeros -> show message instead of empty chart
            if (total === 0) {
                canvas.style.display = 'none';
                document.getElementById('chartNote').innerText = 'No spending recorded yet for this department (spent_amount = 0).';
                return;
            }

            const ctx = canvas.getContext('2d');

            // Destroy previous chart if exists (safe re-render)
            if (window.__deptPieChart) {
                window.__deptPieChart.destroy();
            }

            window.__deptPieChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: colors,
                        hoverBackgroundColor: hoverColors,
                        hoverBorderColor: "rgba(234, 236, 244, 1)"
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    plugins: {
                        legend: { display: true, position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    const v = ctx.parsed || 0;
                                    // Format number with commas and two decimals
                                    return ctx.label + ': ₹ ' + v.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                                }
                            }
                        },
                        title: {
                            display: false
                        }
                    }
                }
            });

            // Optionally show total spent below chart
            document.getElementById('chartNote').innerText = 'Total spent: ₹ ' + total.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
        })
        .catch(err => {
            document.getElementById('chartLoader').style.display = 'none';
            document.getElementById('chartNote').innerText = 'Could not load chart data.';
            console.error('Failed to load pie data:', err);
        });
})();
</script>

</body>
</html>
