<?php
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();
$solNo = $_GET['id'] ?? '';

if (!$solNo) {
    die("Missing SOL ID.");
}

// Define expected fields to display
$requiredColumns = [
    'sol_id',
    'branch_name',
    'cust_id',
    'cust_name',
    'cust_address',
    'acc_no',
    'expiry_date',
    'sanctioned_limit',
    'tracking_no',
    'clr_amount',
];

// Query database for matching row
// $q="select * from doc_table where status=1 and did=" . $cid;

//                     $info = $dao->query($q);

$rows = $dao->getData("*", "customer_table", "cust_id = '$solNo'");
$matchedRow = $rows[0] ?? null;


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
<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Details for Customer ID: <?= htmlspecialchars($solNo); ?></h4>
            </div>
            <div class="card-body">
                <?php if (!$matchedRow): ?>
                    <div class="alert alert-danger">No matching data found in the database.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($requiredColumns as $col): ?>
                            <div class="col-md-4 col-sm-6">
                                <div class="info-card">
                                    <div class="info-title"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $col))); ?></div>
                                    <div class="info-value"><?= htmlspecialchars($matchedRow[$col] ?? ''); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <a href="javascript:history.back()" class="btn btn-secondary mt-3">Back to Previous</a>

            </div>
        </div>
    </div>
</body>
</html>
