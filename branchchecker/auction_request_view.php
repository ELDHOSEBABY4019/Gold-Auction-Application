<?php
include("dbcon.php");
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();

// Fetching existing customer data using sol_id
$info = $dao->getData('*', 'auction_request_table', 'auc_req_id=' . $_GET['id']);

$_SESSION['auc_req_id'] = $_GET['id'];


$elements = array(
    "acc_no" => $info[0]['acc_no'],
    "cust_name" => $info[0]['cust_name'],
    "sanctioned_limit" => $info[0]['sanctioned_limit'],
    "expiry_date" => $info[0]['expiry_date'],
    "letter_date_from_central" => $info[0]['letter_date_from_central'],
    "letter_date_from_branch" => $info[0]['letter_date_from_branch'],
    "reason" => $info[0]['reason'],
);
$form = new FormAssist($elements, $_POST);

$labels = [
    "acc_no" => "Account Number",
    "cust_name" => "Customer Name",
    "sanctioned_limit" => "Sanctioned Limit",
    "expiry_date" => "Expiry Date",
    "letter_date_from_central" => "Date of Letter from Central",
    "letter_date_from_branch" => "Date of Letter from Branch",
    "reason" => "Reason for Recovery"
];

$rules = [
    "acc_no" => ["required" => true, "minlength" => 1, "maxlength" => 30, "integeronly" => true],
    "cust_name" => ["required" => true, "minlength" => 3, "maxlength" => 30,],
    "sanctioned_limit" => ["required" => true, "minlength" => 1, "maxlength" => 10, "integeronly" => true],
    "expiry_date" => ["required" => true],
    "letter_date_from_central" => ["required" => true],
    "letter_date_from_branch" => ["required" => true],
    "reason" => ["required" => true, "minlength" => 3, "maxlength" => 120]
];

$validator = new FormValidator($rules, $labels);



if (isset($_POST["btn_insert"])) {
    if ($validator->validate($_POST)) {

        // Check which button was clicked
        $aucStatus = ($_POST["btn_insert"] === "draft") ? 3 : 0;

        $data = [
            'acc_no' => $_POST['acc_no'],
            'cust_name' => $_POST['cust_name'],
            'sanctioned_limit' => $_POST['sanctioned_limit'],
            'expiry_date' => $_POST['expiry_date'],
            'letter_date_from_central' => $_POST['letter_date_from_central'],
            'letter_date_from_branch' => $_POST['letter_date_from_branch'],
            'reason' => $_POST['reason'],
            'auc_req_status' => $aucStatus
        ];

        if ($dao->insert($data, "auction_request_table")) {
            $msg = "Successfully Inserted";



            $bid = $info[0]['sol_id'];
            $sql = "UPDATE customer_table SET cust_status=0 WHERE sol_id=" . $bid;
            $conn->query($sql);


        } else {
            $msg = "Insertion Failed";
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
            background-color: #f5f7fa;
        }

        .form-control {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            transition: 0.3s;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.2);
        }

        .form-label i {
            margin-right: 6px;
            color: #0d6efd;
        }

        .card {
            border-radius: 1rem;
        }

        .btn {
            border-radius: 0.5rem;
            padding: 0.5rem 2rem;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Add Auction Request</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($msg)): ?>
                    <div class="alert alert-info"><?= $msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="acc_no"><i class="bi bi-hash"></i>Account Number</label>
                            <?= $form->textBox('acc_no', [
                                'class' => 'form-control',
                                'readonly' => true
                            ]); ?>
                            <small class="text-danger"><?= $validator->error('acc_no'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="cust_name"><i class="bi bi-person-fill"></i>Customer
                                Name</label>
                            <?= $form->textBox('cust_name', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('cust_name'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="sanctioned_limit"><i class="bi bi-cash-stack"></i>Sanctioned
                                Limit</label>
                            <?= $form->textBox('sanctioned_limit', ['class' => 'form-control', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('sanctioned_limit'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="expiry_date"><i class="bi bi-calendar-event"></i>Expiry
                                Date</label>
                            <?= $form->inputBox('expiry_date', ['class' => 'form-control', 'readonly' => true], "date"); ?>
                            <small class="text-danger"><?= $validator->error('expiry_date'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="letter_date_from_central"><i
                                    class="bi bi-envelope-paper"></i>Letter Date from Central</label>
                            <?= $form->inputBox('letter_date_from_central', ['class' => 'form-control', 'readonly' => true], "date"); ?>
                            <small class="text-danger"><?= $validator->error('letter_date_from_central'); ?></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="letter_date_from_branch"><i
                                    class="bi bi-envelope-paper-fill"></i>Letter Date from Branch</label>
                            <?= $form->inputBox('letter_date_from_branch', ['class' => 'form-control', 'readonly' => true], "date"); ?>
                            <small class="text-danger"><?= $validator->error('letter_date_from_branch'); ?></small>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label" for="reason"><i class="bi bi-exclamation-circle-fill"></i>Reason
                                for Recovery</label>
                            <?= $form->textBox('reason', ['class' => 'form-control', 'placeholder' => 'Enter reason', 'readonly' => true]); ?>
                            <small class="text-danger"><?= $validator->error('reason'); ?></small>
                        </div>
                    </div>
                    <div class="text-end">
                        <!-- <button type="submit" name="btn_insert" value="rejected" class="btn btn-danger me-2">
                            <i class="bi bi-x-circle"></i> Rejected
                        </button>

                        <button type="submit" name="btn_insert" value="draft" class="btn btn-secondary me-2">
                            <i class="bi bi-question-circle"></i> Clarification
                        </button> -->
                        <a href="auction_request_rejected.php?id=<?= $_GET['id']; ?>" class="btn btn-danger me-2">
                            <i class="bi bi-check-circle"></i> Rejected
                        </a>
                        <a href="auction_request_clarification.php?id=<?= $_GET['id']; ?>" class="btn btn-secondary me-2">
                            <i class="bi bi-check-circle"></i> Clarification
                        </a>
                        <a href="auction_request_zone_forward.php?id=<?= $_GET['id']; ?>" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Forward To Zone
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>