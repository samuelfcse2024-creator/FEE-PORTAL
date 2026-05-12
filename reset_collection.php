<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}

include "db.php";

// Reset all payment records
mysqli_query($conn, "TRUNCATE TABLE payments");

// Optional success message
$_SESSION['success'] = "Total collection has been reset to zero.";

header("Location: admin_dashboard.php");
exit();
?>
