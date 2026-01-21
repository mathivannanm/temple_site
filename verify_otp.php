<?php
session_start();
header("Content-Type: application/json");

/* 🚫 NEVER show errors in JSON APIs */
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

/* =========================
   1️⃣ CHECK OTP SESSION
========================= */
if (!isset($_SESSION['manage_otp'])) {
    echo json_encode([
        "status" => "error",
        "msg" => "OTP session expired. Please resend OTP."
    ]);
    exit;
}

/* =========================
   2️⃣ READ USER INPUT
========================= */
$enteredOtp = trim($_POST['otp'] ?? '');

if ($enteredOtp === '') {
    echo json_encode([
        "status" => "error",
        "msg" => "OTP is required"
    ]);
    exit;
}

$data = $_SESSION['manage_otp'];

/* =========================
   3️⃣ EXPIRY CHECK (5 MIN)
========================= */
if ((time() - $data['time']) > 300) {
    unset($_SESSION['manage_otp']);
    echo json_encode([
        "status" => "error",
        "msg" => "OTP expired. Please resend."
    ]);
    exit;
}

/* =========================
   4️⃣ OTP VALIDATION
========================= */
if ($enteredOtp !== (string)$data['otp']) {
    echo json_encode([
        "status" => "error",
        "msg" => "Invalid OTP"
    ]);
    exit;
}

/* =========================
   5️⃣ SUCCESS → CREATE MANAGE SESSION
========================= */
$_SESSION['manage_user_phone'] = $data['phone'];
$_SESSION['manage_user_year']  = $data['year'];
$_SESSION['manage_user_email'] = $data['email'];
$_SESSION['manage_verified']   = true;

/* =========================
   6️⃣ CLEANUP OTP SESSION
========================= */
unset($_SESSION['manage_otp']);

/* =========================
   7️⃣ RESPONSE
========================= */
echo json_encode([
    "status" => "success",
    "year"   => $data['year']
]);
exit;

