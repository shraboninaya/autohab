<?php
class MechanicController {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    // Mechanic dashboard
    function index() {
        requireRole("Mechanic");
        $userModel = new User($this->conn);
        $serviceModel = new ServiceRequest($this->conn);
        render("mechanic", [
            "me" => $userModel->findById($_SESSION["user"]["id"]),
            "requests" => $serviceModel->all()
        ]);
    }

    // Mechanic changes status
    function updateStatus() {
        requireRole("Mechanic");
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = (int) ($_POST["id"] ?? 0);
            $status = $_POST["status"] ?? "";
            if (in_array($status, ServiceRequest::$statuses, true)) {
                $serviceModel = new ServiceRequest($this->conn);
                $serviceModel->updateStatus($id, $status);
                $_SESSION["flash"] = "Service status updated to " . $status;
            }
        }
        redirect("main", "mechanic");
    }
}
