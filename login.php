<?php
session_start();
include "db.php";

$username = trim($_POST['username']);
$dob_input = trim($_POST['dob']);

// Convert DD/MM/YYYY → YYYY-MM-DD
$dateParts = explode("/", $dob_input);
if (count($dateParts) != 3) {
    die("Invalid Date Format");
}
$dob = $dateParts[2] . "-" . $dateParts[1] . "-" . $dateParts[0];


// ================= ADMIN LOGIN =================
if ($username === "admin") {

    $query = "SELECT * FROM admins WHERE username='admin' AND dob='$dob'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['role'] = "admin";
        $_SESSION['admin'] = "admin";
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Admin Credentials'); window.location.href='index.html';</script>";
        exit();
    }
}


// ================= STUDENT LOGIN =================
$query = "SELECT * FROM students WHERE roll_no='$username' AND dob='$dob'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $student = mysqli_fetch_assoc($result);

    $_SESSION['role'] = "student";
    $_SESSION['student_id'] = $student['id'];
    $_SESSION['roll_no'] = $student['roll_no'];
    $_SESSION['name'] = $student['name'];
    $_SESSION['student_type'] = $student['student_type'];

    header("Location: student_dashboard.php");
    exit();
} else {
    echo "<script>alert('Invalid Student Credentials'); window.location.href='index.html';</script>";
    exit();
}
?>
