<?php require('../config/autoload.php'); ?>
<?php include('header.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>User Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">

<?php
$dao = new DataAccess();

$actions = array(
    // 'edit' => array(
    //     'label' => '<i class="fas fa-envelope"></i>',
    //     'link' => 'send.php',
    //     'params' => array('id' => 'user_id'),
    //     'attributes' => array('class' => 'btn btn-icon btn-sm btn-info')
    // ),
);

$config = array(
    'user_id' => true,
    'hiddenfields' => array(),
    'actions_td' => false,
);

$join = array(
    'branch_table as bt' => array('bt.branch_id=s.branch_id', 'join'),
    'user_role as rt' => array('rt.role_id=s.role_id', 'join'),
);

$fields = array('s.user_id', 's.user_name', 's.password', 'bt.branch_name', 'rt.role_name');
$users = $dao->selectAsTable($fields, 'user_table as s', 's.user_status=1', $join, $actions, $config);
?>

<div class="container mt-5">
    <div class="card shadow-lg rounded">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">User Details</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">User ID</th>
                            <th scope="col">User Name</th>
                            <th scope="col">Password</th>
                            <th scope="col">Branch</th>
                            <th scope="col">Role</th>
                            <!-- <th scope="col">Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?= $users; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
