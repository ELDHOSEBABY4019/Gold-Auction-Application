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

// Auction Request Chart Data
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

// Auction Data Capture Chart Data
$q6 = "SELECT COUNT(*) AS ar6 FROM auction_data_capture_table WHERE auc_data_cap_status=0";
$item6 = $dao->query($q6)[0]['ar6'];

$q7 = "SELECT COUNT(*) AS ar7 FROM auction_data_capture_table WHERE auc_data_cap_status=1";
$item7 = $dao->query($q7)[0]['ar7'];

$q8 = "SELECT COUNT(*) AS ar8 FROM auction_data_capture_table WHERE auc_data_cap_status=11";
$item8 = $dao->query($q8)[0]['ar8'];

$q9 = "SELECT COUNT(*) AS ar9 FROM auction_data_capture_table WHERE auc_data_cap_status=13";
$item9 = $dao->query($q9)[0]['ar9'];

// Write Off Request Chart Data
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
?>

<div class="row">
  <!-- Auction Request Chart Card -->
  <div class="col-md-12 mb-4">
    <div class="card shadow">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Auction Request Status Overview</h5>
      </div>
      <div class="card-body">
        <canvas id="auctionRequestChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Auction Data Capture Chart Card -->
  <div class="col-md-12 mb-4">
    <div class="card shadow">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Auction Data Capture Status Overview</h5>
      </div>
      <div class="card-body">
        <canvas id="auctionDataChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Write-Off Request Chart Card -->
  <div class="col-md-12 mb-4">
    <div class="card shadow">
      <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Write-Off Request Status Overview</h5>
      </div>
      <div class="card-body">
        <canvas id="writeOffChart"></canvas>
      </div>
    </div>
  </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const auctionRequestChart = new Chart(document.getElementById('auctionRequestChart').getContext('2d'), {
    type: 'bar',
    data: {
      labels: ['Branch Request', 'Branch Recommended', 'Zone Approved', 'Branch Clarification', 'Zone Clarification', 'Rejected'],
      datasets: [{
        label: 'Auction Request Status',
        data: [<?= $item0 ?>, <?= $item1 ?>, <?= $item2 ?>, <?= $item3 ?>, <?= $item4 ?>, <?= $item5 ?>],
        backgroundColor: '#4e73df'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });

  const auctionDataChart = new Chart(document.getElementById('auctionDataChart').getContext('2d'), {
    type: 'bar',
    data: {
      labels: ['Branch Request', 'Branch Approved', 'Branch Clarification', 'Rejected'],
      datasets: [{
        label: 'Auction Data Capture Status',
        data: [<?= $item6 ?>, <?= $item7 ?>, <?= $item8 ?>, <?= $item9 ?>],
        backgroundColor: '#1cc88a'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });

  const writeOffChart = new Chart(document.getElementById('writeOffChart').getContext('2d'), {
    type: 'bar',
    data: {
      labels: ['Branch Request', 'Branch Recommended', 'Zone Recommended', 'LCRD Approved', 'Branch Clarification', 'Zone Clarification', 'LCRD Clarification', 'Rejected'],
      datasets: [{
        label: 'Write Off Request Status',
        data: [<?= $item10 ?>, <?= $item11 ?>, <?= $item12 ?>, <?= $item13 ?>, <?= $item14 ?>, <?= $item15 ?>, <?= $item16 ?>, <?= $item16 ?>],
        backgroundColor: '#f6c23e'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });
</script>