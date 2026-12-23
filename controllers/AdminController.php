<?php
class AdminController {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    // Admin dashboard
    function index() {
        requireRole("Admin");
        $userModel = new User($this->conn);
        $vehicleModel = new Vehicle($this->conn);
        $serviceModel = new ServiceRequest($this->conn);

        render("admin", [
            "users" => $userModel->all(),
            "vehicles" => $vehicleModel->all(),
            "totalUsers" => $userModel->count(),
            "totalVehicles" => $vehicleModel->count(),
            "totalServices" => $serviceModel->count()
        ]);
    }

    // Admin deletes a user or a vehicle
    function delete() {
        requireRole("Admin");
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $type = $_POST["type"] ?? "";
            $id = (int) ($_POST["id"] ?? 0);

            if ($type == "user" && $id != $_SESSION["user"]["id"]) {
                $userModel = new User($this->conn);
                $userModel->delete($id);
                $_SESSION["flash"] = "User deleted.";
            } elseif ($type == "vehicle") {
                $vehicleModel = new Vehicle($this->conn);
                $vehicleModel->delete($id);
                $_SESSION["flash"] = "Vehicle deleted.";
            }
        }
        redirect("main", "admin");
    }
}
