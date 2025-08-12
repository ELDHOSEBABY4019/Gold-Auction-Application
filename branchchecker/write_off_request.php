<?php require('../config/autoload.php'); ?>
<?php $dao = new DataAccess(); ?>
<?php include('header.php'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Write-Off Requests</h4>
            <!-- <a href="add_write_off_request.php" class="btn btn-light btn-sm">+ Add New</a> -->
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Write Off ID</th>
                            <th scope="col">Account No</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $actions = array(
                            'View Details' => array(
                                'label' => '<i class="bi bi-eye"></i>',
                                'link' => 'write_off_request_view.php',
                                'params' => array('id' => 'write_off_request_id'),
                                'attributes' => array('class' => 'btn btn-sm btn-outline-primary', 'title' => 'View Details')
                            ),
                        ); // Add edit/delete if needed

                        $config = array(
                            'write_off_request_id' => true,
                            'hiddenfields' => array(),
                            'actions_td' => false,
                        );

                        $fields = array(
                            'write_off_request_id',
                            'acc_no',
                            'cust_name',
                            


                        );

                        $join = array();

                        $table = 'write_off_request_table';

                        $users = $dao->selectAsTable($fields, $table, 'write_off_request_status=0', $join, $actions, $config);
                        echo $users;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
