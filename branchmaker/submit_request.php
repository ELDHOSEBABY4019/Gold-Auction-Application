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

$labels = [
    "acc_no" => "Account Number",
    "cust_name" => "Customer Name",
    "sanctioned_limit" => "Sanctioned Limit",
    "expiry_date" => "Expiry Date",
    "letter_date_from_central" => "Letter issued from central",
    "letter_date_from_branch" => "Letter issued from branch",
    "reason" => "Reason"
];

$rules = [
    "acc_no" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "cust_name" => ["required" => true, "minlength" => 3, "maxlength" => 30,],
    "sanctioned_limit" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "expiry_date" => ["required" => true],
    "letter_date_from_central" => ["required" => true],
    "letter_date_from_branch" => ["required" => true],
    "reason" => ["required" => true, "minlength" => 3, "maxlength" => 150,],
];

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_update"])) {
    if ($validator->validate($_POST)) {
        $data = [
            "acc_no" => $_POST['acc_no'],
            "cust_name" => $_POST['cust_name'],
            "sanctioned_limit" => $_POST['sanctioned_limit'],
            "expiry_date" => $_POST['expiry_date'],
            "letter_date_from_central" => $_POST['letter_date_from_central'],
            "letter_date_from_branch" => $_POST['letter_date_from_branch'],
            "reason" => $_POST['reason'],
            "auc_req_status" => 0,
        ];

        $condition = 'auc_req_id=' . $_GET['id'];
        if ($dao->update($data, "auction_request_table", $condition)) {
            $msg = "Request Sented";
            //$bid = $info[0]['sol_id'];
            //$sql = "UPDATE customer_table SET cust_status=0 WHERE sol_id=" . $bid;
            //$conn->query($sql);
        } else {
            $msg = "Insertion Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Auction Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container my-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">Edit Auction Request</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($msg)): ?>
                    <div class="alert alert-info"><?= $msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-hash"></i>Account Number</label>
                            <?= $form->textBox('acc_no', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('acc_no'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-person-fill"></i>Customer Name</label>
                            <?= $form->textBox('cust_name', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('cust_name'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-cash"></i> Sanctioned Limit</label>
                            <?= $form->textBox('sanctioned_limit', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('sanctioned_limit'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-calendar-event"></i> Expiry Date</label>
                            <?= $form->inputBox('expiry_date', ['class' => 'form-control', 'readonly' => true], 'date'); ?>
                            <small class="text-danger"><?= $validator->error('expiry_date'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-envelope-paper"></i> Letter Date from
                                Central</label>
                            <?= $form->inputBox('letter_date_from_central', ['class' => 'form-control', ], 'date'); ?>
                            <small class="text-danger"><?= $validator->error('letter_date_from_central'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-envelope-paper-fill"></i> Letter Date from
                                Branch</label>
                            <?= $form->inputBox('letter_date_from_branch', ['class' => 'form-control',], 'date'); ?>
                            <small class="text-danger"><?= $validator->error('letter_date_from_branch'); ?></small>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label"><i class="bi bi-exclamation-circle-fill"></i> Reason</label>
                            <?= $form->textBox('reason', ['class' => 'form-control']); ?>
                            <small class="text-danger"><?= $validator->error('reason'); ?></small>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" name="btn_update" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>