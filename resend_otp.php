<?php
session_start();
include "config/accounts_db.php";

if (!isset($_SESSION['manage_otp'])) {
    echo json_encode(["status"=>"error","msg"=>"Session expired"]);
    exit;
}

$year  = $_SESSION['manage_otp']['year'];
$phone = $_SESSION['manage_otp']['phone'];
$email = $_SESSION['manage_otp']['email'];

/* FETCH EMAILJS KEYS AGAIN */
$stmt = $accounts_conn->prepare(
    "SELECT emailjs_public_key, emailjs_service_id, emailjs_template_id
     FROM year_manage_access
     WHERE year=? AND phone=? AND email=? AND status=1 LIMIT 1"
);
$stmt->bind_param("iss", $year, $phone, $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode(["status"=>"error","msg"=>"Unauthorized"]);
    exit;
}

$otp = rand(100000,999999);
$_SESSION['manage_otp']['otp'] = $otp;
$_SESSION['manage_otp']['time'] = time();

echo json_encode([
    "status"=>"success",
    "otp"=>$otp,
    "emailjs"=>[
        "public"=>$user['emailjs_public_key'],
        "service"=>$user['emailjs_service_id'],
        "template"=>$user['emailjs_template_id']
    ]
]);
