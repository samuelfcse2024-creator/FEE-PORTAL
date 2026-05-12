<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f7ff;
    margin:0;
    padding:0;
}

.header{
    background:#0047ab;
    color:white;
    padding:20px;
    font-size:22px;
}

.tabs{
    display:flex;
    background:#ffffff;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.tab{
    padding:15px 25px;
    cursor:pointer;
    border-bottom:3px solid transparent;
}

.tab:hover{
    background:#f0f4ff;
}

.tab.active{
    border-bottom:3px solid #0047ab;
    font-weight:bold;
}

.container{
    padding: 40px;                 /* space from all 4 sides */
    display: flex;
    justify-content: center;       /* horizontal center */
    align-items: flex-start;       /* top spacing retained */
}

.card{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
    width:100%;
    max-width:650px;               /* perfect centered width */
    margin-top:40px;               /* space from top */
}


input, button{
    width:100%;
    padding:12px;
    margin-top:10px;
}

button{
    background:#0047ab;
    color:white;
    border:none;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}

th{
    background:#0047ab;
    color:white;
}

.section{
    display:none;
}
</style>

<script>
function openTab(tabId){
    let sections = document.getElementsByClassName("section");
    for(let i=0;i<sections.length;i++){
        sections[i].style.display="none";
    }

    let tabs = document.getElementsByClassName("tab");
    for(let i=0;i<tabs.length;i++){
        tabs[i].classList.remove("active");
    }

    document.getElementById(tabId).style.display="block";
    document.getElementById("tab-"+tabId).classList.add("active");
}
</script>
</head>

<body onload="openTab('create')">

<div class="header">
    Admin Dashboard
</div>

<div class="tabs">
    <div class="tab" id="tab-create" onclick="openTab('create')">Create Fee</div>
    <div class="tab" id="tab-students" onclick="openTab('students')">Students</div>
    <div class="tab" id="tab-fees" onclick="openTab('fees')">Fee Tickets</div>
    <div class="tab" id="tab-payments" onclick="openTab('payments')">Payments</div>
    <div class="tab" id="tab-summary" onclick="openTab('summary')">Total Collection Summary</div>
    <div class="tab" id="tab-dues" onclick="openTab('dues')">Pending Dues List</div>
    <div class="tab" id="tab-refunds" onclick="openTab('refunds')">Refund Requests</div>
    <div class="tab" onclick="window.location.href='logout.php'">Logout</div>
</div>

<div class="container">

