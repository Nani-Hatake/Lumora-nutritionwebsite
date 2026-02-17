<?php
session_start();
include "userdb.php";

header("Content-Type: application/json");

if(!isset($_SESSION['user'])){
    echo json_encode(["logout" => true]);
    exit;
}

$data = [];
$q = mysqli_query($conn,"SELECT * FROM service_page_content");
while($row = mysqli_fetch_assoc($q)){
    $data[$row['content_key']] = $row['content_value'];
}

echo json_encode($data);
exit;