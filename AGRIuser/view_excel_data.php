<?php
require('../config/autoload.php');
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

include("header.php");

$file = $_GET['file'] ?? '';

if (!$file || !file_exists("../uploads/" . $file)) {
    die("Invalid or missing file.");
}

$spreadsheet = IOFactory::load("../uploads/" . $file);
$worksheet = $spreadsheet->getActiveSheet();
$rows = $worksheet->toArray();

// Updated: Use actual column names from your Excel sheet
$requiredColumns = [
    'sol_no' => 'sol_id',
    'branch_name' => 'branch_name',
    'customer_id' => 'cust_id',
    'account_no' => 'acc_no',
    'tracking_no' => 'tracking_no',
    'expiry_date' => 'expiry_date',
    'notice' => 'notice'
];

$columnIndexes = [];

// Map header row to column index
if (!empty($rows[0])) {
    foreach ($rows[0] as $index => $colName) {
        $cleaned = strtolower(trim($colName));
        foreach ($requiredColumns as $key => $actualColumn) {
            if ($cleaned === strtolower($actualColumn)) {
                $columnIndexes[$key] = $index;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Excel Data View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#f8f9fa;">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h4>Excel File: <?= htmlspecialchars($file); ?></h4>
            </div>
            <div class="card-body">
                <?php if (empty($rows) || count($columnIndexes) !== count($requiredColumns)): ?>
                    <div class="alert alert-warning">Required columns not found in Excel file.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <?php foreach ($requiredColumns as $key => $name): ?>
                                        <th><?= htmlspecialchars($name); ?></th>
                                    <?php endforeach; ?>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 1; $i < count($rows); $i++): ?>
                                    <tr>
                                        <?php foreach ($requiredColumns as $key => $name): ?>
                                            <td><?= htmlspecialchars($rows[$i][$columnIndexes[$key]] ?? ''); ?></td>
                                        <?php endforeach; ?>
                                        <td>
                                            <!-- <a href="send.php?id=<?= urlencode($rows[$i][$columnIndexes['sol_no']] ?? '') ?>" class="btn btn-sm btn-primary">
                                            Send
                                        </a> -->
                                            <!-- <a href="viewdata.php?id=<?= urlencode($rows[$i][$columnIndexes['sol_no']] ?? '') ?>"
                                                class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="bi bi-eye" style="color: black;"></i>
                                            </a> -->
                                            <a href="viewdata.php?id=<?= urlencode($rows[$i][$columnIndexes['sol_no']] ?? '') ?>&file=<?= urlencode($file); ?>"
                                                title="View">
                                                <i class="bi bi-eye" style="color: black;"></i>
                                            </a>


                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <a href="notice_table_view.php" class="btn btn-secondary mt-3">
                    Back to Notices
                </a>
            </div>
        </div>
    </div>
</body>

</html>