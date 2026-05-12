<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

include "db.php";
require "fpdf/fpdf.php";

$payment_id = $_GET['payment_id'];

$query = "
SELECT p.*, s.name, s.roll_no, f.title 
FROM payments p
JOIN students s ON p.student_id = s.id
JOIN fee_tickets f ON p.ticket_id = f.id
WHERE p.id = $payment_id
";

$data = mysqli_fetch_assoc(mysqli_query($conn, $query));

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont("Arial","B",16);
$pdf->Cell(0,10,"College Fee Payment Receipt",0,1,"C");

$pdf->Ln(5);
$pdf->SetFont("Arial","",12);

$pdf->Cell(0,8,"Student Name: ".$data['name'],0,1);
$pdf->Cell(0,8,"Roll No: ".$data['roll_no'],0,1);
$pdf->Cell(0,8,"Fee Title: ".$data['title'],0,1);
$pdf->Cell(0,8,"Payment Type: ".$data['payment_type'],0,1);
$pdf->Cell(0,8,"Amount Paid: Rs. ".$data['paid_amount'],0,1);
$pdf->Cell(0,8,"Transaction ID: ".$data['razorpay_id'],0,1);
$pdf->Cell(0,8,"Payment Date: ".$data['paid_at'],0,1);

$pdf->Ln(10);
$pdf->Cell(0,10,"Thank you for your payment.",0,1,"C");

$pdf->Output("D", "Fee_Receipt_".$data['roll_no'].".pdf");
?>
