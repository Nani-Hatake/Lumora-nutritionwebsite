<?php
$db_error="";
$conn = @mysqli_connect("localhost", "bharath_db", "2389", "react_training");
if (!$conn) {
    $db_error = "Database connection failed. Please configure userdb.php.";
}


  if (!$conn) {
        echo json_encode([
            "success" => false,
            "error" => "Database connection failed"
        ]);
        exit;
    }










