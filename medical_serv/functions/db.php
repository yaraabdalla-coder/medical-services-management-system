
<?php

$SERVER = "localhost";
$username = "root";
$password = "";
$dbname = "medical_system";

// Database Connection
$conn = mysqli_connect($SERVER, $username, $password, $dbname);

if (!$conn) {
    die("Error in connection: " . mysqli_connect_error());
}


// Insert Function
function db_insert($sql)
{
    global $conn;

    $result = mysqli_query($conn, $sql);

    if ($result) {
        return "Added Successfully";
    } else {
        return "False";
    }
}


// Get Row Function
function getrow($table, $field, $value)
{
    global $conn;

    $allowedTables = ['admins'];

    $allowedFields = [
        'admin_id',
        'admin_name',
        'admin_email',
        'admin_password'
    ];

    if (!in_array($table, $allowedTables) || !in_array($field, $allowedFields)) {
        return false;
    }

    $sql = "SELECT * FROM `$table` WHERE `$field` = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $value);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }

    return false;
}

?>
