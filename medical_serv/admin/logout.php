<?php

require_once __DIR__ . '/../../config.php';


if (isset($_SESSION['admin_name'])) {
    $_SESSION=[];
    session_destroy();
    header("Location: " . BASE_URL . '/admin/login.php');
    exit;
}
else
    {
         header("Location: " . BASE_URL );
    }

?>