<?php
session_start();
include "includes/db.php";
include "includes/validation.php";

function checkServiceFormat($service){
    return validService($service);
}

function serviceInDatabase($conn,$service){
    $r=$conn->query(
        "SELECT service_no FROM consumers WHERE service_no='$service'"
    );
    return ($r && $r->num_rows>0);
}

function loginConsumer($service){
    $_SESSION['consumer_service']=$service;
    header("Location: consumer_view_bill.php");
    exit;
}

$error="";

if($_SERVER["REQUEST_METHOD"]==="POST"){

$service=trim($_POST['service']);

if(!checkServiceFormat($service)){
    $error="Service number must be 10 digits";
}
elseif(!serviceInDatabase($GLOBALS['conn'],$service)){
    $error="Service number not found";
}
else{
    loginConsumer($service);
}
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Consumer Login</title>
</head>
<body>

<div class="navbar">
<div class="title">Electricity Board</div>
</div>

<div class="page">

<div class="container">
<h2>Consumer Login</h2>

<?php if($error) echo "<div class='card'>$error</div>"; ?>

<form method="post">

<label>Service Number</label>
<input type="text" name="service" required>

<button type="submit">View Bills</button>

</form>

</div>

</div>
</body>
</html>
