<?php
session_start();

include __DIR__ . "/config/db.php";
include __DIR__ . "/config/temple_users.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Invalid request'); history.back();</script>";
    exit;
}

$phone    = trim($_POST['phone'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($phone === '' || $password === '') {
    echo "<script>alert('All fields are required'); history.back();</script>";
    exit;
}

/* ===============================
   1️⃣ TEMPLE USER CHECK (ARRAY)
================================ */
if (!in_array($phone, $TEMPLE_USERS, true)) {
    echo "<script>alert('Not an authorized Temple User'); history.back();</script>";
    exit;
}

/* ===============================
   2️⃣ YEARLY PASSWORD
================================ */
$expectedPassword =
    substr($phone, 0, 4) . "Thiruvoodal@" . date("Y");

if ($password !== $expectedPassword) {
    echo "<script>alert('Incorrect Temple User password'); history.back();</script>";
    exit;
}

/* ===============================
   3️⃣ DEVICE TYPE + STABLE ID
================================ */
$deviceType = preg_match('/Mobile|Android|iPhone/i', $_SERVER['HTTP_USER_AGENT'])
    ? 'mobile'
    : 'desktop';

$deviceId = hash('sha256', $_SERVER['HTTP_USER_AGENT']);

/* ===============================
   4️⃣ FETCH / CREATE USER
================================ */
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM user_details WHERE Phone_Number = ?"
);
mysqli_stmt_bind_param($stmt, "s", $phone);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {

    // First-time temple user
    $ins = mysqli_prepare(
        $conn,
        "INSERT INTO user_details (Phone_Number, role)
         VALUES (?, 'temple')"
    );
    mysqli_stmt_bind_param($ins, "s", $phone);
    mysqli_stmt_execute($ins);

    $userId   = mysqli_insert_id($conn);
    $userName = $phone; // fallback if no username

} else {

    $user     = mysqli_fetch_assoc($result);
    $userId   = $user['Id'];
    $userName = $user['User_Name'] ?: $phone;
}

/* ===============================
   5️⃣ DEVICE LOCK (TEMPLE ONLY)
================================ */
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM user_details WHERE Id = $userId")
);

if ($deviceType === 'mobile') {

    if (empty($user['mobile_device_id'])) {

        mysqli_query($conn,
            "UPDATE user_details
             SET mobile_device_id = '$deviceId'
             WHERE Id = $userId");

    } elseif ($user['mobile_device_id'] !== $deviceId) {

        echo "<script>alert('Temple user already active on another MOBILE'); history.back();</script>";
        exit;
    }

} else { // DESKTOP

    if (empty($user['desktop_device_id'])) {

        mysqli_query($conn,
            "UPDATE user_details
             SET desktop_device_id = '$deviceId'
             WHERE Id = $userId");

    } elseif ($user['desktop_device_id'] !== $deviceId) {

        echo "<script>alert('Temple user already active on another DESKTOP'); history.back();</script>";
        exit;
    }
}

/* ===============================
   6️⃣ LOGIN SUCCESS (SESSION)
================================ */
$_SESSION['temple_user']      = $phone;
$_SESSION['temple_username'] = $userName;
$_SESSION['role']             = 'temple';

header("Location: temple_dashboard.php");
exit;
