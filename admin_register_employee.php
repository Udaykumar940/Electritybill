<?php
include __DIR__ . '/includes/header.php';

requireRole('admin');

$error = '';
$msg = '';

if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['mobile'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[A-Z][a-zA-Z]{0,31}$/', $name)) {
        $error = 'Name must start with capital & alphabets only.';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = 'Mobile must contain 10 digits.';
    } else {
        // Use prepared statements for inserts
        $stmt = $conn->prepare('INSERT INTO auth(username,password,role) VALUES(?,?,"employee")');
        $stmt->bind_param('ss', $username, $password);
        $ok = $stmt->execute();
        if ($ok) {
            $auth_id = $stmt->insert_id;
            $stmt->close();

            $stmt2 = $conn->prepare('INSERT INTO employees(auth_id,name,email,mobile,address) VALUES(?,?,?,?,?)');
            $stmt2->bind_param('issss', $auth_id, $name, $email, $phone, $address);
            if ($stmt2->execute()) {
                $msg = 'Employee Registered Successfully';
            } else {
                $error = 'Failed to insert employee: ' . $conn->error;
            }
            $stmt2->close();
        } else {
            $error = 'Failed to create auth: ' . $conn->error;
            $stmt->close();
        }
    }
}
?>

<div class="container">
<h2>Register Employee</h2>

<?php if ($error) echo "<div class='card'>" . htmlspecialchars($error) . "</div>"; ?>
<?php if ($msg) echo "<div class='card'>" . htmlspecialchars($msg) . "</div>"; ?>

<form method="post">

<label>Name</label>
<input name="name" required>
<small id="nameErr" style="color:red"></small>

<label>Email</label>
<input type="email" name="email">

<label>Mobile</label>
<input name="mobile" required>
<small id="phoneErr" style="color:red"></small>

<label>Address</label>
<textarea name="address"></textarea>

<label>Username</label>
<input name="username">

<label>Password</label>
<input type="password" name="password">

<button name="register">Register</button>

</form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
