<?php
// Reusable helper functions for the application

/**
 * Fetch consumer details by service number.
 * Input: mysqli $conn, string $service
 * Preconditions: DB connection open
 * Output: associative array or null
 */
function getConsumerByService($conn, $service) {
    $stmt = $conn->prepare('SELECT * FROM consumers WHERE service_no = ? LIMIT 1');
    if (!$stmt) return null;
    $stmt->bind_param('s', $service);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

/**
 * Fetch bills for a service number ordered by id DESC.
 * Input: mysqli $conn, string $service
 * Preconditions: DB connection open
 * Output: mysqli_result or false
 */
function getBillsByService($conn, $service) {
    $stmt = $conn->prepare('SELECT * FROM bills WHERE service_no = ? ORDER BY id DESC');
    if (!$stmt) return false;
    $stmt->bind_param('s', $service);
    $stmt->execute();
    $res = $stmt->get_result();
    $stmt->close();
    return $res;
}
