<?php
$conn = new mysqli("localhost", "root", "", "electricity_bill");
if ($conn->connect_error) {
    die("DB Connection Failed");
}
?>
