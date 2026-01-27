<?php
include __DIR__ . '/includes/header.php';

// Ensure consumer session is present for this page
if (!isset($_SESSION['consumer_service'])) {
    header('Location: consumer_login.php');
    exit;
}

$service = $_SESSION['consumer_service'];

$consumer = getConsumerByService($conn, $service);
if (!$consumer) {
    die("Invalid Service");
}

$bills = getBillsByService($conn, $service);
if ($bills === false) {
    die($conn->error);
}
?>

<div class="container">
<h2>Consumer Details</h2>

<b>Name:</b> <?= htmlspecialchars($consumer['name']) ?><br>
<b>Service:</b> <?= htmlspecialchars($consumer['service_no']) ?><br>
<b>Type:</b> <?= ucfirst(htmlspecialchars($consumer['type'])) ?><br>
<b>Phone:</b> <?= htmlspecialchars($consumer['phone']) ?><br>
<b>Address:</b> <?= htmlspecialchars($consumer['address']) ?><br>
<b>Pincode:</b> <?= htmlspecialchars($consumer['pincode']) ?><br>

</div>

<div class="container">
<h2>Your Bills</h2>

<?php
if (!$bills->num_rows) {
    echo "<div class='card'>No bills generated yet</div>";
} else {
    while ($b = $bills->fetch_assoc()) {
?>

<div class="bill">

<div class="bill-title">Bill Date: <?= htmlspecialchars($b['bill_date']) ?></div>

<div class="bill-row"><span>Units</span><span><?= htmlspecialchars($b['units']) ?></span></div>
<div class="bill-row"><span>Amount</span><span>₹<?= htmlspecialchars($b['amount']) ?></span></div>
<div class="bill-row"><span>Status</span>
<span class="<?= $b['status'] == "paid" ? "status-paid" : "status-unpaid" ?>">
<?= strtoupper(htmlspecialchars($b['status'])) ?>
</span>
</div>

<div class="bill-row"><span>Due Date</span><span><?= htmlspecialchars($b['due_date']) ?></span></div>

</div>

<?php } } ?>

</div>

<?php
include __DIR__ . '/includes/footer.php';
?>
