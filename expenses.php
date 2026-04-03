<?php
session_start();
include "db.php"; // Database connection

// department filter from session
$dept = $_SESSION['dept'];  

// Initialize search query and results array
$search_query = '';
$results = [];

// If user clicked "Show", fetch matching records
if (isset($_POST['show'])) {
    $search_query = trim($_POST['search_item']);
    $search_safe = mysqli_real_escape_string($conn, $search_query);

    $sql = "SELECT * FROM budget_report 
            WHERE dept = '$dept' AND sub_item LIKE '%$search_safe%' 
            ORDER BY main_category, sub_category, id";
    $res = $conn->query($sql);

    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
} else {
    // Default: show only department records (NOT all)
    $sql = "SELECT * FROM budget_report WHERE dept = '$dept' ORDER BY main_category, sub_category, id";
    $res = $conn->query($sql);

    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
}
?>

<?php include('header.php'); ?> 

<!-- Begin Page Content -->
<div class="container-fluid">
    <h2>Search Expenses</h2>

    <!-- Search Bar + Download Button -->
    <div class="d-flex align-items-center mb-3">
        <form method="POST" class="row g-3 align-items-center flex-grow-1">
            <div class="col-md-6">
                <input type="text" name="search_item" class="form-control" placeholder="Enter Sub Item" value="<?= htmlspecialchars($search_query) ?>" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="show" class="btn btn-primary">Show</button>
            </div>
        </form>

        <!-- Download Dropdown -->
        <div class="ms-3">
            <div class="btn-group">
                <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    Download
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="download_budget.php?format=csv&search=<?= urlencode($search_query) ?>" target="_blank">CSV</a></li>
                    <li><a class="dropdown-item" href="download_budget.php?format=excel&search=<?= urlencode($search_query) ?>" target="_blank">Excel</a></li>
                </ul>
            </div>
        </div>
    </div>

    <?php if (!empty($results)): ?>
        <div class="table-responsive mt-4">
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>Main Category</th>
                        <th>Sub Category</th>
                        <th>Sub Item</th>
                        <th>Sanctioned</th>
                        <th>Spent</th>
                        <th>Balance</th>
                        <th>% Utilization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row): 
                        $balance = $row['budget_sanctioned'] - $row['spent_amount'];
                        $percent = ($row['budget_sanctioned'] > 0) ? round(($row['spent_amount'] / $row['budget_sanctioned']) * 100, 2) : 0;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['main_category']) ?></td>
                        <td><?= htmlspecialchars($row['sub_category']) ?></td>
                        <td><?= htmlspecialchars($row['sub_item']) ?></td>
                        <td><?= number_format($row['budget_sanctioned'], 2) ?></td>
                        <td><?= number_format($row['spent_amount'], 2) ?></td>
                        <td><?= number_format($balance, 2) ?></td>
                        <td><?= $percent ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning mt-4">
            No records found matching "<strong><?= htmlspecialchars($search_query) ?></strong>".
        </div>
    <?php endif; ?>
</div>
<!-- /.container-fluid -->

<?php include('footer.php'); ?> 

<!-- Bootstrap JS Bundle (includes Popper for dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
