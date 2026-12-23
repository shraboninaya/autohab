<?php
// Run this ONCE in the browser: http://localhost/autohub/main/models/setup.php
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS autohub");
$conn->select_db("autohub");

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Customer','Dealer','Mechanic','Admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dealer_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    model INT NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    image VARCHAR(500),
    FOREIGN KEY (dealer_id) REFERENCES users(id) ON DELETE CASCADE
)");

$conn->query("CREATE TABLE IF NOT EXISTS service_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    vehicle_name VARCHAR(100) NOT NULL,
    service_type VARCHAR(50) NOT NULL,
    service_date DATE NOT NULL,
    status ENUM('Pending','In Progress','Completed') DEFAULT 'Pending',
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
)");

// demo users (all passwords: Test@123)
$users = [
    ["Rahim Ahmed", "rahim@gmail.com", "01711111111", "Customer"],
    ["Karim Hasan", "karim@gmail.com", "01722222222", "Dealer"],
    ["Hasan Ali", "hasan@gmail.com", "01833333333", "Mechanic"],
    ["Demo Admin", "admin@gmail.com", "01944444444", "Admin"]
];
$hash = password_hash("Test@123", PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT IGNORE INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)");
foreach ($users as $u) {
    $stmt->bind_param("sssss", $u[0], $u[1], $u[2], $hash, $u[3]);
    $stmt->execute();
}

// demo vehicles (only if table is empty)
$count = $conn->query("SELECT COUNT(*) AS c FROM vehicles")->fetch_assoc()["c"];
if ($count == 0) {
    $dealer = $conn->query("SELECT id FROM users WHERE email='karim@gmail.com'")->fetch_assoc()["id"];
    $conn->query("INSERT INTO vehicles (dealer_id, name, brand, model, price, image) VALUES
        ($dealer, 'Toyota Corolla', 'Toyota', 2022, 2500000, 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=800'),
        ($dealer, 'Family SUV', 'Honda', 2023, 3500000, 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800'),
        ($dealer, 'Sports Car', 'BMW', 2021, 5000000, 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800')");
}

// demo service requests (only if table is empty)
$count = $conn->query("SELECT COUNT(*) AS c FROM service_requests")->fetch_assoc()["c"];
if ($count == 0) {
    $cust = $conn->query("SELECT id FROM users WHERE email='rahim@gmail.com'")->fetch_assoc()["id"];
    $conn->query("INSERT INTO service_requests (customer_id, vehicle_name, service_type, service_date) VALUES
        ($cust, 'Toyota Corolla', 'Engine Repair', '2026-12-25'),
        ($cust, 'Family SUV', 'Oil Change', '2026-12-28')");
}

echo "Setup complete. Database 'autohub' is ready.<br>";
echo "Demo logins (password for all: Test@123):<br>";
echo "rahim@gmail.com (Customer), karim@gmail.com (Dealer), hasan@gmail.com (Mechanic), admin@gmail.com (Admin)<br><br>";
echo "<a href='../controllers/index.php'>Go to AutoHub</a>";
