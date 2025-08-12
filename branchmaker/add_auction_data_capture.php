<?php require('../config/autoload.php'); ?>
<?php $dao = new DataAccess(); ?>
<?php include('header.php'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Auction Data Capture</h4>
            
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Sl ID</th>
                            <th scope="col">Account Number</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $actions = array(
                            'select' => array(
                                'label' => '<i class="bi bi-pencil-square"></i>',
                                'link' => 'add_auction_data_capture_p2.php',
                                'params' => array('id' => 'auc_req_id'),
                                'attributes' => array('class' => 'btn btn-sm btn-outline-primary me-1', 'title' => 'Edit')
                            ),
                        );


                        $config = array(
                            'auc_req_id' => true,
                            'hiddenfields' => array(),
                            'actions_td' => false,
                        );

                        $join = array();
                        $fields = array('s.auc_req_id', 's.acc_no');
                        //$users = $dao->selectAsTable($fields, 'auction_request_table as s', 's.auc_req_status=0', $join, $actions, $config);
                        $users = $dao->selectAsTable($fields, 'auction_request_table as s', 'auc_req_status=2', $join, $actions, $config);
                        echo $users;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>