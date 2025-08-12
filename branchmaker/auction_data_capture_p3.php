<?php require('../config/autoload.php'); ?>
<?php $dao = new DataAccess(); ?>
<?php include('header.php'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Auction Data Capture</h4>
            <a href="add_auction_data_capture.php" class="btn btn-light btn-sm">+ Add New</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Auction Req ID</th>
                            <th scope="col">Account Number</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Sanctioned Limit</th>
                            <th scope="col">Type of Recovery</th>
                            <th scope="col">Date of Auction/Sale</th>
                            <th scope="col">Closing Balance</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $actions = array(
                           
                            'View' => array(
                                'label' => '<i class="bi bi-pencil-square"></i>',
                                'link' => 'submit_request_2.php',
                                'params' => array('id' => 'auc_data_cap_id'),
                                'attributes' => array('class' => 'btn btn-sm btn-outline-primary me-1', 'title' => 'View')
                            ),
                            // 'edit' => array(
                            //     'label' => '<i class="bi bi-pencil-square"></i>',
                            //     'link' => 'editdoctordetails.php',
                            //     'params' => array('id' => 'auc_req_id'),
                            //     'attributes' => array('class' => 'btn btn-sm btn-outline-primary me-1', 'title' => 'Edit')
                            // ),
                            // 'delete' => array(
                            //     'label' => '<i class="bi bi-trash"></i>',
                            //     'link' => 'deletedoctor.php',
                            //     'params' => array('id' => 'auc_req_id'),
                            //     'attributes' => array('class' => 'btn btn-sm btn-outline-danger', 'title' => 'Delete')
                            // )
                        );


                        $config = array(
                            'auc_data_cap_id' => true,
                            'hiddenfields' => array(),
                            'actions_td' => false,
                        );

                        $join = array();
                        $fields = array(
                            's.auc_data_cap_id',
                            's.acc_no',
                            's.cust_name',
                            's.sanctioned_limit',
                            's.type_of_recovery_id',
                            's.date_of_auction_or_sale',
                            's.closing_balance',
                            "CASE 
        WHEN s.auc_data_cap_status = 0 THEN 'Branch Requested'
        WHEN s.auc_data_cap_status = 1 THEN 'Branch Approved'
        WHEN s.auc_data_cap_status = 3 THEN 'Drafted'
         WHEN s.auc_data_cap_status = 11 THEN 'Clarification'
        
        ELSE 'Unknown'
     END as auc_data_cap_status"
                        );

                        //$users = $dao->selectAsTable($fields, 'auction_request_table as s', 's.auc_req_status=0', $join, $actions, $config);
                        $users = $dao->selectAsTable($fields, 'auction_data_capture_table as s', 'auc_data_cap_status = 11', $join, $actions, $config);
                        echo $users;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>