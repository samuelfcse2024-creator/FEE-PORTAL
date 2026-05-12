<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}

include "db.php";

$title = $_POST['title'];
$day = $_POST['day_amount'];
$hostel = $_POST['hostel_amount'];

$query = "INSERT INTO fee_tickets (title, day_amount, hostel_amount)
          VALUES ('$title', '$day', '$hostel')";

if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Fee ticket created successfully!";
} else {
    $_SESSION['error'] = "Failed to create fee ticket.";
}

header("Location: admin_dashboard.php");
exit();
?>
