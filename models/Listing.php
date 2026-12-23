<?php
// Vehicle listing model for the CUSTOMER + DEALER MVC
class Listing {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    function all() {
        return $this->conn->query("SELECT * FROM vehicles ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }

    function byDealer($dealerId) {
        $s = $this->conn->prepare("SELECT * FROM vehicles WHERE dealer_id = ? ORDER BY id");
        $s->bind_param("i", $dealerId);
        $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function create($dealerId, $name, $brand, $model, $price, $image) {
        $s = $this->conn->prepare("INSERT INTO vehicles (dealer_id, name, brand, model, price, image) VALUES (?, ?, ?, ?, ?, ?)");
        $s->bind_param("issids", $dealerId, $name, $brand, $model, $price, $image);
        return $s->execute();
    }

    // dealer can delete only his own vehicle
    function deleteOwn($id, $dealerId) {
        $s = $this->conn->prepare("DELETE FROM vehicles WHERE id = ? AND dealer_id = ?");
        $s->bind_param("ii", $id, $dealerId);
        return $s->execute();
    }
}
