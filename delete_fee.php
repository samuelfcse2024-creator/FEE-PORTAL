<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}

include "db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM fee_tickets WHERE id=$id");

$_SESSION['success'] = "Fee ticket deleted successfully!";
header("Location: admin_dashboard.php");
exit();
?>
