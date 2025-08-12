<?php
include("dbcon.php");
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();

// Fetching existing customer data using auc_data_cap_id
$info = $dao->getData('*', 'auction_data_capture_table', 'auc_data_cap_id=' . $_GET['id']);

$elements = array(
    "acc_no" => $info[0]['acc_no'],
    "cust_name" => $info[0]['cust_name'],
    "sanctioned_limit" => $info[0]['sanctioned_limit'],
    "type_of_account_id" => $info[0]['type_of_account_id'],
    "type_of_recovery_id" => $info[0]['type_of_recovery_id'],
    "date_of_auction_or_sale" => $info[0]['date_of_auction_or_sale'],
    "closing_balance" => $info[0]['closing_balance'],
    "total_amount_realized" => $info[0]['total_amount_realized'],
    "shortage_amount" => $info[0]['shortage_amount'],
    "reason" => $info[0]['reason'],
    "balance_outstanding" => $info[0]['balance_outstanding']
);

$form = new FormAssist($elements, $_POST);
?>
<!DOCTYPE html>
<html>

<head>
    <title>View Auction Data Capture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 1rem;
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .form-label {
            font-weight: 600;
        }

        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
        }

        .back-button {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Auction Data Capture - View Details</h2>

        <div class="card shadow-lg">
            <div class="card-header">
                <h4 class="mb-0">Captured Information</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    foreach ($elements as $key => $value) {
                        echo '<div class="col-md-6 mb-3">';
                        echo '<label class="form-label">' . ucfirst(str_replace("_", " ", $key)) . '</label>';
                        echo '<input type="text" class="form-control" value="' . htmlspecialchars($value) . '" readonly>';
                        echo '</div>';
                    }
                    ?>
                </div>
                <div class="text-end back-button">
                    <a href="report2.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
