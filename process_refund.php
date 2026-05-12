<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}

include "db.php";

$id = $_GET['id'];
$action = $_GET['action'];

$status = ($action === 'approve') ? 'APPROVED' : 'REJECTED';

mysqli_query($conn, "
    UPDATE refund_requests 
    SET status='$status' 
    WHERE id=$id
");

header("Location: admin_dashboard.php");
exit();
?>
