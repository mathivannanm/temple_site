<?php
session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Invalid request'); history.back();</script>";
    exit;
}

/* ===============================
   1️⃣ GET INPUT
================================ */
$user_or_phone = trim($_POST['user_or_phone'] ?? '');
$password      = trim($_POST['password'] ?? '');

if ($user_or_phone === '' || $password === '') {
    echo "<script>alert('All fields are required'); history.back();</script>";
    exit;
}

/* ===============================
   2️⃣ FETCH USER (USERNAME OR PHONE)
================================ */
$sql = "SELECT * FROM user_details 
        WHERE User_Name = ? OR Phone_Number = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $user_or_phone, $user_or_phone);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) !== 1) {
    echo "<script>alert('User not found'); history.back();</script>";
    exit;
}

$user = mysqli_fetch_assoc($result);

/* ===============================
   3️⃣ VERIFY PASSWORD
================================ */
if (!password_verify($password, $user['Password'])) {
    echo "<script>alert('Incorrect password'); history.back();</script>";
    exit;
}

/* ===============================
   4️⃣ UPDATE VISIT INFO
================================ */
$update = mysqli_prepare(
    $conn,
    "UPDATE user_details
     SET Visit_Count = Visit_Count + 1,
         Last_Visited = NOW()
     WHERE Id = ?"
);
mysqli_stmt_bind_param($update, "i", $user['Id']);
mysqli_stmt_execute($update);

/* ===============================
   5️⃣ SET SESSION
================================ */
$_SESSION['user_id']    = $user['Id'];
$_SESSION['user_name']  = $user['User_Name'];
$_SESSION['user_phone'] = $user['Phone_Number'];
$_SESSION['user_email'] = $user['Email'];
$_SESSION['role']       = $user['role'];

/* ===============================
   6️⃣ REDIRECT
================================ */
header("Location: ../dashboard.php");
exit;
