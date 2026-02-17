<?php
session_start();
include "userdb.php";

header("Content-Type: application/json");

if(!isset($_SESSION['user'])){
    echo json_encode(["logout" => true]);
    exit;
}

$data = [];
$r = mysqli_query($conn,"SELECT * FROM about_page_content");
while($row = mysqli_fetch_assoc($r)){
    $data[$row['content_key']] = $row['content_value'];
}

echo json_encode($data);
exit;
?>