<?php
include("dbcon.php");
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();

$info = $dao->getData('*', 'auction_request_table', 'auc_req_id=' . $_GET['id']);

$info1 = $dao->getData('*', 'customer_table', 'acc_no=' . $info[0]['acc_no']);

$info2 = $dao->getData('*', 'auction_data_capture_table', 'acc_no=' . $info[0]['acc_no']);

$maxwriteoff = $dao->getData('*', 'master_table');
//echo $info1[0]['clr_amount'];

//echo $info2[0]['date_of_auction_or_sale'];

//$info[0]['letter_date_from_branch'],

$elements = array(
    "acc_no" => $info[0]['acc_no'],
    "cust_name" => $info[0]['cust_name'],
    "total_balance_to_pay" => $info2[0]['balance_outstanding'],
    "date_of_auction_or_sale" => $info2[0]['date_of_auction_or_sale'],
    "clr_amount" => $info1[0]['clr_amount'],
    "write_off_amount" => "",
    "letter_issued_before_auction" => "",
    "letter_issued_after_auction" => "",
    "write_off_reason" => ""
);

$form = new FormAssist($elements, $_POST);

$labels = [
    "acc_no" => "Account Number",
    "cust_name" => "Customer Name",
    "total_balance_to_pay" => "Total balance on the date of auction/private sale",
    "date_of_auction_or_sale" => "Date of auction/sale",
    "clr_amount" => "CLR amount",
    "write_off_amount" => "Write Off Request Amount (Limit: " . $maxwriteoff[0]['write_off_limit'] . ")",
    "letter_issued_before_auction" => "Letter issued before auction/sale",
    "letter_issued_after_auction" => "Letter issued after auction/sale",
    "write_off_reason" => "Write off Reason"
];


$rules = [
    "acc_no" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "cust_name" => ["required" => true, "minlength" => 3, "maxlength" => 30,],
    "total_balance_to_pay" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "date_of_auction_or_sale" => ["required" => true],
    "clr_amount" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "write_off_amount" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "letter_issued_before_auction" => array("required" => true),
    "letter_issued_after_auction" => array("required" => true),
    "write_off_reason" => ["required" => true, "minlength" => 3, "maxlength" => 150,],
];

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_insert"])) {
    if ($validator->validate($_POST)) {
        $beforeDate = strtotime($_POST['letter_issued_before_auction']);
        $afterDate = strtotime($_POST['letter_issued_after_auction']);
        $branchDate = strtotime($info[0]['letter_date_from_branch']);
        $auctionDate = strtotime($info2[0]['date_of_auction_or_sale']);

        if ($beforeDate < $branchDate || $beforeDate > $auctionDate) {
            $msg = "Letter issued before auction must be between " . $info[0]['letter_date_from_branch'] . " and " . $info2[0]['date_of_auction_or_sale'];
        } elseif ($afterDate <= $auctionDate) {
            $msg = "Letter issued after auction must be after the auction date (" . $info2[0]['date_of_auction_or_sale'] . ")";
        } else {
            $aucStatus = ($_POST["btn_insert"] === "draft") ? 4 : 0;

            // Get maximum allowed write-off amount from master_table
            $limitData = $dao->getData("write_off_limit", "master_table", "1=1 LIMIT 1"); // adjust field/condition as needed
            $maxAllowed = $limitData[0]['write_off_limit'];

            $enteredAmount = (int) $_POST['write_off_amount'];

            if ($enteredAmount > $maxAllowed) {
                $msg = "Write-off amount exceeds the maximum allowed limit of ₹" . $maxAllowed;
            } else {
                $data = [
                    'acc_no' => $_POST['acc_no'],
                    'cust_name' => $_POST['cust_name'],
                    'total_balance_to_pay' => $_POST['total_balance_to_pay'],
                    'date_of_auction_or_sale' => $_POST['date_of_auction_or_sale'],
                    'clr_amount' => $_POST['clr_amount'],
                    'write_off_amount' => $_POST['write_off_amount'],
                    'letter_issued_before_auction' => $_POST['letter_issued_before_auction'],
                    'letter_issued_after_auction' => $_POST['letter_issued_after_auction'],
                    'write_off_reason' => $_POST['write_off_reason'],
                    'write_off_request_status' => $aucStatus
                ];

                if ($dao->insert($data, "write_off_request_table")) {
                    $msg = "Successfully Inserted";
                    $sql = "update auction_request_table set auc_req_status=20 where  acc_no=" . $info[0]['acc_no'];

                    $conn->query($sql);
                } else {
                    $msg = "Insertion Failed";
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Auction Data Capture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
        }

        .card {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #007bff, #6610f2);
            color: white;
            font-weight: 600;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 0.75rem;
        }

        .btn-success {
            background: linear-gradient(to right, #28a745, #218838);
            border: none;
        }

        .btn-success:hover {
            background: linear-gradient(to right, #218838, #1e7e34);
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Add Write Off Request</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($msg)): ?>
                    <div class="alert alert-info"><?= $msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Account Number</label>
                            <?= $form->textBox('acc_no', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('acc_no'); ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Customer Name</label>
                            <?= $form->textBox('cust_name', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('cust_name'); ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Date of Auction/Sale</label>
                            <?= $form->inputBox('date_of_auction_or_sale', ['class' => 'form-control', 'readonly' => true], 'date', ); ?>
                            <small class="text-danger"><?= $validator->error('date_of_auction_or_sale'); ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">CLR Amount</label>
                            <?= $form->textBox('clr_amount', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('clr_amount'); ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Total Balance on Date of Auction/Sale</label>
                            <?= $form->textBox('total_balance_to_pay', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('total_balance_to_pay'); ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Write-off Request Amount (Limit: <?= $maxwriteoff[0]['write_off_limit'] ?>)
                            </label>
                            <?= $form->textBox('write_off_amount', ['class' => 'form-control']); ?>
                            <small class="text-danger"><?= $validator->error('write_off_amount'); ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Letter Issued Before Auction</label>
                            <?= $form->inputBox('letter_issued_before_auction', ['class' => 'form-control'], 'date'); ?>
                            <small class="text-danger"><?= $validator->error('letter_issued_before_auction'); ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Letter Issued After Auction</label>
                            <?= $form->inputBox('letter_issued_after_auction', ['class' => 'form-control'], 'date'); ?>
                            <small class="text-danger"><?= $validator->error('letter_issued_after_auction'); ?></small>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Write-off Reason</label>
                            <?= $form->textBox('write_off_reason', ['class' => 'form-control', 'placeholder' => 'Specify reason for write-off']); ?>
                            <small class="text-danger"><?= $validator->error('write_off_reason'); ?></small>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" name="btn_insert" value="draft" class="btn btn-warning px-4 me-2">
                            <i class="bi bi-file-earmark-text"></i> Draft
                        </button>
                        <button type="submit" name="btn_insert" class="btn btn-success px-4">
                            <i class="bi bi-check-circle"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>