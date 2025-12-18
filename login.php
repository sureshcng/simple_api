<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email    = $data['email'];
$password = $data['password'];

$sql = "SELECT id, name, email, password FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {

        echo json_encode([
            "status" => true,
            "message" => "Login success",
            "user" => [
                "id" => $row['id'],
                "name" => $row['name'],
                "email" => $row['email']
            ]
        ]);

    } else {
        echo json_encode(["status" => false, "message" => "Wrong password"]);
    }

} else {
    echo json_encode(["status" => false, "message" => "User not found"]);
}
?>
