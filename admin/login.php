<?php
require('../config/autoload.php');
$dao = new DataAccess();
$elements = array("username" => "", "userpass" => "");
$form = new FormAssist($elements, $_POST);

$rules = array(
    'username' => array('required' => true),
    'userpass' => array('required' => true),
);
$validator = new FormValidator($rules);

if (isset($_POST['login'])) {
    if ($validator->validate($_POST)) {
        $data = array(
            'username' => $_POST['username'],
            'userpass' => $_POST['userpass']
        );

        // This should return the full row with usertype
        if ($info = $dao->login($data, 'admin')) {
            $_SESSION['username'] = $info['username'];
            $_SESSION['usertype'] = $info['usertype'];

            echo "<script> location.replace('homepage.php'); </script>";

        } else {
            echo "<script> alert('Invalid username or password');</script> ";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border-radius: 30px;
        }

        .btn-primary {
            border-radius: 30px;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: #2575fc;
        }

        .error {
            color: red;
            font-size: 0.875rem;
            margin-top: -10px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card p-4">
                    <div class="text-center mb-4">
                        <div class="logo">MyLogin</div>
                        <p class="text-muted">Welcome back! Please login</p>
                    </div>
                    <form method="POST">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-user"></i></span>
                                <?= $form->textBox('username', ['class' => 'form-control', 'placeholder' => 'Username']) ?>
                            </div>
                            <?php if (isset($validator))
                                echo $validator->error('username'); ?>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                <?= $form->passwordBox('userpass', ['class' => 'form-control', 'placeholder' => 'Password']) ?>
                            </div>
                            <?php if (isset($validator))
                                echo $validator->error('userpass'); ?>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-primary">
                                Login
                            </button>
                        </div>
                    </form>
                    <p class="mt-3 text-center text-muted">
                        Don't have an account? <a href="#">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>