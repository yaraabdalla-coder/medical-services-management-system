
<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../functions/validate.php';
require_once __DIR__ . '/../functions/db.php';





$error_message = "";

// Login Validation
if (isset($_POST['submit'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (checkEmpty($email) || checkEmpty($password)) {

        $error_message = "Please Fill All Fields";

    } elseif (!validEmail($email)) {

        $error_message = "Please Enter a Correct Email";

    } else {

        $check = getrow('admins', 'admin_email', $email);

        if ($check && password_verify($password, $check['admin_password'])) {

            $_SESSION['admin_name'] = $check['admin_name'];
            $_SESSION['admin_email'] = $check['admin_email'];
            $_SESSION['admin_id'] = $check['admin_id'];

            header("Location: " . BASE_URL . "/admin/index.php");
            exit;

        } else {

            $error_message = "Email or Password is Incorrect";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - Medical System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .login-icon {
            width: 75px;
            height: 75px;
            background: #e3f2fd;
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: auto;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .btn-login {
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">

        <div class="login-icon">✚</div>

        <h3 class="fw-bold text-primary mt-3">
            Medical System
        </h3>

        <p class="text-muted">
            Admin Login
        </p>

    </div>

    <?php if (!empty($error_message)): ?>

        <div class="alert alert-danger text-center">
            <?= htmlspecialchars($error_message) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">

            <label class="form-label fw-semibold">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email"
                required
            >

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
            >

        </div>

        <button
            type="submit"
            name="submit"
            class="btn btn-primary btn-login w-100"
        >
            Login
        </button>

    </form>

    <hr>


    <p class="text-center text-muted mt-4 mb-0 small">
        © 2026 Medical System. All Rights Reserved.
    </p>

</div>

</body>
</html>