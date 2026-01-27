<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/db.php';
include __DIR__ . '/auth.php';
include __DIR__ . '/output.php';
include __DIR__ . '/functions.php';
// Header is generic — individual pages should enforce role/session as needed

// Friendly title based on role
$portalTitle = 'Portal';
if (isset($_SESSION['role'])) {
    $portalTitle = ucfirst($_SESSION['role']) . ' Portal';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/style.css">
    <title><?= htmlspecialchars($portalTitle) ?></title>
</head>
<body>

<div class="navbar">
    <div class="title"><?= htmlspecialchars($portalTitle) ?></div>
    <div class="nav-links">
        <?php if (isset($_SESSION['role'])): ?>
            <a href="/logout.php">Logout</a>
        <?php else: ?>
            <a href="/login.php">Login</a>
        <?php endif; ?>
    </div>
</div>

<div class="page">
