<?php
include("dbcon.php");
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();

$info = $dao->getData('*', 'auction_request_table', 'auc_req_id=' . $_GET['id']);
$info1 = $dao->getData('*', 'customer_table', 'acc_no=' . $info[0]['acc_no']);
$date1 = $info[0]['letter_date_from_branch'];

$elements = array(
    "acc_no" => $info[0]['acc_no'],
    "cust_name" => $info[0]['cust_name'],
    "sanctioned_limit" => $info[0]['sanctioned_limit'],
    "type_of_account_id" => "",
    "type_of_recovery_id" => "",
    "date_of_auction_or_sale" => "",
    "closing_balance" => $info1[0]['clr_amount'],
    "total_amount_realized" => "",
    "shortage_amount" => "",
    "reason" => "",
    "balance_outstanding" => "",
);
$form = new FormAssist($elements, $_POST);

$labels = [
    "acc_no" => "Account Number",
    "cust_name" => "Customer Name",
    "sanctioned_limit" => "Sanctioned Limit",
    "type_of_account_id" => "Type of Account",
    "type_of_recovery_id" => "Type of Recovery",
    "date_of_auction_or_sale" => "Date of Private Sale/Public Auction",
    "closing_balance" => "Closing Balance",
    "total_amount_realized" => "Total amount realized after recovery",
    "shortage_amount" => "Shortage of amount (if any)",
    "reason" => "Reason for Shortage",
    "balance_outstanding" => "Balance Outstanding after recovery"
];

$rules = [
    "acc_no" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "cust_name" => ["required" => true, "minlength" => 3, "maxlength" => 30],
    "sanctioned_limit" => ["required" => true, "minlength" => 1, "maxlength" => 10, "integeronly" => true],
    "type_of_account_id" => array("required" => true),
    "type_of_recovery_id" => array("required" => true),
    "date_of_auction_or_sale" => array("required" => true),
    "closing_balance" => array("required" => true, "minlength" => 1, "maxlength" => 10, "integeronly" => true),
    "total_amount_realized" => array("required" => true, "minlength" => 1, "maxlength" => 10, "integeronly" => true),
    "shortage_amount" => array("required" => true, "minlength" => 1, "maxlength" => 10, "integeronly" => true),
    "reason" => ["required" => true, "minlength" => 3, "maxlength" => 120],
    "balance_outstanding" => array("required" => true, "minlength" => 1, "maxlength" => 10, "integeronly" => true),
];

$validator = new FormValidator($rules, $labels);
$msg = "";

