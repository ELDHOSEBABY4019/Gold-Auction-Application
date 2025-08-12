<?php
require('../config/autoload.php');
include("header.php");

$dao = new DataAccess();

// Fetch all records from the table
//$records = $dao->getData("*", "notice_table", "1=1 ORDER BY sl_no DESC");
$records = $dao->getData("*", "notice_table", "status = 1 ORDER BY sl_no DESC");

?>

<!DOCTYPE html>
<html>

<head>
    <title>Uploaded Notices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body style="background-color:#f1f3f5;">
    <div class="container mt-5">
        <div class="card shadow rounded">
            <div class="card-header bg-dark text-white">
                <h4><i class="bi bi-table me-2"></i>Uploaded Excel Notice Records</h4>
            </div>
            <div class="card-body">
                <!-- Nested Card -->
                <div class="card shadow-sm rounded">
                    <div class="card-header d-flex justify-content-between align-items-center bg-light">
                        <h5 class="mb-0 text-dark">Notice Records</h5>
                        <a href="notice_file_upload.php" class="btn btn-success btn-sm">
                            <i class="bi bi-plus-circle"></i> Add New
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($records)): ?>
                            <div class="alert alert-warning">No records found.</div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover align-middle">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Sl No</th>
                                            <th>From Date</th>
                                            <th>To Date</th>
                                            <th>Uploaded File</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($records as $row): ?>
                                            <tr>
                                                <td><?= $row['sl_no']; ?></td>
                                                <td><?= $row['from_date']; ?></td>
                                                <td><?= $row['to_date']; ?></td>
                                                <td><?= htmlspecialchars($row['data_file']); ?></td>

                                                <td>
                                                    

                                                    <a href="../uploads/<?= urlencode($row['data_file']); ?>" download
                                                        class="btn btn-sm btn-primary ms-2">
                                                        <i class="bi bi-download"></i> Download
                                                    </a>

                                                    <a href="update_notice_status.php?sl_no=<?= urlencode($row['sl_no']); ?>"
                                                        class="btn btn-sm btn-danger ms-2"
                                                        onclick="return confirm('Are you sure you want to mark this record as deleted?');">
                                                        <i class="bi bi-trash"></i> Mark as Deleted
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- End Nested Card -->
                <a href="upload_page_name.php" class="btn btn-secondary mt-3">
                    <i class="bi bi-arrow-left"></i> Back to Upload Page
                </a>
            </div>
        </div>
    </div>
</body>

</html>