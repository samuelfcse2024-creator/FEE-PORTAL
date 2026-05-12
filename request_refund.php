<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

include "db.php";

if (!isset($_POST['payment_id'])) {
    echo "Invalid refund request";
    exit();
}

$payment_id = $_POST['payment_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Request Refund</title>
<style>
body{
    font-family: Arial;
    background:#f4f7ff;
    padding:40px;
}
.card{
    background:white;
    max-width:500px;
    margin:auto;
    padding:30px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
}
textarea, button{
    width:100%;
    padding:10px;
    margin-top:12px;
}
button{
    background:#dc2626;
    color:white;
    border:none;
    border-radius:6px;
}
</style>
</head>
<body>

<div class="card">
<h2>Request Refund</h2>

<form action="submit_refund.php" method="POST">
    <input type="hidden" name="payment_id" value="<?php echo $payment_id; ?>">
    <textarea name="reason" placeholder="Enter refund reason" required></textarea>
    <button type="submit">Submit Refund Request</button>
</form>

</div>

</body>
</html>
