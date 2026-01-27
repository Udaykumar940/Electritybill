<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') die("Access Denied");

include "includes/db.php";

if(!isset($_GET['service'])) die("Invalid Request");

$service=$_GET['service'];

function getConsumer($conn,$service){
    return $conn->query(
        "SELECT * FROM consumers WHERE service_no='$service'"
    );
}

function getBills($conn,$service){
    return $conn->query(
        "SELECT * FROM bills
         WHERE service_no='$service'
         ORDER BY id DESC"
    );
}

function updateStatus($conn,$id,$status){
    return $conn->query(
        "UPDATE bills SET status='$status' WHERE id=$id"
    );
}

if(isset($_POST['update_status'])){
    updateStatus($conn,$_POST['bill_id'],$_POST['status']);
}

$cdata=getConsumer($conn,$service);

if(!$cdata->num_rows) die("Invalid Service");

$consumer=$cdata->fetch_assoc();
$bills=getBills($conn,$service);
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Admin - Bills</title>
</head>
<body>

<div class="navbar">
<div class="title">Admin</div>
<div class="nav-links">
<a href="admin_view_consumers.php">Back</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="page">

<div class="container">
<h2>Consumer Details</h2>

<b>Name:</b> <?= $consumer['name'] ?><br>
<b>Service:</b> <?= $consumer['service_no'] ?><br>
<b>Phone:</b> <?= $consumer['phone'] ?><br>
<b>Type:</b> <?= ucfirst($consumer['type']) ?><br>
</div>

<div class="container">
<h2>Bills</h2>

<?php
if(!$bills->num_rows){
    echo "<div class='card'>No Bills</div>";
}
else{
while($b=$bills->fetch_assoc()){

$statusClass=($b['status']=="paid")?"status-paid":"status-unpaid";
$paidSel=($b['status']=="paid")?"selected":"";
$unpaidSel=($b['status']=="unpaid")?"selected":"";

echo "
<div class='bill'>

<div class='bill-title'>Bill Date: {$b['bill_date']}</div>

<div class='bill-row'><span>Units</span><span>{$b['units']}</span></div>
<div class='bill-row'><span>Amount</span><span>₹{$b['amount']}</span></div>
<div class='bill-row'><span>Due Date</span><span>{$b['due_date']}</span></div>

<div class='bill-row'>
<span>Status</span>
<span class='$statusClass'>".strtoupper($b['status'])."</span>
</div>

<form method='post'>
<input type='hidden' name='bill_id' value='{$b['id']}'>
<select name='status'>
<option value='paid' $paidSel>Paid</option>
<option value='unpaid' $unpaidSel>Unpaid</option>
</select>
<button name='update_status'>Update</button>
</form>

</div>
";
}
}
?>

</div>

</div>
</body>
</html>
