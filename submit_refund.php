<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

include "db.php";

$student_id = $_SESSION['student_id'];
$payment_id = $_POST['payment_id'];
$reason = $_POST['reason'];

mysqli_query($conn, "INSERT INTO refund_requests 
(payment_id, student_id, reason)
VALUES ('$payment_id', '$student_id', '$reason')");

header("Location: student_dashboard.php");
exit();
?>
