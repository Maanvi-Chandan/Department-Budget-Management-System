<?php
session_start();
include "db.php";
$dept = $_SESSION['dept']; 
$sql = "SELECT main_category,
               SUM(budget_sanctioned) AS total_sanctioned,
               SUM(spent_amount) AS total_spent,
               SUM(budget_sanctioned - spent_amount) AS total_balance
        FROM budget_report
        WHERE dept = '$dept'
        AND main_category IN ('Dept Recurring','Dept Nonrecurring','Skilllab Recurring','Skilllab Nonrecurring')
        GROUP BY main_category";
$result = $conn->query($sql);
$categories = [];
$final_sanctioned = 0;
$final_spent = 0;
$final_balance = 0;
$chartData = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
    $final_sanctioned += $row['total_sanctioned'];
    $final_spent += $row['total_spent'];
    $final_balance += $row['total_balance'];
    $percent = ($row['total_sanctioned'] > 0) ? round(($row['total_spent'] / $row['total_sanctioned']) * 100, 2) : 0;
    $chartData[] = [
        'label' => $row['main_category'],
        'percent' => $percent
    ];
}
?>
<?php include('header.php'); ?> 
<div class="container-fluid d-flex flex-column">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Final Budget Report - All Categories</h2>
        <div class="btn-group">
            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                Download
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="download_final_budget.php?format=csv" target="_blank">CSV</a></li>
                <li><a class="dropdown-item" href="download_final_budget.php?format=excel" target="_blank">Excel</a></li>
            </ul>
        </div>
    </div>
    <div class="table-responsive mt-2">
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
            <?php foreach ($categories as $cat) {
                $percent = ($cat['total_sanctioned'] > 0) ? round(($cat['total_spent'] / $cat['total_sanctioned']) * 100, 2) : 0;
            ?>
                <tr>
                    <td><?= htmlspecialchars($cat['main_category']) ?></td>
                    <td><?= number_format($cat['total_sanctioned'], 2) ?></td>
                    <td><?= number_format($cat['total_spent'], 2) ?></td>
                    <td><?= number_format($cat['total_balance'], 2) ?></td>
                    <td><?= $percent ?>%</td>
                </tr>
            <?php } ?>
            <tr class="font-weight-bold table-primary" style="font-size:1.1rem;">
                <td>Final Grand Total</td>
                <td><?= number_format($final_sanctioned, 2) ?></td>
                <td><?= number_format($final_spent, 2) ?></td>
                <td><?= number_format($final_balance, 2) ?></td>
                <td><?= ($final_sanctioned > 0) ? round(($final_spent / $final_sanctioned) * 100, 2) : 0 ?>%</td>
            </tr>
            </tbody>
        </table>
    </div>
    <div class="mt-5 mb-5">
        <h5 class="text-center text-primary mb-4">Budget Utilization Overview</h5>
        <canvas id="utilizationChart" style="max-width: 600px; margin: 0 auto; display:block;"></canvas>
    </div>
</div>
<?php include('footer.php'); ?> 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('utilizationChart').getContext('2d');
    const chartData = <?php echo json_encode($chartData); ?>;
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: chartData.map(c => c.label),
            datasets: [{
                label: '% Utilization',
                data: chartData.map(c => c.percent),
                backgroundColor: [
                    '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.raw + '%';
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Category-wise Budget Utilization (%)',
                    font: { size: 16 }
                }
            }
        }
    });
</script>
<!-- Bootstrap JS Bundle for Dropdown -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>