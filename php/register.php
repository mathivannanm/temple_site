<?php
session_start();
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($username) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit;
    }

    if (!preg_match('/^\d{10}$/', $phone)) {
        echo "<script>alert('Phone number must be exactly 10 digits.'); window.history.back();</script>";
        exit;
    }

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); window.history.back();</script>";
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT Id FROM user_details WHERE User_Name = ? OR Email = ? OR Phone_Number = ?");
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $phone);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script>alert('Username, email, or phone number already exists.'); window.history.back();</script>";
        exit;
    }
    mysqli_stmt_close($stmt);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "INSERT INTO user_details (User_Name, Email, Phone_Number, Password, Visit_Count, Last_Visited, Created_At) VALUES (?, ?, ?, ?, 0, NOW(), NOW())");
    mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $phone, $hashedPassword);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registration successful! You can now login.'); window.location.href='../index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: Could not register user.'); window.history.back();</script>";
    }

    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>
