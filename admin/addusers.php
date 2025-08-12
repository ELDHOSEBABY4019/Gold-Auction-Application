<?php 
require('../config/autoload.php');
include("header.php");
$dao = new DataAccess();
$file = new FileUpload();

$elements = array(
    "user_name" => "",
    "password" => "",
    "branch_id" => "",
    "role_id" => "",
);

$form = new FormAssist($elements, $_POST);

$labels = array(
    "user_name" => "User Name",
    "password" => "Password",
    "branch_id" => "Select Branch",
    "role_id" => "Select Role",
);

$rules = array(
    // Removed alphaonly because we are using manual regex validation below
    "user_name" => array("required" => true, "minlength" => 3, "maxlength" => 30),
    "password" => array("required" => true, "minlength" => 0, "maxlength" => 100),
    "branch_id" => array("required" => true),
    "role_id" => array("required" => true),
);

$validator = new FormValidator($rules, $labels);

if (isset($_POST["btn_insert"])) {
    if ($validator->validate($_POST)) {
        // Manual regex validation for user_name to allow alphabets, numbers, and certain special chars
        if (preg_match('/^[a-zA-Z0-9._@#-]+$/', $_POST['user_name'])) {
            $data = array(
                "user_name" => $_POST['user_name'],
                "password" => $_POST['password'],
                "branch_id" => $_POST['branch_id'],
                "role_id" => $_POST['role_id'],
            );

            if ($dao->insert($data, "user_table")) {
                echo "<script> alert('New record created successfully');</script> ";
            } else {
                $msg = "Registration failed";
            }
        } else {
            $msg = "User Name contains invalid characters!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body style="background-color:#f8f9fa;">
    <div class="container mt-5">
        <div class="card shadow-lg rounded">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Adding Users</h3>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label text-primary fw-semibold fs-5">
                            <i class="bi bi-person-circle me-1"></i> User Name
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <?= $form->textBox('user_name', array('class' => 'form-control')); ?>
                        </div>
                        <div class="text-danger"><?= $validator->error('user_name'); ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-primary fw-semibold fs-5">
                            <i class="bi bi-shield-lock-fill me-1"></i> Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <?= $form->passwordBox('password', array('class' => 'form-control', 'type' => 'password')); ?>
                        </div>
                        <div class="text-danger"><?= $validator->error('password'); ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-primary fw-semibold fs-5">
                            <i class="bi bi-building me-1"></i> Select Branch
                        </label>
                        <?= $form->dropDownList('branch_id', array('class' => 'form-select'), $dao->createOptions('branch_name', 'branch_id', "branch_table")); ?>
                        <div class="text-danger"><?= $validator->error('branch_id'); ?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-primary fw-semibold fs-5">
                            <i class="bi bi-diagram-3-fill me-1"></i> Select Role
                        </label>
                        <?= $form->dropDownList('role_id', array('class' => 'form-select'), $dao->createOptions('role_name', 'role_id', "user_role")); ?>
                        <div class="text-danger"><?= $validator->error('role_id'); ?></div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" name="btn_insert" class="btn btn-success px-4">
                            <i class="bi bi-check-circle me-1"></i>Submit
                        </button>
                        <button type="reset" class="btn btn-secondary px-4">
                            <i class="bi bi-x-circle me-1"></i>Cancel
                        </button>
                    </div>

                    <?php if (isset($msg)): ?>
                        <div class="mt-3 text-danger"><?= $msg; ?></div>
                    <?php endif; ?>

                </form>
            </div>
        </div>
    </div>
</body>
</html>
