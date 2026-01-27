<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}
<?php
include __DIR__ . '/includes/header.php';
requireRole('admin');

$employees = $conn->query(
    "SELECT e.id, e.name, e.email, e.mobile, e.address, a.username FROM employees e JOIN auth a ON e.auth_id = a.id"
);
?>

<div class="page">

    <div class="header">
        <h1>Electricity Billing System</h1>
        <p>Admin – Employee Details</p>
    </div>

    <div class="container">
        <h2>Registered Employees</h2>

        <?php
        if ($employees->num_rows === 0) {
            echo "<div class='card'>No employees found.</div>";
        }

        while ($e = $employees->fetch_assoc()) {
        ?>
            <div class="card">
                <b>Employee ID:</b> <?= htmlspecialchars($e['id']) ?><br>
                <b>Name:</b> <?= htmlspecialchars($e['name']) ?><br>
                <b>Username:</b> <?= htmlspecialchars($e['username']) ?><br>
                <b>Email:</b> <?= htmlspecialchars($e['email']) ?><br>
                <b>Mobile:</b> <?= htmlspecialchars($e['mobile']) ?><br>
                <b>Address:</b> <?= htmlspecialchars($e['address']) ?>
            </div>
        <?php } ?>
    </div>

<?php include __DIR__ . '/includes/footer.php'; ?>

</div>

</body>
</html>
