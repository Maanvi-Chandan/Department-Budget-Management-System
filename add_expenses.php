<?php
session_start();
include "db.php";
$dept = $_SESSION['dept'];
$ay = "2025-26";
$prefixMap = [
    "CSE(AI&ML)" => "AIML",
    "CSE"        => "CSE",
    "ISE"        => "ISE",
    "ECE"        => "ECE",
    "EEE"        => "EEE",
    "AIDS"       => "AIDS"
];
$deptPrefix = isset($prefixMap[$dept]) ? $prefixMap[$dept] : "FILE";
$subCategories = [];
$result = mysqli_query($conn, "SELECT DISTINCT sub_category FROM budget_report WHERE dept='$dept' ORDER BY sub_category ASC");
while ($row = mysqli_fetch_assoc($result)) {
    $subCategories[] = $row['sub_category'];
}
if (isset($_POST['delete_entry'])) {

    $id = intval($_POST['expense_id']);
    $sub_item = $_POST['sub_item'];
    $spent = floatval($_POST['spent_amount']);
    $pdf = $_POST['pdf_file'];
    mysqli_query($conn, "DELETE FROM expense_entries WHERE id=$id LIMIT 1");
    if (!empty($pdf) && file_exists($pdf)) unlink($pdf);
    mysqli_query($conn,
        "UPDATE budget_report 
         SET spent_amount = spent_amount - $spent 
         WHERE sub_item='$sub_item' AND dept='$dept' LIMIT 1"
    );
    header("Location: add_expenses.php?recalc=1&sub_item=$sub_item");
    exit();
}
if (isset($_POST['submit'])) {
    $sub = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $item = mysqli_real_escape_string($conn, $_POST['sub_item']);
    $balance = (float)str_replace(',', '', $_POST['balance']);
    $spent = (float)$_POST['spent_amount'];
    $details = mysqli_real_escape_string($conn, $_POST['details']);

    if ($spent > $balance) {
        $message = "Error: Spent amount cannot exceed available balance ($balance)";
    } else {
        $pdfFile = NULL;

        if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] == 0) {
            if ($_FILES['pdf']['type'] == 'application/pdf') {

                $targetDir = "uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                $result = mysqli_query($conn,
                    "SELECT COUNT(*) AS total FROM expense_entries WHERE dept='$dept'"
                );
                $count = mysqli_fetch_assoc($result)['total'] + 1;
                $finalName = $deptPrefix . $count . ".pdf";
                $pdfFile = $targetDir . $finalName;
                move_uploaded_file($_FILES["pdf"]["tmp_name"], $pdfFile);
            }
        }
        $sql = "INSERT INTO expense_entries 
                (sub_category, sub_item, balance, spent_amount, dept, ay, details, pdf, created_at)
                VALUES 
                ('$sub', '$item', '$balance', '$spent', '$dept', '$ay', '$details', '$pdfFile', NOW())";

        if (mysqli_query($conn, $sql)) {
            mysqli_query($conn,
                "UPDATE budget_report 
                 SET spent_amount = spent_amount + $spent 
                 WHERE sub_item = '$item' AND dept='$dept' LIMIT 1"
            );
        $message = "Expense added successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
if (isset($_GET['recalc']) && isset($_GET['sub_item'])) {
    $sub_item = mysqli_real_escape_string($conn, $_GET['sub_item']);
    $sanctionRow = mysqli_fetch_assoc(
        mysqli_query($conn,
        "SELECT budget_sanctioned FROM budget_report 
         WHERE sub_item='$sub_item' AND dept='$dept' LIMIT 1")
    );
    $sanctioned = floatval($sanctionRow['budget_sanctioned']);
    $all = mysqli_query($conn,
        "SELECT * FROM expense_entries
         WHERE sub_item='$sub_item' AND dept='$dept' AND ay='$ay'
         ORDER BY id ASC"
    );
    $currentBalance = $sanctioned;
    while ($row = mysqli_fetch_assoc($all)) {
        $id = $row['id'];
        $spentAmt = floatval($row['spent_amount']);
        mysqli_query($conn,
            "UPDATE expense_entries 
             SET balance=$currentBalance 
             WHERE id=$id"
        );
        $currentBalance -= $spentAmt;
    }
}
$expenses = mysqli_query($conn, "SELECT * FROM expense_entries WHERE dept='$dept' ORDER BY id DESC");
?>
<?php include('header.php'); ?>
<div class="container-fluid">
    <h2>Add Expenses</h2>
    <?php if (isset($message)) echo "<div class='alert alert-info'>$message</div>"; ?>
    <form method="POST" action="" enctype="multipart/form-data" class="mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="sub_category" class="form-label">Sub Category</label>
                <select class="form-select" name="sub_category" id="sub_category" required>
                    <option value="">Select Sub Category</option>
                    <?php foreach ($subCategories as $sub) { ?>
                        <option value="<?php echo $sub; ?>"><?php echo $sub; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="sub_item" class="form-label">Sub Item</label>
                <select class="form-select w-100" name="sub_item" id="sub_item" required>
                    <option value="">Select Sub Item</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="display_balance" class="form-label">Available Balance</label>
                <input type="text" id="display_balance" class="form-control" readonly>
                <input type="hidden" name="balance" id="balance" value="0">
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-4">
                <label for="spent_amount" class="form-label">Spent Amount</label>
                <input type="number" class="form-control" name="spent_amount" id="spent_amount" required min="0">
            </div>
        </div>
        <div class="mt-3">
            <label for="details" class="form-label">Details</label>
            <textarea class="form-control" name="details" id="details" rows="3"></textarea>
        </div>
        <div class="mt-3">
            <label for="pdf" class="form-label">Upload PDF</label>
            <input type="file" class="form-control" name="pdf" id="pdf" accept="application/pdf">
        </div>
        <div class="mt-3">
            <button type="submit" name="submit" class="btn btn-primary">Add Expense</button>
        </div>
    </form>
    <hr>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="mt-4">Expense Entries</h3>
        <div class="dropdown">
            <button class="btn btn-success dropdown-toggle" type="button" id="downloadDropdown" data-bs-toggle="dropdown">
                Download
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="download_expenses.php?format=csv" target="_blank">CSV</a></li>
                <li><a class="dropdown-item" href="download_expenses.php?format=excel" target="_blank">Excel</a></li>
            </ul>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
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
                <th>Action</th>
            </tr>
        <?php 
            $sl = 1;
            while ($row = mysqli_fetch_assoc($expenses)) { ?>
                <tr>
                    <td><?= $sl++; ?></td>
                    <td><?= $row['sub_category']; ?></td>
                    <td><?= $row['sub_item']; ?></td>
                    <td><?= number_format($row['balance'], 2); ?></td>
                    <td><?= number_format($row['spent_amount'], 2); ?></td>
                    <td><?= $row['dept']; ?></td>
                    <td><?= $row['ay']; ?></td>
                    <td><?= $row['details']; ?></td>
                    <td>
                        <?php if ($row['pdf']) { ?>
                            <a href="<?= $row['pdf']; ?>" target="_blank">View PDF</a>
                        <?php } else { ?>
                            <form action="upload_expense_pdf.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="expense_id" value="<?= $row['id']; ?>">
                                <input type="file" name="pdf_file" accept="application/pdf" required>
                                <button type="submit" class="btn btn-sm btn-success mt-1">Upload</button>
                            </form>
                        <?php } ?>
                    </td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <form action="" method="POST" onsubmit="return confirm('Delete this entry?');">
                            <input type="hidden" name="delete_entry" value="1">
                            <input type="hidden" name="expense_id" value="<?= $row['id']; ?>">
                            <input type="hidden" name="sub_item" value="<?= $row['sub_item']; ?>">
                            <input type="hidden" name="spent_amount" value="<?= $row['spent_amount']; ?>">
                            <input type="hidden" name="pdf_file" value="<?= $row['pdf']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include('footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){
    $('#sub_category').on('change', function() {
        var subCat = $(this).val();
        if (subCat != '') {
            $.ajax({
                url: 'fetch_subitems.php',
                method: 'POST',
                data: {sub_category: subCat},
                success: function(data) {
                    $('#sub_item').html(data);
                    $('#balance').val(0);
                    $('#display_balance').val('');
                    $('#spent_amount').val('');
                }
            });
        }
    });
    $('#sub_item').on('change', function() {
        var subItem = $(this).val();
        var subCategory = $('#sub_category').val();
        if (subItem != '') {
            $.ajax({
                url: 'fetch_balance.php',
                method: 'POST',
                data: {sub_item: subItem, sub_category: subCategory},
                success: function(balance) {
                    balance = parseFloat(balance);
                    if (isNaN(balance)) balance = 0;
                    $('#balance').val(balance);
                    $('#display_balance').val(balance);
                    $('#spent_amount').attr('max', balance);
                    $('#spent_amount').val('');
                }
            });
        }
    });

});
</script>
