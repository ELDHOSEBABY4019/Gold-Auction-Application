<?php
require('../config/autoload.php');
$dao = new DataAccess();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = '';
$role_id = 5; // ABD / AGRI User login role ID

if (isset($_POST['btn_login'])) {
    $username = $_POST['user_name'];
    $password = $_POST['password'];

    $user = $dao->getData('*', 'user_table', "user_name='$username' AND password='$password' AND user_status=1 AND role_id=$role_id");

    if (!empty($user)) {
        $_SESSION['user_id'] = $user[0]['user_id'];
        $_SESSION['agriuser_name'] = $user[0]['user_name'];
        $_SESSION['role_id'] = $user[0]['role_id'];
        $_SESSION['branch_id'] = $user[0]['branch_id'];

        header('Location: homepage.php');
        exit;
    } else {
        $msg = "Invalid ABD / AGRI User credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>ABD / AGRI User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #f0f8ff, #e6f7ff);
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            border-radius: 15px;
            background-color: #ffffff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 450px;
        }

        .login-header {
            background-color: #005f73;
            border-radius: 10px 10px 0 0;
            padding: 15px;
            text-align: center;
            color: white;
        }

        .form-label {
            font-weight: 600;
            color: #005f73;
        }

        .btn-primary {
            background-color: #005f73;
            border: none;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #003d4d;
        }

        .text-muted small {
            font-size: 0.85em;
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="login-card">
            <div class="login-header">
                <h4>ABD / AGRI User Login</h4>
            </div>
            <form method="POST">
                <div class="mb-3 mt-4">
                    <label class="form-label">Username</label>
                    <input type="text" name="user_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <?php if ($msg): ?>
                    <div class="alert alert-danger py-1"><?= $msg; ?></div>
                <?php endif; ?>
                <div class="d-grid mt-3">
                    <button type="submit" name="btn_login" class="btn btn-primary">Login</button>
                </div>
                <div class="text-center text-muted mt-4 small">
                    &copy; 2025 Your Bank Name. All rights reserved.
                </div>
            </form>
        </div>
    </div>
</body>

</html>
