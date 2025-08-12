<?php
include("dbcon.php");
session_start(); // ✅ Start the session to use $_SESSION

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $bid = intval($_GET['id']); // ✅ Sanitize input

    $sql = "UPDATE auction_request_table SET auc_req_status = 1 WHERE auc_req_id = $bid";
    if ($conn->query($sql) === TRUE) {
        $message = "Auction request has been forwarded to zone successfully.";
    } else {
        $message = "Error updating record: " . $conn->error;
    }
} else {
    $message = "Invalid request.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Auction Forward</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-<?= strpos($message, 'Error') === false ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
            <?= $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <a href="auction_request.php" class="btn btn-primary">Back to Auction Requests</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
