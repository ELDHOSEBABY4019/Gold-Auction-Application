<?php
include("dbcon.php");
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();
$info = $dao->getData('*', 'auction_request_table', 'auc_req_id=' . $_GET['id']);

$elements = array(
    "acc_no" => $info[0]['acc_no'],
    "cust_name" => $info[0]['cust_name'],
    "sanctioned_limit" => $info[0]['sanctioned_limit'],
    "expiry_date" => $info[0]['expiry_date'],
    "letter_date_from_central" => $info[0]['letter_date_from_central'],
    "letter_date_from_branch" => $info[0]['letter_date_from_branch'],
    "reason" => $info[0]['reason']
);

$form = new FormAssist($elements, $_POST);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Auction Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">View Auction Request</h3>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-hash"></i> Account Number</label>
                            <?= $form->textBox('acc_no', ['class' => 'form-control', 'readonly' => true]); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-person-fill"></i> Customer Name</label>
                            <?= $form->textBox('cust_name', ['class' => 'form-control', 'readonly' => true]); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-cash"></i> Sanctioned Limit</label>
                            <?= $form->textBox('sanctioned_limit', ['class' => 'form-control', 'readonly' => true]); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-calendar-event"></i> Expiry Date</label>
                            <?= $form->inputBox('expiry_date', ['class' => 'form-control', 'readonly' => true], 'date'); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-envelope-paper"></i> Letter Date from Central</label>
                            <?= $form->inputBox('letter_date_from_central', ['class' => 'form-control', 'readonly' => true], 'date'); ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-envelope-paper-fill"></i> Letter Date from Branch</label>
                            <?= $form->inputBox('letter_date_from_branch', ['class' => 'form-control', 'readonly' => true], 'date'); ?>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label"><i class="bi bi-exclamation-circle-fill"></i> Reason</label>
                            <?= $form->textBox('reason', ['class' => 'form-control', 'readonly' => true]); ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
