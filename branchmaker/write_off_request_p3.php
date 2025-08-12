<?php require('../config/autoload.php'); ?>
<?php $dao = new DataAccess(); ?>
<?php include('header.php'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Write-Off Requests</h4>
            <a href="add_write_off_request.php" class="btn btn-light btn-sm">+ Add New</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Request ID</th>
                            <th scope="col">Account No</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Total Balance</th>
                            <th scope="col">Auction Date</th>
                            <th scope="col">CLR Amount</th>
                            <th scope="col">Write-Off Amount</th>
                            <th scope="col">Letter Before Auction</th>
                            <th scope="col">Letter After Auction</th>
                            <th scope="col">Reason</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $actions = array(
                            'View' => array(
                                'label' => '<i class="bi bi-pencil-square"></i>',
                                'link' => 'submit_request_3.php',
                                'params' => array('id' => 'write_off_request_id'),
                                'attributes' => array('class' => 'btn btn-sm btn-outline-primary me-1', 'title' => 'View')
                            )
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
                            'total_balance_to_pay',
                            'date_of_auction_or_sale',
                            'clr_amount',
                            'write_off_amount',
                            'letter_issued_before_auction',
                            'letter_issued_after_auction',
                            'write_off_reason',
                            "CASE 
        WHEN write_off_request_status = 0 THEN 'Branch Requested'
        WHEN write_off_request_status = 1 THEN 'Branch Recommended'
        WHEN write_off_request_status = 2 THEN 'Zone Recommended'
        WHEN write_off_request_status = 3 THEN 'LCRD Approved'
         WHEN write_off_request_status = 4 THEN 'Drafted'
          WHEN write_off_request_status = 11 THEN 'Branch Clarification'
          WHEN write_off_request_status = 12 THEN 'Zone Clarification'
          WHEN write_off_request_status = 13 THEN 'LCRD Clarification'
        ELSE 'Unknown'
    END as write_off_request_status"
                        );


                        $join = array();

                        $table = 'write_off_request_table';

                        $users = $dao->selectAsTable($fields, $table, 'write_off_request_status=11 or write_off_request_status=12 or write_off_request_status=13', $join, $actions, $config);
                        echo $users;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>