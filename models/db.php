<?php
// Database connection (used by both MVCs)
$conn = new mysqli("localhost", "root", "", "autohub");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "<br>Run main/models/setup.php first.");
}
$conn->set_charset("utf8mb4");
