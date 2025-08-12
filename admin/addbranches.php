<?php
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();
$file = new FileUpload();

$elements = array("branch_name" => "");
$form = new FormAssist($elements, $_POST);

$labels = array('branch_name' => "Branch Name");

$rules = array(
    "branch_name" => array("required" => true, "minlength" => 3, "maxlength" => 30),
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_insert"])) {
    if ($validator->validate($_POST)) {
        $data = array('branch_name' => $_POST['branch_name']);
        if ($dao->insert($data, "branch_table")) {
            echo "<script> alert('New record created successfully');</script>";
        } else {
            $msg = "Registration failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Branch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">

<div class="container mt-5">
    <div class="card shadow-lg rounded">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Add Branch</h3>
        </div>
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Branch Name:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                        <?= $form->textBox('branch_name', array('class' => 'form-control')); ?>
                    </div>
                    <div class="text-danger"><?= $validator->error('branch_name'); ?></div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="btn_insert" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </div>

                <?php if (isset($msg)): ?>
                    <div class="mt-3 text-danger"><?= $msg; ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card mt-4 shadow rounded">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">All Branches</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Branch ID</th>
                        <th scope="col">Branch Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $fields = array('branch_id', 'branch_name');
                    $config = array(
                        'hiddenfields' => array(),
                        'actions_td' => false,
                    );
                    $join = array();
                    echo $dao->selectAsTable($fields, 'branch_table as s', 'branch_status=1', $join, "", $config);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</body>
</html>
