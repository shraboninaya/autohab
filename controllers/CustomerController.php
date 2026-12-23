<?php
class CustomerController {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    // Customer dashboard
    function index() {
        requireRole("Customer");
        $id = $_SESSION["user"]["id"];
        $userModel = new User($this->conn);
        $listing = new Listing($this->conn);
        $booking = new Booking($this->conn);

        render("customer", [
            "me" => $userModel->findById($id),
            "vehicles" => $listing->all(),
            "bookings" => $booking->byCustomer($id)
        ]);
    }

    // Customer books a service
    function book() {
        requireRole("Customer");
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            redirect("shop", "customer");
        }

        $vehicle = $_POST["vehicle"] ?? "";
        $type = $_POST["service_type"] ?? "";
        $date = trim($_POST["service_date"] ?? "");
        $errors = [];

        // vehicle must be one of the vehicles in the database
        $listing = new Listing($this->conn);
        $names = array_column($listing->all(), "name");
        if (!in_array($vehicle, $names, true)) {
            $errors[] = "Please select a valid vehicle.";
        }
        if (!in_array($type, Booking::$types, true)) {
            $errors[] = "Please select a valid service type.";
        }
        $d = DateTime::createFromFormat("Y-m-d", $date);
        if (!$d || $d->format("Y-m-d") !== $date) {
            $errors[] = "Please enter a valid date.";
        } elseif ($d < new DateTime("today")) {
            $errors[] = "Service date cannot be in the past.";
        }

        if (empty($errors)) {
            $booking = new Booking($this->conn);
            $booking->create($_SESSION["user"]["id"], $vehicle, $type, $date);
            $_SESSION["flash"] = "Service booked successfully.";
        } else {
            $_SESSION["flash"] = implode(" ", $errors);
        }
        redirect("shop", "customer");
    }
}
