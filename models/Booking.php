<?php
// Service booking model for the CUSTOMER + DEALER MVC
class Booking {
    private $conn;
    public static $types = ["Engine Repair", "Oil Change", "Brake Service", "General Checkup"];

    function __construct($conn) { $this->conn = $conn; }

    function create($customerId, $vehicle, $type, $date) {
        $s = $this->conn->prepare("INSERT INTO service_requests (customer_id, vehicle_name, service_type, service_date) VALUES (?, ?, ?, ?)");
        $s->bind_param("isss", $customerId, $vehicle, $type, $date);
        return $s->execute();
    }

    function byCustomer($customerId) {
        $s = $this->conn->prepare("SELECT * FROM service_requests WHERE customer_id = ? ORDER BY id DESC");
        $s->bind_param("i", $customerId);
        $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
