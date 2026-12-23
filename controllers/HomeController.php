<?php
class HomeController {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    function index() {
        $vehicleModel = new Vehicle($this->conn);
        $vehicles = array_slice($vehicleModel->all(), 0, 3);   // first 3 = featured
        render("home", ["vehicles" => $vehicles]);
    }
}