<!-- CREATE FEE -->
<div class="section" id="create">
    <div class="card">
        <h2>Create Fee Ticket</h2>
                    <?php if (isset($_SESSION['success'])) { ?>
                <div style="background:#e6fffa;color:#065f46;padding:12px;border-radius:8px;margin-bottom:15px;">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php } ?>

            <?php if (isset($_SESSION['error'])) { ?>
                <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:15px;">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php } ?>

        <form action="create_fee.php" method="POST">
            <input type="text" name="title" placeholder="Fee Title (Eg: Tuition Fee)" required>
            <input type="number" name="day_amount" placeholder="Day Scholar Amount" required>
            <input type="number" name="hostel_amount" placeholder="Hosteller Amount" required>
            <button type="submit">Create Fee</button>
        </form>
    </div>
</div>

<!-- STUDENTS -->
<div class="section" id="students">
    <div class="card">
        <h2>Students List</h2>
        <table>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Type</th>
            </tr>
            <?php
            $students = mysqli_query($conn,"SELECT * FROM students");
            while($s = mysqli_fetch_assoc($students)){
                echo "<tr>
                        <td>{$s['roll_no']}</td>
                        <td>{$s['name']}</td>
                        <td>{$s['student_type']}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>

<!-- FEES -->
<div class="section" id="fees">
    <div class="card">
        <h2>Fee Tickets</h2>
        <table>
            <tr>
    <th>Title</th>
    <th>Day Fee</th>
    <th>Hostel Fee</th>
    <th>Actions</th>
</tr>

<?php
$fees = mysqli_query($conn,"SELECT * FROM fee_tickets");
while($f = mysqli_fetch_assoc($fees)){
    echo "<tr>
        <td>{$f['title']}</td>
        <td>₹ {$f['day_amount']}</td>
        <td>₹ {$f['hostel_amount']}</td>
        <td>
            <a href='edit_fee.php?id={$f['id']}' style='color:#2563eb;'>Edit</a> |
            <a href='delete_fee.php?id={$f['id']}' 
               onclick=\"return confirm('Are you sure you want to delete this fee ticket?')\" 
               style='color:#dc2626;'>Delete</a>
        </td>
    </tr>";
}
?>

        </table>
    </div>
</div>



<!-- PAYMENTS / COLLECTIONS -->
<div class="section" id="payments">
    <div class="card">
        <h2>Payment Records</h2>

        <table>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Fee Title</th>
                <th>Paid Amount</th>
                <th>Payment Type</th>
                <th>Status</th>
                <th>Transaction ID</th>
                <th>Date</th>
            </tr>

            <?php
            $payments = mysqli_query($conn, "
                SELECT 
                    p.paid_amount,
                    p.payment_type,
                    p.status,
                    p.razorpay_id,
                    p.paid_at,
                    s.roll_no,
                    s.name,
                    f.title
                FROM payments p
                JOIN students s ON p.student_id = s.id
                JOIN fee_tickets f ON p.ticket_id = f.id
                ORDER BY p.paid_at DESC
            ");

            while ($row = mysqli_fetch_assoc($payments)) {
                echo "<tr>
                    <td>{$row['roll_no']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['title']}</td>
                    <td>₹ {$row['paid_amount']}</td>
                    <td>{$row['payment_type']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['razorpay_id']}</td>
                    <td>{$row['paid_at']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>


<!-- TOTAL COLLECTION SUMMARY -->
<div class="section" id="summary">
    <div class="card">
        <h2>Total Collection Summary</h2>

        <?php
        $total = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT SUM(paid_amount) AS total_collected FROM payments"
        ))['total_collected'];
        ?>

        <h3 style="margin-top:20px;color:#0047ab;">
            Total Amount Collected: ₹ <?php echo $total ? $total : 0; ?>
        </h3>

        <table style="margin-top:25px;">
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Total Paid</th>
            </tr>

            <?php
            $summary = mysqli_query($conn, "
                SELECT s.roll_no, s.name, SUM(p.paid_amount) AS total_paid
                FROM payments p
                JOIN students s ON p.student_id = s.id
                GROUP BY p.student_id
            ");

            while ($row = mysqli_fetch_assoc($summary)) {
                echo "<tr>
                    <td>{$row['roll_no']}</td>
                    <td>{$row['name']}</td>
                    <td>₹ {$row['total_paid']}</td>
                </tr>";
            }
            ?>
        </table>
        <!-- <form action="reset_collection.php" method="POST" 
      onsubmit="return confirm('Are you sure you want to reset total collection?');">
    <button type="submit" 
        style="margin-top:20px;padding:10px 20px;
               background:#dc2626;color:white;
               border:none;border-radius:6px;cursor:pointer;">
        Reset Total Collection
    </button>
</form> -->

    </div>
</div>



<!-- PENDING DUES LIST -->
<div class="section" id="dues">
    <div class="card">
        <h2>Pending Dues List</h2>

        <table>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Fee Title</th>
                <th>Due Amount</th>
            </tr>

            <?php
            $fees = mysqli_query($conn, "SELECT * FROM fee_tickets");
            $students = mysqli_query($conn, "SELECT * FROM students");

            while ($s = mysqli_fetch_assoc($students)) {
                while ($f = mysqli_fetch_assoc($fees)) {

                    $amount = ($s['student_type'] == 'DAY')
                        ? $f['day_amount']
                        : $f['hostel_amount'];

                    if ($amount <= 0) continue;

                    $paid = mysqli_fetch_assoc(mysqli_query($conn, "
                        SELECT SUM(paid_amount) AS paid
                        FROM payments
                        WHERE student_id = {$s['id']}
                        AND ticket_id = {$f['id']}
                    "))['paid'];

                    $paid = $paid ? $paid : 0;
                    $due = $amount - $paid;

                    if ($due > 0) {
                        echo "<tr>
                            <td>{$s['roll_no']}</td>
                            <td>{$s['name']}</td>
                            <td>{$f['title']}</td>
                            <td>₹ {$due}</td>
                        </tr>";
                    }
                }
                mysqli_data_seek($fees, 0); // reset fee pointer
            }
            ?>
        </table>
    </div>
</div>




<!-- REFUND REQUESTS -->
<div class="section" id="refunds">
    <div class="card">
        <h2>Refund Requests</h2>

        <table>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Amount</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            $refunds = mysqli_query($conn,"
                SELECT r.*, s.roll_no, s.name, p.paid_amount
                FROM refund_requests r
                JOIN students s ON r.student_id = s.id
                JOIN payments p ON r.payment_id = p.id
                ORDER BY r.requested_at DESC
            ");

            while($r = mysqli_fetch_assoc($refunds)){
                echo "<tr>
                    <td>{$r['roll_no']}</td>
                    <td>{$r['name']}</td>
                    <td>₹ {$r['paid_amount']}</td>
                    <td>{$r['reason']}</td>
                    <td>{$r['status']}</td>
                    <td>";

                if ($r['status'] == 'REQUESTED') {
                    echo "
                    <a href='process_refund.php?id={$r['id']}&action=approve'>Approve</a> |
                    <a href='process_refund.php?id={$r['id']}&action=reject'>Reject</a>
                    ";
                } else {
                    echo "-";
                }

                echo "</td></tr>";
            }
            ?>
        </table>
    </div>
</div>





</div>

</body>
</html>
