<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name     = $data['name'];
$email    = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// Check email
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(["status" => false, "message" => "Email already exists"]);
    exit;
}

// Insert
$sql = "INSERT INTO users (name, email, password)
        VALUES ('$name', '$email', '$password')";

if (mysqli_query($conn, $sql)) {

    $id = mysqli_insert_id($conn);

    echo json_encode([
        "status" => true,
        "message" => "User registered",
        "user" => [
            "id" => $id,
            "name" => $name,
            "email" => $email
        ]
    ]);
} else {
    echo json_encode(["status" => false, "message" => "Registration failed"]);
}
?>
