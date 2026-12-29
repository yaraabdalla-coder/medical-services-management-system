
<?php

require_once __DIR__ . '/../../functions/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid Service ID");
}

// Check if service is used in orders
$stmt = mysqli_prepare($conn, "SELECT order_id FROM orders WHERE order_serv_id = ? LIMIT 1");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    die("Cannot Delete: This Service Is Used In Orders");
}

// Delete service
$stmt = mysqli_prepare($conn, "DELETE FROM services WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: view.php");
    exit;
}

die("Delete Failed");
