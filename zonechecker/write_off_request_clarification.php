<?php
include("dbcon.php");
session_start(); // ✅ Start the session to use $_SESSION

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $bid = intval($_GET['id']); // ✅ Sanitize input

    $sql = "UPDATE write_off_request_table SET write_off_request_status = 12 WHERE write_off_request_id = $bid";
    if ($conn->query($sql) === TRUE) {
        $message = "Write off request has been sented for clarification.";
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
    <title>Write Off Request Forward</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-<?= strpos($message, 'Error') === false ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
            <?= $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <a href="write_off_request.php" class="btn btn-primary">Back to Write Off Requests</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
