<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}
include "db.php";

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $day = $_POST['day_amount'];
    $hostel = $_POST['hostel_amount'];

    mysqli_query($conn, "UPDATE fee_tickets 
        SET title='$title', day_amount='$day', hostel_amount='$hostel'
        WHERE id=$id");

    $_SESSION['success'] = "Fee ticket updated successfully!";
    header("Location: admin_dashboard.php");
    exit();
}

$fee = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM fee_tickets WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Fee</title>
<style>
body{font-family:Arial;background:#f4f7ff;padding:40px;}
.card{background:white;padding:30px;max-width:500px;margin:auto;border-radius:12px;}
input,button{width:100%;padding:12px;margin-top:10px;}
button{background:#0047ab;color:white;border:none;}
</style>
</head>
<body>

<div class="card">
<h2>Edit Fee Ticket</h2>
<form method="POST">
    <input type="text" name="title" value="<?php echo $fee['title']; ?>" required>
    <input type="number" name="day_amount" value="<?php echo $fee['day_amount']; ?>" required>
    <input type="number" name="hostel_amount" value="<?php echo $fee['hostel_amount']; ?>" required>
    <button type="submit">Update Fee</button>
</form>
</div>

</body>
</html>
