<?php
require_once __DIR__ . '/../../../config.php';

$isAdmin = isset($_SESSION['admin_id']);
$isUser  = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Medical System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">
            Medical System
        </a>

        <ul class="navbar-nav ms-auto">


            <?php if ($isAdmin): ?>

                <!-- Admin Links -->

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        Cities
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/cities/add.php">Add City</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/cities/view.php">View All Cities</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        Services
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/services/add.php">Add Service</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/services/view.php">View All Services</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        Orders
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/orders/add.php">Add Order</a></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/orders/view.php">View All Orders</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        Admin
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/admins/add.php">Add Admin</a></li>
                       
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/admin/logout.php">
                        Logout
                    </a>
                </li>

            <?php elseif ($isUser): ?>

                <!-- User Links -->

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/booking.php">
                        Booking
                    </a>
                </li>

                <li class="nav-item">
                    <span class="nav-link text-white">
                        Welcome <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/user_logout.php">
                        Logout
                    </a>
                </li>

            <?php else: ?>

                <!-- Guest Links -->

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/booking.php">
                        Booking
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/user_login.php">
                        User Login
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/register.php">
                        Register
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= BASE_URL ?>/admin/login.php">
                        Admin Login
                    </a>
                </li>

            <?php endif; ?>

        </ul>

    </div>
</nav>