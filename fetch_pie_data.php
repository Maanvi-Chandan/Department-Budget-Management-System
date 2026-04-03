<?php
session_start();
include "db.php";

header('Content-Type: application/json');

// Ensure dept is set
$dept = isset($_SESSION['dept']) ? mysqli_real_escape_string($conn, $_SESSION['dept']) : '';

$data = [
    "Dept Recurring" => 0,
    "Dept Nonrecurring" => 0,
    "Skilllab Recurring" => 0,
    "Skilllab Nonrecurring" => 0
];

if ($dept !== '') {
    $query = "SELECT main_category, SUM(spent_amount) AS total_spent
              FROM budget_report
              WHERE dept = '$dept'
              GROUP BY main_category";

    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $cat = $row['main_category'];
            $total = (float)$row['total_spent'];
            if (isset($data[$cat])) {
                $data[$cat] = $total;
            }
        }
    }
}

// Return JSON with guaranteed keys (keeps chart order stable)
echo json_encode($data);
exit();
?>