if (isset($_POST["btn_insert"])) {
    if ($validator->validate($_POST)) {
        $auctionDate = strtotime($_POST['date_of_auction_or_sale']);
        $letterDateTS = strtotime($info[0]['letter_date_from_branch']);
        $todayTS = strtotime(date('Y-m-d'));

        if ($auctionDate <= $letterDateTS) {
            $msg = "Auction date must be after the Letter Date from Branch.";
        } elseif ($auctionDate > $todayTS) {
            $msg = "Auction date cannot be in the future.";
        } else {
            $aucStatus = ($_POST["btn_insert"] === "draft") ? 3 : 0;

            $data = [
                'acc_no' => $_POST['acc_no'],
                'cust_name' => $_POST['cust_name'],
                'sanctioned_limit' => $_POST['sanctioned_limit'],
                "type_of_account_id" => $_POST['type_of_account_id'],
                "type_of_recovery_id" => $_POST['type_of_recovery_id'],
                "date_of_auction_or_sale" => $_POST['date_of_auction_or_sale'],
                "closing_balance" => $_POST['closing_balance'],
                "total_amount_realized" => $_POST['total_amount_realized'],
                "shortage_amount" => $_POST['shortage_amount'],
                "reason" => $_POST['reason'],
                "balance_outstanding" => $_POST['balance_outstanding'],
                "cur_date" => date('Y-m-d'),
                "auc_data_cap_status" => $aucStatus
            ];

            if ($dao->insert($data, "auction_data_capture_table")) {
                $msg = "Successfully Inserted";

                $bid = $info[0]['auc_req_id'];
                $sql = "update auction_request_table set auc_req_status=10 where auc_req_id=" . $bid;
                $conn->query($sql);
            } else {
                $msg = "Insertion Failed";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Add Auction Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f0f2f5, #d9e2ec);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #007bff, #6610f2);
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .card-header h3 {
            font-weight: 600;
            color: white;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 6px;
            color: #333;
        }

        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1.2rem;
            font-size: 1rem;
        }

        .btn-success {
            background: linear-gradient(to right, #28a745, #218838);
            border: none;
            font-weight: 500;
            border-radius: 0.5rem;
            padding: 0.6rem 2rem;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background: linear-gradient(to right, #218838, #1e7e34);
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const closingBalance = document.querySelector('input[name="closing_balance"]');
            const totalRealized = document.querySelector('input[name="total_amount_realized"]');
            const shortageAmount = document.querySelector('input[name="shortage_amount"]');
            const balanceOutstanding = document.querySelector('input[name="balance_outstanding"]');

            function updateShortageAmountAndBalance() {
                const closing = parseFloat(closingBalance.value) || 0;
                const realized = parseFloat(totalRealized.value) || 0;
                const shortage = closing - realized;
                shortageAmount.value = shortage.toFixed(2);

                // Now update balance outstanding
                const shortageVal = parseFloat(shortageAmount.value) || 0;
                const balance = closing - realized + shortageVal;
                balanceOutstanding.value = balance.toFixed(2);
            }

            closingBalance.addEventListener("input", updateShortageAmountAndBalance);
            totalRealized.addEventListener("input", updateShortageAmountAndBalance);
        });
    </script>


</head>


<body>
    <div class="container my-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Add Auction Data Capture</h3>
                <!-- <h4><pre><?php //print_r($info); ?></pre></h4> -->
            </div>
            <div class="card-body">
                <?php if (!empty($msg)): ?>
                    <div class="alert alert-info"><?= $msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">

                        <!-- Account Number -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="acc_no"><i class="bi bi-hash"></i> Account Number</label>
                            <?= $form->textBox('acc_no', ['class' => 'form-control', 'placeholder' => 'Enter account number', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('acc_no'); ?></small>
                        </div>

                        <!-- Customer Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="cust_name"><i class="bi bi-person-fill"></i> Customer
                                Name</label>
                            <?= $form->textBox('cust_name', ['class' => 'form-control', 'placeholder' => 'Enter customer name', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('cust_name'); ?></small>
                        </div>

                        <!-- Sanctioned Limit -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="sanctioned_limit"><i class="bi bi-cash-stack"></i> Sanctioned
                                Limit</label>
                            <?= $form->textBox('sanctioned_limit', ['class' => 'form-control', 'placeholder' => 'Enter sanctioned limit', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('sanctioned_limit'); ?></small>
                        </div>


                        <!-- Type of Account -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-bank"></i> Type of Account</label>
                            <?php
                            $options = $dao->createOptions('type_of_account', 'type_of_account_id', "account_type_table");
                            echo $form->dropDownList('type_of_account_id', array('class' => 'form-control'), $options); ?>
                            <?= $validator->error('type_of_account_id'); ?>
                        </div>

                        <!-- Type of Recovery -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-arrow-repeat"></i> Type of Recovery</label>
                            <?php
                            $options = $dao->createOptions('type_of_recovery', 'type_of_recovery_id', "recovery_type_table");
                            echo $form->dropDownList('type_of_recovery_id', array('class' => 'form-control'), $options); ?>
                            <?= $validator->error('type_of_recovery_id'); ?>
                        </div>

                        <!-- Date of Auction or Sale -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-calendar-date"></i> Date of Private Sale/Public
                                Auction</label>
                            <?= $form->inputBox('date_of_auction_or_sale', ['class' => 'form-control'], 'date'); ?>
                            <small class="text-danger"><?= $validator->error('date_of_auction_or_sale'); ?></small>
                        </div>

                        <!-- Closing Balance -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-wallet2"></i> Closing Balance</label>
                            <?= $form->textBox('closing_balance', ['class' => 'form-control', 'placeholder' => 'Enter closing balance']); ?>
                            <small class="text-danger"><?= $validator->error('closing_balance'); ?></small>
                        </div>

                        <!-- Total Amount Realized -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-currency-rupee"></i> Total Amount Realized</label>
                            <?= $form->textBox('total_amount_realized', ['class' => 'form-control', 'placeholder' => 'Enter amount realized']); ?>
                            <small class="text-danger"><?= $validator->error('total_amount_realized'); ?></small>
                        </div>

                        <!-- Shortage Amount -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-exclamation-circle"></i> Shortage Amount (if
                                any)</label>
                            <?= $form->textBox('shortage_amount', ['class' => 'form-control', 'placeholder' => 'Enter shortage amount']); ?>
                            <small class="text-danger"><?= $validator->error('shortage_amount'); ?></small>
                        </div>

                        <!-- Reason -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-chat-left-text"></i> Reason for Shortage</label>
                            <?= $form->textBox('reason', ['class' => 'form-control', 'placeholder' => 'Enter reason']); ?>
                            <small class="text-danger"><?= $validator->error('reason'); ?></small>
                        </div>

                        <!-- Balance Outstanding -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-bar-chart"></i> Balance Outstanding</label>
                            <?= $form->textBox('balance_outstanding', ['class' => 'form-control', 'placeholder' => 'Enter balance outstanding']); ?>
                            <small class="text-danger"><?= $validator->error('balance_outstanding'); ?></small>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="btn_insert" value="draft" class="btn btn-warning px-4 me-2">
                            <i class="bi bi-file-earmark-text"></i> Draft
                        </button>
                        <button type="submit" name="btn_insert" value="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle"></i> Submit
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</body>

</html>