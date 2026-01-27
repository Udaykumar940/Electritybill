<?php
session_start();
include "includes/db.php";


if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $res = $conn->query(
        "SELECT * FROM auth WHERE username='$u' AND password='$p'"
    );

    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();
        $_SESSION['role'] = $row['role'];
        $_SESSION['auth_id'] = $row['id'];

        if ($row['role'] == 'admin')
            header("Location: admin_dashboard.php");
        else
            header("Location: employee_generate_bill.php");
    } else {
        $err = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page">
<div class="container">
    <h2>Login</h2>
    <?php if (isset($err)) echo "<div class='card'>$err</div>"; ?>
    <form method="post">
        <label>Username</label>
        <input name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button name="login">Login</button>
    </form>
</div>
</div>
</body>
</html>
