<?php
class DealerController {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    // Dealer dashboard
    function index() {
        requireRole("Dealer");
        $id = $_SESSION["user"]["id"];
        $userModel = new User($this->conn);
        $listing = new Listing($this->conn);

        render("dealer", [
            "me" => $userModel->findById($id),
            "vehicles" => $listing->byDealer($id)
        ]);
    }

    // Dealer adds a vehicle
    function add() {
        requireRole("Dealer");
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            redirect("shop", "dealer");
        }

        $name = trim($_POST["name"] ?? "");
        $brand = trim($_POST["brand"] ?? "");
        $model = trim($_POST["model"] ?? "");
        $price = trim($_POST["price"] ?? "");
        $image = trim($_POST["image"] ?? "");
        $errors = [];

        if ($name === "" || strlen($name) > 100) {
            $errors[] = "Vehicle name is required (max 100 characters).";
        }
        if ($brand === "" || strlen($brand) > 50) {
            $errors[] = "Brand is required (max 50 characters).";
        }
        $options = ["options" => ["min_range" => 1990, "max_range" => (int) date("Y") + 1]];
        if (filter_var($model, FILTER_VALIDATE_INT, $options) === false) {
            $errors[] = "Model must be a year between 1990 and " . ((int) date("Y") + 1) . ".";
        }
        if (!is_numeric($price) || $price <= 0) {
            $errors[] = "Price must be a number greater than 0.";
        }
        if ($image === "") {
            $image = "https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800";
        } elseif (!filter_var($image, FILTER_VALIDATE_URL)) {
            $errors[] = "Image link is not a valid URL.";
        }

        if (empty($errors)) {
            $listing = new Listing($this->conn);
            $listing->create($_SESSION["user"]["id"], $name, $brand, (int) $model, $price, $image);
            $_SESSION["flash"] = "Vehicle added successfully.";
        } else {
            $_SESSION["flash"] = implode(" ", $errors);
        }
        redirect("shop", "dealer");
    }

    // Dealer deletes own vehicle
    function delete() {
        requireRole("Dealer");
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $listing = new Listing($this->conn);
            $listing->deleteOwn((int) ($_POST["id"] ?? 0), $_SESSION["user"]["id"]);
            $_SESSION["flash"] = "Vehicle deleted.";
        }
        redirect("shop", "dealer");
    }
}
