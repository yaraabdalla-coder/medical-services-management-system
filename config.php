
<?php

session_start();

define("BASE_URL", "http://localhost:8005/medical_serv");

define("BL", __DIR__ . '/medical_serv');

//define("BLA",__DIR__.'/');


// connect to database
require_once(BL.'/functions/db.php');
?>
