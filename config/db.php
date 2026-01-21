<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "thiruvoodal_thiruvizha";
$port = 3307;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    error_log("DB Connection failed: " . mysqli_connect_error());
    http_response_code(500);
    exit;
}
