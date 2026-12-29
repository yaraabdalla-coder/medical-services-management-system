
<?php

require_once __DIR__ . '/../../functions/db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? '');

if (!$id || $id <= 0 || $name === '') {
    die("Invalid Data");
}

$stmt = mysqli_prepare($conn, "UPDATE cities SET name = ? WHERE id = ?");

mysqli_stmt_bind_param($stmt, "si", $name, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: view.php");
    exit;
}

die("Update Failed");
