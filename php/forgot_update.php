<?php
include "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$phone = trim($data['phone'] ?? '');
$password = trim($data['password'] ?? '');

if ($phone == "" || $password == "") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request"
    ]);
    exit;
}

/* Secure password hash */
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE user_details SET Password = ? WHERE Phone_Number = ?");
$stmt->bind_param("ss", $hashedPassword, $phone);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Password updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to update password"
    ]);
}
