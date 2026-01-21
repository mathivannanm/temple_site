<?php
include "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$phone = trim($data['phone'] ?? '');
$email = trim($data['email'] ?? '');

if ($phone == "" || $email == "") {
    echo json_encode([
        "success" => false,
        "message" => "Phone and Email required"
    ]);
    exit;
}

/* Check phone + email together */
$stmt = $conn->prepare("SELECT Id FROM user_details WHERE Phone_Number = ? AND Email = ?");
$stmt->bind_param("ss", $phone, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "success" => true
    ]);
    exit;
}

/* Check phone only */
$phoneCheck = $conn->prepare("SELECT Id FROM user_details WHERE Phone_Number = ?");
$phoneCheck->bind_param("s", $phone);
$phoneCheck->execute();
$phoneResult = $phoneCheck->get_result();

if ($phoneResult->num_rows == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Phone number not found"
    ]);
    exit;
}

/* Check email only */
$emailCheck = $conn->prepare("SELECT Id FROM user_details WHERE Email = ?");
$emailCheck->bind_param("s", $email);
$emailCheck->execute();
$emailResult = $emailCheck->get_result();

if ($emailResult->num_rows == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Email not found"
    ]);
    exit;
}

/* Phone & email exist but not matching same user */
echo json_encode([
    "success" => false,
    "message" => "Phone and Email do not match"
]);
