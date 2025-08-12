<?php require('../config/autoload.php'); ?>
<?php $dao = new DataAccess(); ?>
<?php include('header.php'); ?>
<?php
// Auction Request Dashboard Queries
$q01 = "SELECT COUNT(*) AS ar01 FROM customer_table WHERE cust_status=1 ";
$item01 = $dao->query($q01)[0]['ar01'];

$q02 = "SELECT COUNT(*) AS ar02 FROM auction_request_table WHERE auc_req_status=2";
$item02 = $dao->query($q02)[0]['ar02'];

$q03 = "SELECT COUNT(*) AS ar03 FROM auction_request_table WHERE auc_req_status=10";
$item03 = $dao->query($q03)[0]['ar03'];


?>


<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <h1>Remaining Request to Sent</h1>
        <div class="row">
          <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-primary card-round">
              <div class="card-body">
                <div class="row">
                  <div class="col-5">
                    <div class="icon-big text-center">
                      <i class="fas fa-users"></i>
                    </div>
                  </div>
                  <div class="col-7 col-stats">
                    <div class="numbers">
                      <p class="card-category">Auction Request </p>
                      <h4 class="card-title"><?php echo $item01; ?></h4> 
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-secondary card-round">
              <div class="card-body">
                <div class="row">
                  <div class="col-5">
                    <div class="icon-big text-center">
                      <i class="far fa-check-circle"></i>
                    </div>
                  </div>
                  <div class="col-7 col-stats">
                    <div class="numbers">
                      <p class="card-category">Auction Data Capture</p>
                      <h4 class="card-title"> <?php echo $item02; ?></h4> 
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-success card-round">
              <div class="card-body">
                <div class="row">
                  <div class="col-5">
                    <div class="icon-big text-center">
                      <i class="far fa-check-circle"></i>
                    </div>
                  </div>
                  <div class="col-7 col-stats">
                    <div class="numbers">
                      <p class="card-category">Write Off Request</p>
                      <h4 class="card-title"><?php echo $item03; ?></h4> 
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> <!-- end row -->
      </div>
    </div>
  </div>
</div>
<?php
// Auction Request Dashboard Queries
$q0 = "SELECT COUNT(*) AS ar0 FROM auction_request_table WHERE auc_req_status=0";
$item0 = $dao->query($q0)[0]['ar0'];

$q1 = "SELECT COUNT(*) AS ar1 FROM auction_request_table WHERE auc_req_status=1";
$item1 = $dao->query($q1)[0]['ar1'];

$q2 = "SELECT COUNT(*) AS ar2 FROM auction_request_table WHERE auc_req_status IN (2, 10, 20)";
$item2 = $dao->query($q2)[0]['ar2'];

$q3 = "SELECT COUNT(*) AS ar3 FROM auction_request_table WHERE auc_req_status=11";
$item3 = $dao->query($q3)[0]['ar3'];

$q4 = "SELECT COUNT(*) AS ar4 FROM auction_request_table WHERE auc_req_status=12";
$item4 = $dao->query($q4)[0]['ar4'];

$q5 = "SELECT COUNT(*) AS ar5 FROM auction_request_table WHERE auc_req_status=13";
$item5 = $dao->query($q5)[0]['ar5'];
?>
<!-- Auction Request Cards -->
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <h1>Auction Request</h1>
        <div class="row">
          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item0; ?></h1>
                <h5 class="op-8">Branch Request</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item1; ?></h1>
                <h5 class="op-8">Branch Recommended</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item2; ?></h1>
                <h5 class="op-8">Zone Approved</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item3; ?></h1>
                <h5 class="op-8">Branch Clarification</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item4; ?></h1>
                <h5 class="op-8">Zone Clarification</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item5; ?></h1>
                <h5 class="op-8">Rejected</h5>
              </div>
            </div>
          </div>
        </div> <!-- end row -->
      </div>
    </div>
  </div>
</div>


<?php
// Auction Data Capture Dashboard Queries
$q6 = "SELECT COUNT(*) AS ar6 FROM auction_data_capture_table WHERE auc_data_cap_status=0";
$item6 = $dao->query($q6)[0]['ar6'];

$q7 = "SELECT COUNT(*) AS ar7 FROM auction_data_capture_table WHERE auc_data_cap_status=1";
$item7 = $dao->query($q7)[0]['ar7'];

$q8 = "SELECT COUNT(*) AS ar8 FROM auction_data_capture_table WHERE auc_data_cap_status=11";
$item8 = $dao->query($q8)[0]['ar8'];

$q9 = "SELECT COUNT(*) AS ar9 FROM auction_data_capture_table WHERE auc_data_cap_status=13";
$item9 = $dao->query($q9)[0]['ar9'];

?>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <h1>Auction Data Capture</h1>
        <div class="row">
          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item6; ?></h1>
                <h5 class="op-8">Branch Request</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item7; ?></h1>
                <h5 class="op-8">Branch Approved</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item8; ?></h1>
                <h5 class="op-8">Branch Clarification</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item9; ?></h1>
                <h5 class="op-8">Rejected</h5>
              </div>
            </div>
          </div>
        </div> <!-- end row -->
      </div>
    </div>
  </div>
</div>


<?php
// Write Off Request Dashboard Queries
$q10 = "SELECT COUNT(*) AS ar10 FROM write_off_request_table WHERE write_off_request_status=0";
$item10 = $dao->query($q10)[0]['ar10'];

$q11 = "SELECT COUNT(*) AS ar11 FROM write_off_request_table WHERE write_off_request_status=1";
$item11 = $dao->query($q11)[0]['ar11'];

$q12 = "SELECT COUNT(*) AS ar12 FROM write_off_request_table WHERE write_off_request_status=2";
$item12 = $dao->query($q12)[0]['ar12'];

$q13 = "SELECT COUNT(*) AS ar13 FROM write_off_request_table WHERE write_off_request_status=3";
$item13 = $dao->query($q13)[0]['ar13'];

$q14 = "SELECT COUNT(*) AS ar14 FROM write_off_request_table WHERE write_off_request_status=11";
$item14 = $dao->query($q14)[0]['ar14'];

$q15 = "SELECT COUNT(*) AS ar15 FROM write_off_request_table WHERE write_off_request_status=12";
$item15 = $dao->query($q15)[0]['ar15'];

$q16 = "SELECT COUNT(*) AS ar16 FROM write_off_request_table WHERE write_off_request_status=13";
$item16 = $dao->query($q16)[0]['ar16'];

$q17 = "SELECT COUNT(*) AS ar17 FROM write_off_request_table WHERE write_off_request_status=13";
$item17 = $dao->query($q17)[0]['ar17'];

?>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-body">
        <h1>Write Off Request</h1>
        <div class="row">
          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item10; ?></h1>
                <h5 class="op-8">Branch Request</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item11; ?></h1>
                <h5 class="op-8">Branch Recommended</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item12; ?></h1>
                <h5 class="op-8">Zone Recommended</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item13; ?></h1>
                <h5 class="op-8">LCRD Approved</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item14; ?></h1>
                <h5 class="op-8">Branch Clarification</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item15; ?></h1>
                <h5 class="op-8">Zone Clarification</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item16; ?></h1>
                <h5 class="op-8">LCRD Clarification</h5>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card card-secondary">
              <div class="card-body skew-shadow">
                <h1><?php echo $item16; ?></h1>
                <h5 class="op-8">Rejected</h5>
              </div>
            </div>
          </div>
        </div> <!-- end row -->
      </div>
    </div>
  </div>
</div>