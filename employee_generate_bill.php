<?php
session_start();

include "includes/db.php";
include "includes/auth.php";
include "includes/billing.php";
include "includes/output.php";
include "includes/validation.php";

requireRole("employee");

function fetchConsumer($conn,$service){
    return $conn->query(
        "SELECT * FROM consumers WHERE service_no='$service'"
    );
}

function insertBill($conn,$service,$prev,$curr,$units,$total,$fine,$billDate,$due){
    return $conn->query("
        INSERT INTO bills
        (service_no,prev_reading,curr_reading,units,
        amount,fine,bill_date,due_date,status)
        VALUES
        ('$service',$prev,$curr,$units,
        $total,$fine,
        '$billDate','$due','unpaid')
    ");
}

function updateReading($conn,$service,$curr){
    return $conn->query("
        UPDATE consumers 
        <?php
        include __DIR__ . '/includes/header.php';
        include __DIR__ . '/includes/billing.php';
        include __DIR__ . '/includes/validation.php';

        requireRole('employee');

        $error = '';
        $result = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $service = trim($_POST['service'] ?? '');
            $curr = (int)($_POST['reading'] ?? 0);

            if (!validService($service)) {
                $error = 'Invalid Service Number Format';
            } else {
                $consumer = getConsumerByService($conn, $service);
                if (!$consumer) {
                    $error = 'Service Not Found';
                } else {
                    $prev = (int)$consumer['current_reading'];
                    $units = computeUnits($curr, $prev);
                    if ($units < 0) {
                        $error = 'Current reading cannot be less than previous reading';
                    } else {
                        $base = slabAmount($units, $consumer['type']);
                        $fineAmt = ($units > 0) ? fine($conn, $service) : 0;
                        $total = $base + $fineAmt;

                        $billDate = date('Y-m-d');
                        $due = date('Y-m-d', strtotime('+15 days'));

                        // Insert bill using prepared statement
                        $stmt = $conn->prepare(
                            'INSERT INTO bills (service_no,prev_reading,curr_reading,units,amount,fine,bill_date,due_date,status) VALUES (?,?,?,?,?,?,?,?,?)'
                        );
                        $status = 'unpaid';
                        $stmt->bind_param('siiiiddss', $service, $prev, $curr, $units, $total, $fineAmt, $billDate, $due, $status);
                        $stmt->execute();
                        $stmt->close();

                        // Update consumer reading
                        $up = $conn->prepare('UPDATE consumers SET current_reading = ? WHERE service_no = ?');
                        $up->bind_param('is', $curr, $service);
                        $up->execute();
                        $up->close();

                        $result = [
                            'consumer' => $consumer,
                            'service' => $service,
                            'units' => $units,
                            'base' => $base,
                            'fine' => $fineAmt,
                            'total' => $total,
                            'billDate' => $billDate,
                            'due' => $due,
                            'prev' => $prev,
                            'curr' => $curr
                        ];
                    }
                }
            }
        }
        ?>

        <div class="container">
        <h2>Generate Electricity Bill</h2>

        <?php if ($error) echo "<div class='card'>" . htmlspecialchars($error) . "</div>"; ?>

        <form method="post">

        <label>Service Number</label>
        <input name="service" required>

        <label>Current Reading</label>
        <input type="number" name="reading" required>

        <button type="submit">Generate</button>

        </form>
        </div>

        <?php if ($result) { ?>

        <div class="container">
        <div class="card">

        <h3>Bill Generated</h3>

        <b>Name:</b> <?= htmlspecialchars($result['consumer']['name']) ?><br>
        <b>Service:</b> <?= htmlspecialchars($result['service']) ?><br>
        <b>Bill Date:</b> <?= htmlspecialchars($result['billDate']) ?><br><br>

        <b>Previous Reading:</b> <?= htmlspecialchars($result['prev']) ?><br>
        <b>Current Reading:</b> <?= htmlspecialchars($result['curr']) ?><br>
        <b>Units:</b> <?= htmlspecialchars($result['units']) ?><br><br>

        <b>Base Amount:</b> ₹<?= htmlspecialchars($result['base']) ?><br>
        <b>Fine:</b> ₹<?= htmlspecialchars($result['fine']) ?><br>
        <b>Total:</b> ₹<?= htmlspecialchars($result['total']) ?><br>

        <b>Due Date:</b> <?= htmlspecialchars($result['due']) ?><br>

        </div>
        </div>

        <?php } ?>

        <?php include __DIR__ . '/includes/footer.php'; ?>
<b>Current Reading:</b> <?= $result['curr'] ?><br>
