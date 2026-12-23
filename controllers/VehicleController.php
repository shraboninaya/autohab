<?php
class VehicleController {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    function index() {
        $vehicleModel = new Vehicle($this->conn);
        render("vehicle_list", ["vehicles" => $vehicleModel->all()]);
    }

    function details() {
        $id = (int) ($_GET["id"] ?? 0);
        $vehicleModel = new Vehicle($this->conn);
        $vehicle = $vehicleModel->find($id);
        if (!$vehicle) {
            redirect("main", "vehicle");
        }
        render("vehicle_details", ["vehicle" => $vehicle]);
    }

    // AJAX: returns JSON, used by the search box
    function search() {
        header("Content-Type: application/json");
        $q = trim($_GET["q"] ?? "");
        $vehicleModel = new Vehicle($this->conn);
        echo json_encode($vehicleModel->search($q));
    }
}
