<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

include "db.php";

$student_id = $_SESSION['student_id'];
$name = $_SESSION['name'];
$type = $_SESSION['student_type'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f7ff;
    margin:0;
}
.header{
    background:#0047ab;
    color:white;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.container{
    padding:40px;
    display:flex;
    justify-content:center;
}
.card{
    background:white;
    width:100%;
    max-width:900px;
    padding:30px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th, td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}
th{
    background:#0047ab;
    color:white;
}
button{
    padding:8px 14px;
    border:none;
    cursor:pointer;
    border-radius:6px;
}
.full{ background:#16a34a; color:white; }
.emi{ background:#f59e0b; color:white; }
.refund{ background:#dc2626; color:white; }
</style>
</head>

<body>

<div class="header">
    <div>Welcome, <b><?php echo $name; ?></b></div>
    <a href="logout.php" style="color:white;text-decoration:none;">Logout</a>
</div>

<div class="container">
<div class="card">
<h2>Your Fee Details</h2>

<table>
<tr>
    <th>Fee Title</th>
    <th>Amount</th>
    <th>Action</th>
    <th>Option</th>
</tr>

<?php
// show only applicable fees
if ($type == 'DAY') {
    $fees = mysqli_query($conn,"SELECT * FROM fee_tickets WHERE day_amount > 0");
} else {
    $fees = mysqli_query($conn,"SELECT * FROM fee_tickets WHERE hostel_amount > 0");
}

while ($f = mysqli_fetch_assoc($fees)) {

    $amount = ($type == 'DAY') ? $f['day_amount'] : $f['hostel_amount'];

    // ðŸ”¹ FULL payment check
    $paidQuery = mysqli_query($conn,"
        SELECT * FROM payments
        WHERE student_id = $student_id
        AND ticket_id = {$f['id']}
        AND payment_type = 'FULL'
        AND status = 'PAID'
        LIMIT 1
    ");
    $paidRow = mysqli_fetch_assoc($paidQuery);
    
    
    // ðŸ”¹ CHECK REFUND STATUS (if any)
$refundQuery = mysqli_query($conn, "
    SELECT status FROM refund_requests
    WHERE payment_id = {$paidRow['id']}
    LIMIT 1
");

$refundRow = mysqli_fetch_assoc($refundQuery);


    // ðŸ”¹ EMI count
    $emiCountQuery = mysqli_query($conn,"
        SELECT COUNT(*) AS cnt FROM payments
        WHERE student_id = $student_id
        AND ticket_id = {$f['id']}
        AND payment_type = 'EMI'
    ");
    $emiCount = mysqli_fetch_assoc($emiCountQuery)['cnt'];

    // ðŸ”¹ FULLY PAID
  if ($paidRow) {

    // If refund already requested
    if ($refundRow) {

        $statusText = "";
        $statusColor = "";

        if ($refundRow['status'] == 'REQUESTED') {
            $statusText = "Refund Requested (Pending)";
            $statusColor = "orange";
        } elseif ($refundRow['status'] == 'APPROVED') {
            $statusText = "Refund Approved";
            $statusColor = "green";
        } else {
            $statusText = "Refund Rejected";
            $statusColor = "red";
        }

        echo "
        <tr>
            <td>{$f['title']}</td>
            <td>â‚¹ {$amount}</td>
            <td colspan='2' style='color:$statusColor;font-weight:bold;'>
                $statusText
            </td>
        </tr>";
        continue;
    }

    // No refund yet â†’ show button
    echo "
    <tr>
        <td>{$f['title']}</td>
        <td>â‚¹ {$amount}</td>
        <td style='color:green;font-weight:bold;'>PAID</td>
        <td>
            <form action='request_refund.php' method='POST'>
                <input type='hidden' name='payment_id' value='{$paidRow['id']}'>
                <button type='submit' class='refund'>Request Refund</button>
            </form>
        </td>
    </tr>";
    continue;
}


    // ðŸ”¹ EMI completed
    if ($emiCount >= 3) {
        echo "
        <tr>
            <td>{$f['title']}</td>
            <td>â‚¹ {$amount}</td>
            <td style='color:green;font-weight:bold;'>PAID (EMI)</td>
            <td>-</td>
        </tr>";
        continue;
    }

    // ðŸ”¹ EMI calculation
    $emi_total = round($amount * 1.03, 2);
    $emi_month = round($emi_total / 3, 2);

    // ðŸ”¹ Payment buttons
    echo "
    <tr>
        <td>{$f['title']}</td>
        <td>â‚¹ {$amount}</td>
        <td>
            <button class='full'
            onclick=\"payNow({$f['id']}, {$amount}, 'FULL')\">
            Pay â‚¹{$amount}
            </button>
        </td>
        <td>
            <button class='emi'
            onclick=\"payNow({$f['id']}, {$emi_month}, 'EMI')\">
            EMI â‚¹{$emi_month}
            </button>
        </td>
    </tr>";
}
?>

</table>
</div>
</div>

<script>
function payNow(ticketId, amount, type){
    var options = {
        "key": "rzp_test_S2w0ljCYeKRK6Y",
        "amount": amount * 100,
        "currency": "INR",
        "name": "College Fee Portal",
        "description": type + " Payment",
        "handler": function (response){
            window.location.href =
            "payment_success.php?payment_id=" + response.razorpay_payment_id +
            "&ticket_id=" + ticketId +
            "&amount=" + amount +
            "&type=" + type;
        },
        "theme": { "color": "#0047ab" }
    };
    var rzp = new Razorpay(options);
    rzp.open();
}
</script>

</body>
</html>
