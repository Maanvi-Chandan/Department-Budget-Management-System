<?php
session_start();
include "db.php";

// ✅ Ensure session dept, ay & role exist
$dept = $_SESSION['dept'] ?? 'Unknown';
$ay   = $_SESSION['ay'] ?? '2025-26';
$role = $_SESSION['role'] ?? 'user'; // default to 'user'

// ✅ Fetch HOD password safely
$pass_sql = "SELECT password FROM admins WHERE dept=? AND role='hod' LIMIT 1";
$stmt = $conn->prepare($pass_sql);
$stmt->bind_param("s", $dept);
$stmt->execute();
$result = $stmt->get_result();
$pass = $result->fetch_assoc()['password'] ?? '';

// ✅ Add Row
if (isset($_POST['add'])) {
    $sub = $_POST['sub_category'];
    $item = $_POST['sub_item'];
    $sanctioned = $_POST['budget_sanctioned'];
    $spent = 0;

    $sql = "INSERT INTO budget_report 
            (main_category, sub_category, sub_item, budget_sanctioned, spent_amount, dept, ay) 
            VALUES ('Skilllab Recurring', ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssddss", $sub, $item, $sanctioned, $spent, $dept, $ay);
    $stmt->execute();
}

// ✅ Edit Row
if (isset($_POST['edit'])) {
    $id  = $_POST['id'];
    $item = $_POST['sub_item'];
    $sanctioned = $_POST['budget_sanctioned'];

    $sql = "UPDATE budget_report 
            SET sub_item=?, budget_sanctioned=?
            WHERE id=? AND dept=? AND ay=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdiss", $item, $sanctioned, $id, $dept, $ay);
    $stmt->execute();
}

// ✅ Delete Row
if (isset($_POST['delete'])) {
    $id  = $_POST['id'];
    $sql = "DELETE FROM budget_report WHERE id=? AND dept=? AND ay=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $id, $dept, $ay);
    $stmt->execute();
}

// ✅ Fetch records for current dept & ay
$sql = "SELECT * FROM budget_report 
        WHERE main_category='Skilllab Recurring' AND dept=? AND ay=?
        ORDER BY sub_category, id";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $dept, $ay);
$stmt->execute();
$result = $stmt->get_result();

$grouped = [];
while ($row = $result->fetch_assoc()) {
    $grouped[$row['sub_category']][] = $row;
}
?>

<?php include('header.php'); ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Skill Lab Budget - Recurring (<?= htmlspecialchars($dept) ?>)</h1>

    <!-- Add Row + Download Button -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="POST" class="d-flex align-items-center gap-2">
            <select name="sub_category" required class="form-control">
                <option value="">-- Select Category --</option>
                <option value="N. Student Development">N. Student Development</option>
                <option value="O. Faculty Training and Development">O. Faculty Training and Development</option>
                <option value="P. Technical Staff Training & Development">P. Technical Staff Training & Development</option>
                <option value="Q. Research and Development">Q. Research and Development</option>
                <option value="R. Forum- AI VERSE">R. Forum- AI VERSE</option>
            </select>

            <input type="text" name="sub_item" class="form-control" placeholder="Sub Item (Location)" required>
            <input type="number" step="0.01" name="budget_sanctioned" class="form-control" placeholder="Sanctioned Amount" required>
            <button type="submit" name="add" class="btn btn-primary">Add</button>
        </form>

        <!-- Download Dropdown -->
        <div class="dropdown">
            <button class="btn btn-success dropdown-toggle" type="button" id="downloadDropdownSkillLabRecurring" data-bs-toggle="dropdown" aria-expanded="false">
                Download
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="downloadDropdownSkillLabRecurring">
                <li><a class="dropdown-item" href="download_skilllab_recurring.php?format=csv" target="_blank">CSV</a></li>
                <li><a class="dropdown-item" href="download_skilllab_recurring.php?format=excel" target="_blank">Excel</a></li>
            </ul>
        </div>
    </div>

    <!-- Table -->
    <table class="table table-bordered">
        <tbody>
        <?php 
        $grand_sanctioned = $grand_spent = $grand_balance = 0;

        foreach ($grouped as $category => $rows) { 
            echo "<tr><td colspan='7' class='font-weight-bold bg-light text-center'>Category: $category</td></tr>";
            echo "<tr class='table-secondary'>
                    <th>Sl. No</th>
                    <th>Sub Item</th>
                    <th>Sanctioned</th>
                    <th>Spent</th>
                    <th>Balance</th>
                    <th>% Utilization</th>
                    <th>Action</th>
                  </tr>";

            $i = 1;
            $cat_sanctioned = $cat_spent = $cat_balance = 0;

            foreach ($rows as $row) {
                $balance = $row['budget_sanctioned'] - $row['spent_amount'];
                $percent = ($row['budget_sanctioned'] > 0) ? round(($row['spent_amount'] / $row['budget_sanctioned']) * 100, 2) : 0;

                $cat_sanctioned += $row['budget_sanctioned'];
                $cat_spent += $row['spent_amount'];
                $cat_balance += $balance;
        ?>
        <tr id="row-<?= $row['id'] ?>">
            <form method="POST">
                <td><?= $i++ ?><input type="hidden" name="id" value="<?= $row['id'] ?>"></td>
                <input type="hidden" name="sub_category" value="<?= htmlspecialchars($row['sub_category']) ?>">

                <td>
                    <span class="view-mode"><?= htmlspecialchars($row['sub_item']) ?></span>
                    <input type="text" class="edit-mode form-control" name="sub_item" value="<?= htmlspecialchars($row['sub_item']) ?>" style="display:none;">
                </td>

                <td>
                    <span class="view-mode"><?= number_format($row['budget_sanctioned'],2) ?></span>
                    <input type="number" step="0.01" class="edit-mode form-control" name="budget_sanctioned" value="<?= $row['budget_sanctioned'] ?>" style="display:none;">
                </td>

                <td><?= number_format($row['spent_amount'],2) ?></td>
                <td><?= number_format($balance, 2) ?></td>
                <td><?= $percent ?>%</td>

                <td>
                    <button type="button" class="btn btn-primary btn-sm edit-btn">Edit</button>
                    <button type="submit" name="edit" class="btn btn-success btn-sm save-btn" style="display:none;">Save</button>
                    <button type="submit" name="delete" class="btn btn-danger btn-sm delete-btn" style="display:none;" onclick="return confirm('Are you sure?')">Delete</button>
                </td>
            </form>
        </tr>
        <?php } ?>

        <tr class="font-weight-bold table-warning">
            <td colspan="2" class="text-right">Total</td>
            <td><?= number_format($cat_sanctioned, 2) ?></td>
            <td><?= number_format($cat_spent, 2) ?></td>
            <td><?= number_format($cat_balance, 2) ?></td>
            <td><?= ($cat_sanctioned > 0) ? round(($cat_spent / $cat_sanctioned) * 100, 2) : 0 ?>%</td>
            <td></td>
        </tr>
        <?php 
            $grand_sanctioned += $cat_sanctioned;
            $grand_spent += $cat_spent;
            $grand_balance += $cat_balance;
        } ?>

        <tr><td colspan="7" style="border:none; height:30px;"></td></tr>

        <tr class="font-weight-bold table-primary" style="font-size:1.1rem;">
            <td colspan="2" class="text-right">Grand Total</td>
            <td><?= number_format($grand_sanctioned, 2) ?></td>
            <td><?= number_format($grand_spent, 2) ?></td>
            <td><?= number_format($grand_balance, 2) ?></td>
            <td><?= ($grand_sanctioned > 0) ? round(($grand_spent / $grand_sanctioned) * 100, 2) : 0 ?>%</td>
            <td></td>
        </tr>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>

<script>
const USER_ROLE = "<?= strtolower(trim($role)) ?>";
const LOGIN_PASSKEY = "<?= $pass ?>";

document.querySelectorAll(".edit-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        if (USER_ROLE !== 'hod') {
            alert("Edit operation is restricted! Only HOD can modify.");
            return;
        }

        let userPass = prompt("Enter login passkey to enable edit:");
        if (userPass !== LOGIN_PASSKEY) {
            alert("Incorrect passkey!");
            return;
        }

        let row = btn.closest("tr");
        row.querySelectorAll(".view-mode").forEach(el => el.style.display = "none");
        row.querySelectorAll(".edit-mode").forEach(el => el.style.display = "block");

        btn.style.display = "none";
        row.querySelector(".save-btn").style.display = "inline-block";
        row.querySelector(".delete-btn").style.display = "inline-block";
    });
});

document.querySelectorAll(".save-btn").forEach(btn => {
    btn.addEventListener("click", function() {
        let row = btn.closest("tr");
        setTimeout(() => {
            row.querySelectorAll(".edit-mode").forEach(el => el.style.display = "none");
            row.querySelectorAll(".view-mode").forEach(el => el.style.display = "inline-block");
            btn.style.display = "none";
            row.querySelector(".delete-btn").style.display = "none";
            row.querySelector(".edit-btn").style.display = "inline-block";
        }, 100);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
