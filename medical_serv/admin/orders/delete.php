
<?php

require_once __DIR__ . '/../../functions/db.php';


if (!isset($_SESSION['admin_id'])) {
    header("Location: " . BASE_URL . "/admin/login.php");
    exit;}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid Order ID");
}

$stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE order_id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: view.php");
    exit;
}

die("Delete Failed");
