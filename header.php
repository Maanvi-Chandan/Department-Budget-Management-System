<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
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
<title>GSSSIETW - Budget System</title>
<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">
<!-- Sidebar -->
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
<!-- End Sidebar -->
<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <div class="d-flex align-items-center ms-3">
        <h5 class="fw-bold text-primary mb-0"><?php echo $dept_display . " DEPARTMENT BUDGET"; ?></h5>
    </div>
    <div class="ms-auto"></div>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small fw-bold"><?php echo $dept_display . " (" . $role_display . ")"; ?></span>
                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                <a class="dropdown-item" href="logout.php">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
<!-- End Topbar -->
