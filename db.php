<?php
$host = "localhost";
$user = "saravana";
$pass = "Lsaravana451";
$db   = "fee_portal";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>
