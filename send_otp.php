<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
header("Content-Type: application/json");

require_once __DIR__ . "/config/db.php";

/* 🔴 FIX: use correct connection variable */
$conn = $accounts_conn ?? $conn ?? null;

if (!$conn) {
    echo json_encode(["status"=>"error","msg"=>"DB connection missing"]);
    exit;
}

$year  = intval($_POST['year'] ?? 0);
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');

if (!$year || !$phone || !$email) {
    echo json_encode(["status"=>"error","msg"=>"Invalid input"]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT emailjs_service_id, emailjs_template_id
     FROM year_manage_access
     WHERE year=? AND phone=? AND email=?
     LIMIT 1"
);

if (!$stmt) {
    echo json_encode(["status"=>"error","msg"=>$conn->error]);
    exit;
}

$stmt->bind_param("iss", $year, $phone, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status"=>"error","msg"=>"Not authorized"]);
    exit;
}

$user = $result->fetch_assoc();

$otp = random_int(100000, 999999);

$_SESSION['manage_otp'] = [
    "otp"   => $otp,
    "time"  => time(),
    "year"  => $year,
    "phone" => $phone,
    "email" => $email
];


echo json_encode([
    "status"   => "success",
    "service"  => $user['emailjs_service_id'],
    "template" => $user['emailjs_template_id'],
    "otp"      => $otp
]);
exit;
