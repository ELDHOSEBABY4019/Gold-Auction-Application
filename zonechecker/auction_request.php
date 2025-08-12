<?php require('../config/autoload.php'); ?>
<?php $dao = new DataAccess(); ?>
<?php include('header.php'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Auction Requests</h4>
            <!-- <a href="add_auction_request.php" class="btn btn-light btn-sm">+ Add New</a> -->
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
                            <th scope="col">Expiry Date</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $actions = array(
                            // 'edit' => array(
                            //     'label' => '<i class="bi bi-pencil-square"></i>',
                            //     'link' => 'editdoctordetails.php',
                            //     'params' => array('id' => 'auc_req_id'),
                            //     'attributes' => array('class' => 'btn btn-sm btn-outline-primary me-1', 'title' => 'Edit')
                            // ),
                            'View Details' => array(
                                'label' => '<i class="bi bi-eye"></i>',
                                'link' => 'auction_request_view.php',
                                'params' => array('id' => 'auc_req_id'),
                                'attributes' => array('class' => 'btn btn-sm btn-outline-primary', 'title' => 'View Details')
                            ),
                            // 'Approve Request' => array(
                            //     'label' => '<i class="bi bi-box-arrow-up-right"></i>',
                            //     'link' => 'auction_request_approve.php',
                            //     'params' => array('id' => 'auc_req_id'),
                            //     'attributes' => array('class' => 'btn btn-sm btn-outline-danger', 'title' => 'Approve Request')
                            // )
                        );


                        $config = array(
                            'auc_req_id' => true,
                            'hiddenfields' => array(),
                            'actions_td' => false,
                        );

                        $join = array();
                        $fields = array(
                            's.auc_req_id',
                            's.acc_no',
                            's.cust_name',
                            's.sanctioned_limit',
                            's.expiry_date',
                            "CASE 
        WHEN s.auc_req_status = 0 THEN 'Branch Requested'
        WHEN s.auc_req_status = 1 THEN 'Branch Recommended'
        WHEN s.auc_req_status = 2 THEN 'Zone Approved'
        ELSE 'Unknown'
     END as auc_req_status"
                        );

                        //$users = $dao->selectAsTable($fields, 'auction_request_table as s', 's.auc_req_status=0', $join, $actions, $config);
                        $users = $dao->selectAsTable($fields, 'auction_request_table as s', 'auc_req_status=1', $join, $actions, $config);
                        echo $users;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>