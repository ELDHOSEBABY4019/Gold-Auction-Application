<?php
require('../config/autoload.php');
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

include("header.php");


// $q="select * from doc_table where status=1 and did=" . $cid;

//                     $info = $dao->query($q);

$file = $_GET['file'] ?? '';

if (!$file || !file_exists("../uploads/" . $file)) {
    die("Invalid or missing file.");
}

$spreadsheet = IOFactory::load("../uploads/" . $file);
$worksheet = $spreadsheet->getActiveSheet();
$rows = $worksheet->toArray();

// Set fixed indexes (based on Excel format — no dynamic headers used)
$columnIndexes = [

    'branch_name' => 0,
    'cust_id' => 1,
    'acc_no' => 4,
    'expiry_date' => 5,
    'tracking_no' => 9,
    'notice' => 10,
];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Excel Data View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body style="background-color:#f8f9fa;">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h4>Excel File: <?= htmlspecialchars($file); ?></h4>
            </div>
            <div class="card-body">
                <?php if (empty($rows) || count($rows) < 2): ?>
                    <div class="alert alert-warning">No data found in Excel file.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <?php foreach ($columnIndexes as $name => $index): ?>
                                        <th><?= htmlspecialchars($name); ?></th>
                                    <?php endforeach; ?>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 1; $i < count($rows); $i++): ?>
                                    <tr>
                                        <?php foreach ($columnIndexes as $key => $index): ?>
                                            <?php if ($key === 'notice'): ?>
                                                <?php $pdfFile = $rows[$i][$index] ?? ''; ?>
                                                <td>
                                                    <?php if (!empty($pdfFile)): ?>
                                                        <a href="../uploads/notices/<?= urlencode($pdfFile); ?>" target="_blank" download>
                                                            Download PDF
                                                        </a>
                                                    <?php else: ?>
                                                        No file
                                                    <?php endif; ?>
                                                </td>
                                            <?php else: ?>
                                                <td><?= htmlspecialchars($rows[$i][$index] ?? ''); ?></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                        <td>
                                            <a href="viewdata.php?id=<?= urlencode($rows[$i][1] ?? '') ?>" title="View">
                                                <i class="bi bi-eye" style="color: black;"></i>
                                            </a>
                                        </td>

                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <a href="view_notice_file_upload.php" class="btn btn-secondary mt-3">
                    Back to Notices
                </a>
            </div>
        </div>
    </div>
</body>

</html>