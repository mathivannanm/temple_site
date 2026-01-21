<?php
session_start();
include "config/db.php";

/* 1️⃣ Login check */
if (empty($_SESSION['user_phone'])) {
    echo "not_logged_in";
    exit;
}

/* 2️⃣ Get input */
$Name    = $_POST['name'] ?? '';
$Email   = $_POST['email'] ?? '';
$Phone   = $_SESSION['user_phone'];
$Message = $_POST['message'] ?? '';
$Review  = $_POST['review'] ?? 0;   // ⭐ ADD THIS

/* 3️⃣ Input validation */
if ($Name === '' || $Message === '') {
    echo "invalid_input";
    exit;
}

/* 4️⃣ Daily limit check */
$check = $conn->prepare(
    "SELECT COUNT(*) AS total 
     FROM feedback 
     WHERE Phone = ? 
     AND DATE(Created_At) = CURDATE()"
);
$check->bind_param("s", $Phone);
$check->execute();
$count = $check->get_result()->fetch_assoc();

if ($count['total'] >= 3) {
    echo "limit_reached";
    exit;
}

/* 5️⃣ Insert feedback WITH REVIEW ⭐ */
$insert = $conn->prepare(
    "INSERT INTO feedback (Name, Email, Phone, Message, Review)
     VALUES (?, ?, ?, ?, ?)"
);
$insert->bind_param("ssssi", $Name, $Email, $Phone, $Message, $Review);

if ($insert->execute()) {
    echo "success";
} else {
    echo "MYSQL ERROR: " . $conn->error;
}
