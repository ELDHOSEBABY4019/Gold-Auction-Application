<?php
require('../config/autoload.php');
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

include("header.php");

$solNo = $_GET['id'] ?? '';
$file = $_GET['file'] ?? '';

if (!$solNo || !$file || !file_exists("../uploads/" . $file)) {
    die("Missing or invalid data.");
}

$spreadsheet = IOFactory::load("../uploads/" . $file);
$worksheet = $spreadsheet->getActiveSheet();
$rows = $worksheet->toArray();

$requiredColumns = [
    'sol_id',
    
    'branch_name',
    'cust_id',
    'cust_name',
    'cust_address',
    'acc_no',
    'expiry_date',
    'sanctioned_limit',
    'letter_date_from_central',
    'letter_date_from_branch',
    'tracking_no',
    'notice',
    
];

// Map header row to indexes
$columnIndexes = [];
if (!empty($rows[0])) {
    foreach ($rows[0] as $index => $colName) {
        $cleaned = strtolower(trim($colName));
        foreach ($requiredColumns as $col) {
            if ($cleaned === strtolower($col)) {
                $columnIndexes[$col] = $index;
            }
        }
    }
}

// Find matching row
$matchedRow = null;
for ($i = 1; $i < count($rows); $i++) {
    $rowSol = $rows[$i][$columnIndexes['sol_id']] ?? '';
    if (trim($rowSol) == trim($solNo)) {
        $matchedRow = $rows[$i];
        break;
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>View Customer Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e6f2f0;
        }

        .info-card {
            background: #d6f5f2;
            /* soothing teal background */
            border-radius: 12px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
            padding: 15px;
            margin-bottom: 20px;
            transition: transform 0.2s;
            border-left: 5px solid #20c997;
        }

        .info-card:hover {
            transform: translateY(-3px);
        }

        .info-title {
            font-weight: bold;
            color: #00695c;
            font-size: 14px;
        }

        .info-value {
            color: #004d40;
            font-size: 15px;
        }
    </style>

</head>

<body style="background-color:#f8f9fa;">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Details for SOL ID: <?= htmlspecialchars($solNo); ?></h4>
            </div>
            <div class="card-body">
                <?php if (!$matchedRow): ?>
                    <div class="alert alert-danger">No matching data found for this SOL ID.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($requiredColumns as $col): ?>
                            <div class="col-md-4 col-sm-6">
                                <div class="info-card">
                                    <div class="info-title"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $col))); ?></div>
                                    <div class="info-value"><?= htmlspecialchars($matchedRow[$columnIndexes[$col]] ?? ''); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <a href="viewexcel.php?file=<?= urlencode($file); ?>" class="btn btn-secondary mt-3">Back to Excel
                    View</a>
            </div>
        </div>
    </div>
</body>

</html>