<?php
// Service request model for the MAIN MVC (mechanic and admin side)
class ServiceRequest {
    private $conn;
    public static $statuses = ["Pending", "In Progress", "Completed"];

    function __construct($conn) { $this->conn = $conn; }

    function all() {
        return $this->conn->query("SELECT s.*, u.full_name FROM service_requests s JOIN users u ON s.customer_id = u.id ORDER BY s.id")->fetch_all(MYSQLI_ASSOC);
    }

    function updateStatus($id, $status) {
        $s = $this->conn->prepare("UPDATE service_requests SET status = ? WHERE id = ?");
        $s->bind_param("si", $status, $id);
        return $s->execute();
    }

    function count() {
        return $this->conn->query("SELECT COUNT(*) AS c FROM service_requests")->fetch_assoc()["c"];
    }
}
