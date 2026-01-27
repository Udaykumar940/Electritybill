<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access Denied");
}
include "includes/db.php";
include "includes/auth.php";

requireRole("admin");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <div class="title">
        Electricity Billing System – Admin
    </div>

    <div class="nav-links">
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="page">
    <div class="header">
        <h1>Electricity Billing System</h1>
        <p>Administrator Control Panel</p>
    </div>
    <div class="container">
        <h2>Admin Dashboard</h2>

        <div class="menu">
            <a href="admin_register_consumer.php">
                <div class="menu-item">
                    Register Consumer
                </div>
            </a>

            <a href="admin_register_employee.php">
                <div class="menu-item">
                    Register Employee
                </div>
            </a>

            <a href="admin_view_consumers.php">
                <div class="menu-item">
                    View Consumers
                </div>
            </a>

            <a href="admin_view_employees.php">
                <div class="menu-item">
                    View Employees
                </div>
            </a>
        </div>
    </div>

    <div class="footer">
        © 2026 Electricity Board | Admin Panel
    </div>

</div>

</body>
</html>
