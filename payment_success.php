<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

include "db.php";

$student_id = $_SESSION['student_id'];
$ticket_id  = $_GET['ticket_id'];
$amount     = $_GET['amount'];
$type       = $_GET['type'];
$razorpay_id= $_GET['payment_id'];

mysqli_query($conn, "INSERT INTO payments 
(student_id, ticket_id, total_amount, paid_amount, payment_type, status, razorpay_id)
VALUES 
('$student_id','$ticket_id','$amount','$amount','$type','PAID','$razorpay_id')");

$payment_id = mysqli_insert_id($conn);

header("Location: generate_receipt.php?payment_id=$payment_id");
exit();
?>
