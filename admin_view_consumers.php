<?php
include __DIR__ . '/includes/header.php';

requireRole('admin');

function fetchConsumersSorted($conn){
    $sql = "
    SELECT c.*,
    COUNT(CASE WHEN b.status='unpaid' THEN 1 END) AS pending
    FROM consumers c
    LEFT JOIN bills b ON c.service_no=b.service_no
    GROUP BY c.id
    ORDER BY pending DESC, c.id ASC
    ";
    return $conn->query($sql);
}

$consumers = fetchConsumersSorted($conn);
if (!$consumers) {
    die($conn->error);
}
?>

<div class="container">
<h2>Consumers (Sorted by Pending Bills)</h2>

<table width="100%" cellpadding="10">

<tr>
<th>#</th>
<th>Service</th>
<th>Name</th>
<th>Phone</th>
<th>Pending</th>
<th>Action</th>
</tr>

<?php
$i = 1;
while ($c = $consumers->fetch_assoc()) {
?>

<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($c['service_no']) ?></td>
<td><?= htmlspecialchars($c['name']) ?></td>
<td><?= htmlspecialchars($c['phone']) ?></td>
<td><?= htmlspecialchars($c['pending']) ?></td>
<td>
<form action="admin_view_consumer_bills.php" method="get">
<input type="hidden" name="service" value="<?= htmlspecialchars($c['service_no']) ?>">
<button>View Bills</button>
</form>
</td>
</tr>

<?php } ?>

</table>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
