<?php
include("dbcon.php");
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();

$info = $dao->getData('*', 'master_table', 'id=' . 1);

$elements = array(
    "write_off_limit" => $info[0]['write_off_limit']
);

$form = new FormAssist($elements, $_POST);

$labels = [
    "write_off_limit" => "Write Off Limit"
];

$rules = [
    "write_off_limit" => ["required" => true, "minlength" => 4, "integeronly" => true]
];

$validator = new FormValidator($rules, $labels);

$msg = ""; // Initialize message variable

if (isset($_POST["btn_update"])) {
    if ($validator->validate($_POST)) {
        $data = [
            "write_off_limit" => $_POST['write_off_limit'],
        ];

        $condition = 'id=' . 1;
        if ($dao->update($data, "master_table", $condition)) {
            $msg = "Update Successful";
        } else {
            $msg = "Updation Failed";
        }
    }
}
?>



<!DOCTYPE html>
<html>

<head>
    <title>Masters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container my-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-warning text-dark">
                <h3 class="mb-0">Masters</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($msg)): ?>
                    <div class="alert alert-info"><?= $msg; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="bi bi-hash"></i>Write Off Limit</label>
                            <?= $form->textBox('write_off_limit', ['class' => 'form-control']); ?>
                            <small class="text-danger"><?= $validator->error('write_off_limit'); ?></small>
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