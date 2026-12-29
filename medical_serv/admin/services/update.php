
<?php

require_once __DIR__ . '/../../functions/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = $_POST['price'] ?? '';

if (!$id || $id <= 0 || $name === '' || $description === '' ||
    !is_numeric($price) || $price < 0) {
    die("Invalid Data");
}

$price = (float) $price;

$stmt = mysqli_prepare(
    $conn,
    "UPDATE services SET name = ?, description = ?, price = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "ssdi", $name, $description, $price, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: view.php");
    exit;
}

die("Update Failed");
