<?php
require('../config/autoload.php');
$dao = new DataAccess();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = '';
$role_id = 2; // Branch Checker role ID

if (isset($_POST['btn_login'])) {
    $username = $_POST['user_name'];
    $password = $_POST['password'];

    $user = $dao->getData('*', 'user_table', "user_name='$username' AND password='$password' AND user_status=1 AND role_id=$role_id");

    if (!empty($user)) {
        $_SESSION['user_id'] = $user[0]['user_id'];
        $_SESSION['branchchecker_name'] = $user[0]['user_name'];
        $_SESSION['role_id'] = $user[0]['role_id'];
        $_SESSION['branch_id'] = $user[0]['branch_id'];

        header('Location: homepage.php');
        exit;
    } else {
        $msg = "Invalid Branch Checker credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Branch Checker Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5fafd, #ffffff);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .login-card {
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
            padding: 40px 30px;
        }

        .login-header {
            background: linear-gradient(90deg, #004d40, #00796b);
            color: white;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-label {
            font-weight: 600;
            color: #004d40;
        }

        .form-control {
            border-radius: 10px;
            box-shadow: none !important;
        }

        .btn-primary {
            background-color: #004d40;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            padding: 10px;
        }

        .btn-primary:hover {
            background-color: #00332c;
        }

        .footer-text {
            text-align: center;
            font-size: 0.85rem;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">
            <div class="login-card">
                <div class="login-header">
                    <h4>Branch Checker Login</h4>
                </div>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="user_name" class="form-control" required placeholder="Enter username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Enter password">
                    </div>
                    <?php if ($msg): ?>
                        <div class="alert alert-danger py-1 mt-2"><?= $msg; ?></div>
                    <?php endif; ?>
                    <div class="d-grid mt-4">
                        <button type="submit" name="btn_login" class="btn btn-primary">Login</button>
                    </div>
                </form>
                <div class="footer-text">&copy; 2025 Your Bank Name. All rights reserved.</div>
            </div>
        </div>
    </div>
</body>

</html>
