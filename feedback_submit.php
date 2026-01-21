<?php
session_start();
include "config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $review  = (int) ($_POST['review'] ?? 0);

    $sql = "INSERT INTO feedback (name, email, phone, message, review)
            VALUES ('$name', '$email', '$phone', '$message', '$review')";

    mysqli_query($conn, $sql);
}

header("Location: dashboard.php?feedback=success");
exit;
