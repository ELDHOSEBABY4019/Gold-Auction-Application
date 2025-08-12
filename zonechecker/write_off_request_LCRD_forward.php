<?php
include("dbcon.php");

if (isset($_GET['id'])) {
    $bid = intval($_GET['id']); // always sanitize input

    $sql = "UPDATE write_off_request_table SET write_off_request_status = 2 WHERE write_off_request_id = $bid";
    if ($conn->query($sql) === TRUE) {
        $message = "Write Off request has been forwarded to LCRD successfully.";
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
        <?php if (isset($message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <a href="write_off_request.php" class="btn btn-primary">Back to Write Off Requests</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
