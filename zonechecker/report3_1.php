<?php
include("dbcon.php");
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();
$info = $dao->getData('*', 'write_off_request_table', 'write_off_request_id=' . $_GET['id']);
$maxwriteoff = $dao->getData('*', 'master_table');

$elements = array(
    "acc_no" => $info[0]['acc_no'],
    "cust_name" => $info[0]['cust_name'],
    "total_balance_to_pay" => $info[0]['total_balance_to_pay'],
    "date_of_auction_or_sale" => $info[0]['date_of_auction_or_sale'],
    "clr_amount" => $info[0]['clr_amount'],
    "write_off_amount" => $info[0]['write_off_amount'],
    "letter_issued_before_auction" => $info[0]['letter_issued_before_auction'],
    "letter_issued_after_auction" => $info[0]['letter_issued_after_auction'],
    "write_off_reason" => $info[0]['write_off_reason']
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Write-Off Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f0f2f5, #e0e6ed);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            position: sticky;
            top: 0;
            z-index: 1;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: #fff;
            font-weight: bold;
            padding: 1rem 1.5rem;
            border-bottom: 3px solid #dee2e6;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        .form-control[readonly] {
            background-color: #f9fbfc;
            border: 1px solid #d1d3e2;
            border-radius: 0.75rem;
            transition: box-shadow 0.3s ease;
        }

        .form-control[readonly]:hover {
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 500;
            color: #4e73df;
            margin-bottom: 0.75rem;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 8px;
        }

        .btn-back {
            background-color: #6c757d;
            border: none;
            border-radius: 0.5rem;
            transition: background-color 0.3s;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-eye-fill me-2"></i> Write-Off Request (Read Only)</h4>
            </div>
            <div class="card-body">
                <div class="section-title"><i class="bi bi-person-fill"></i> Customer Info</div>
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Account Number</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['acc_no']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Customer Name</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['cust_name']) ?>" readonly>
                    </div>
                </div>

                <div class="section-title"><i class="bi bi-bank2"></i> Financial Details</div>
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Date of Auction/Sale</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['date_of_auction_or_sale']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CLR Amount</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['clr_amount']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Total Balance on Auction Date</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['total_balance_to_pay']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Write-off Amount (Limit: ₹<?= $maxwriteoff[0]['write_off_limit'] ?>)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['write_off_amount']) ?>" readonly>
                    </div>
                </div>

                <div class="section-title"><i class="bi bi-envelope-paper"></i> Documentation</div>
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Letter Issued Before Auction</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['letter_issued_before_auction']) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Letter Issued After Auction</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($elements['letter_issued_after_auction']) ?>" readonly>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Write-off Reason</label>
                        <textarea class="form-control" rows="3" readonly><?= htmlspecialchars($elements['write_off_reason']) ?></textarea>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <a href="write_off_request_list.php" class="btn btn-back px-4"><i class="bi bi-arrow-left-circle"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
