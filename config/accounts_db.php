<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "thiruvoodal_thiruvizha";
$port = 3307;

$accounts_conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$accounts_conn) {
    die("Accounts DB Connection failed: " . mysqli_connect_error());
}
?>
