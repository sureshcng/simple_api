<?php
header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "user_api");

if (!$conn) {
    echo json_encode(["status" => false, "message" => "DB connection failed"]);
    exit;
}
?>