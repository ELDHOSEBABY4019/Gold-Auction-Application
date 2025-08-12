<?php
require('../config/autoload.php');

$dao = new DataAccess();

// Check if 'sl_no' is received from the request
if (isset($_GET['sl_no'])) {
    $sl_no = $_GET['sl_no'];

    // Update status to 0
    $updateStatusNotice = $dao->update(["status" => 0], "notice_table", "sl_no = $sl_no");

    $updateStatusCustomer = $dao->update(["cust_status" => 0], "customer_table", "sl_no = $sl_no");

    if ($updateStatusNotice) {
        header("Location: uploaded_notices.php?msg=Record status updated successfully");
    } else {
        header("Location: uploaded_notices.php?msg=Failed to update record status");
    }

    if ($updateStatusCustomer) {
        header("Location: uploaded_notices.php?msg=Record status updated successfully");
    } else {
        header("Location: uploaded_notices.php?msg=Failed to update record status");
    }
    exit();
}
?>
