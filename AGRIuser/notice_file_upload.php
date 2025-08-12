<?php
require('../config/autoload.php');
include("header.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use PhpOffice\PhpSpreadsheet\IOFactory;
require __DIR__ . '/../vendor/autoload.php';

$dao = new DataAccess();
$a = $_SESSION['branch_id'];

if (isset($_POST['btn_upload'])) {
    $fromDate = $_POST['from_date'];
    $toDate = $_POST['to_date'];
    $fileName = $_FILES['excel_file']['name'];
    $fileTmp = $_FILES['excel_file']['tmp_name'];

    if (empty($fromDate) || empty($toDate)) {
        echo "<script>alert('Both From Date and To Date are required.'); window.history.back();</script>";
        exit();
    }
    if ($fromDate === $toDate) {
        echo "<script>alert('From Date and To Date cannot be the same.'); window.history.back();</script>";
        exit();
    }
    if ($fromDate > $toDate) {
        echo "<script>alert('From Date cannot be later than To Date.'); window.history.back();</script>";
        exit();
    }
    if ($fromDate > date('Y-m-d') || $toDate > date('Y-m-d')) {
        echo "<script>alert('Dates cannot be in the future.'); window.history.back();</script>";
        exit();
    }

    $allowedExt = ['xls', 'xlsx'];
    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
    if (!in_array($ext, $allowedExt)) {
        echo "<script>alert('Invalid file type. Only .xls and .xlsx allowed.'); window.history.back();</script>";
        exit();
    }

    try {
        $spreadsheet = IOFactory::load($fileTmp);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $accountNumbers = [];
        $validatedRows = [];

        foreach ($rows as $i => $row) {
            if ($i == 0) continue;

            $accNo = trim($row[4]);

            if (!empty($accNo)) {
                if (in_array($accNo, $accountNumbers)) {
                    echo "<script>alert('Duplicate Account Number \"$accNo\" found in Excel.'); window.history.back();</script>";
                    exit();
                }
                $accountNumbers[] = $accNo;

                $existingAcc = $dao->getData('acc_no', 'customer_table', "acc_no = '$accNo'");
                if (!empty($existingAcc)) {
                    echo "<script>alert('Account Number \"$accNo\" already exists in the database.'); window.history.back();</script>";
                    exit();
                }
            }

            $expiryDate = !empty($row[7]) ? date('Y-m-d', strtotime($row[7])) : null;
            if ($expiryDate && ($expiryDate < $fromDate || $expiryDate > $toDate)) {
                echo "<script>alert('Some expiry dates are outside the selected range.'); window.history.back();</script>";
                exit();
            }

            $validatedRows[] = $row;
        }

        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $uniqueName = time() . "_" . $fileName;
        $uploadPath = $uploadDir . $uniqueName;

        if (move_uploaded_file($fileTmp, $uploadPath)) {
            $data = [
                "from_date" => $fromDate,
                "to_date" => $toDate,
                "data_file" => $uniqueName
            ];

            if ($dao->insert($data, "notice_table")) {
                $lastNoticeQuery = $dao->getData("sl_no", "notice_table", "1=1 ORDER BY sl_no DESC LIMIT 1");
                $lastNoticeId = $lastNoticeQuery[0]['sl_no'] ?? null;

                foreach ($validatedRows as $row) {
                    $customerData = [
                        'branch_id' => $a ?? null,
                        'branch_name' => $row[0] ?? null,
                        'cust_id' => $row[1] ?? null,
                        'cust_name' => $row[2] ?? null,
                        'cust_address' => $row[3] ?? null,
                        'acc_no' => $row[4] ?? null,
                        'expiry_date' => !empty($row[5]) ? date('Y-m-d', strtotime($row[5])) : null,
                        'letter_date_from_central' => !empty($row[7]) ? date('Y-m-d', strtotime($row[7])) : null,
                        'letter_date_from_branch' => !empty($row[8]) ? date('Y-m-d', strtotime($row[8])) : null,
                        'sanctioned_limit' => $row[6] ?? null,
                        'tracking_no' => $row[9] ?? null,
                        'notice' => $row[10] ?? null,
                        'clr_amount' => $row[11] ?? 0,
                        'sl_no' => $lastNoticeId,
                        'cust_status' => 1
                    ];

                    $dao->insert($customerData, "customer_table");
                }

                echo "<script>
                    alert('Record inserted and file uploaded successfully.');
                    window.location.href='view_notice_file_upload.php';
                </script>";
            } else {
                echo "<script>alert('Failed to insert into notice table.'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('File upload failed.'); window.history.back();</script>";
            exit();
        }
    } catch (Exception $e) {
        echo "<script>alert('Error reading Excel file: " . $e->getMessage() . "'); window.history.back();</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Excel Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">
    <div class="container mt-5">
        <div class="card shadow-lg rounded">
            <div class="card-header bg-primary text-white">
                <h3><i class="bi bi-file-earmark-arrow-up me-2"></i>Upload Excel File to Database</h3>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label text-primary fw-semibold fs-5">
                            <i class="bi bi-calendar-date me-1"></i> From Date
                        </label>
                        <input type="date" name="from_date" class="form-control" required placeholder="dd-mm-yyyy">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary fw-semibold fs-5">
                            <i class="bi bi-calendar-date me-1"></i> To Date
                        </label>
                        <input type="date" name="to_date" class="form-control" required placeholder="dd-mm-yyyy">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary fw-semibold fs-5">
                            <i class="bi bi-upload me-1"></i> Upload Excel File
                        </label>
                        <input type="file" name="excel_file" class="form-control" accept=".xls,.xlsx" required>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" name="btn_upload" class="btn btn-success px-4">
                            <i class="bi bi-check-circle me-1"></i>Submit
                        </button>
                        <button type="reset" class="btn btn-secondary px-4">
                            <i class="bi bi-x-circle me-1"></i>Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
