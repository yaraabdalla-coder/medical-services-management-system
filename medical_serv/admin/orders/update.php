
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

$name = trim($_POST['name'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$email = trim($_POST['email'] ?? '');
$service_id = filter_input(INPUT_POST, 'service_id', FILTER_VALIDATE_INT);
$city_id = filter_input(INPUT_POST, 'city_id', FILTER_VALIDATE_INT);
$notes = trim($_POST['notes'] ?? '');

if (
    !$id || $id <= 0 ||
    !$service_id || $service_id <= 0 ||
    !$city_id || $city_id <= 0 ||
    $name === '' ||
    $mobile === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    die("Invalid Data");
}

// Check service exists
$stmt = mysqli_prepare($conn, "SELECT id FROM services WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $service_id);
mysqli_stmt_execute($stmt);

if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) === 0) {
    die("Service Not Found");
}

// Check city exists
$stmt = mysqli_prepare($conn, "SELECT id FROM cities WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $city_id);
mysqli_stmt_execute($stmt);

if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) === 0) {
    die("City Not Found");
}

// Update order
$stmt = mysqli_prepare(
    $conn,
    "UPDATE orders
     SET order_name = ?,
         order_mobile = ?,
         order_email = ?,
         order_serv_id = ?,
         order_city_id = ?,
         order_notes = ?
     WHERE order_id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssiisi",
    $name,
    $mobile,
    $email,
    $service_id,
    $city_id,
    $notes,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: view.php");
    exit;
}

die("Update Failed");
