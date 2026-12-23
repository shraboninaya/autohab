<?php
// Vehicle model for the MAIN MVC (browse, search, admin delete)
class Vehicle {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    function all() {
        return $this->conn->query("SELECT * FROM vehicles ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }

    function find($id) {
        $s = $this->conn->prepare("SELECT * FROM vehicles WHERE id = ?");
        $s->bind_param("i", $id);
        $s->execute();
        return $s->get_result()->fetch_assoc();
    }

    function search($text) {
        $like = "%" . $text . "%";
        $s = $this->conn->prepare("SELECT * FROM vehicles WHERE name LIKE ? OR brand LIKE ? ORDER BY id");
        $s->bind_param("ss", $like, $like);
        $s->execute();
        return $s->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    function delete($id) {
        $s = $this->conn->prepare("DELETE FROM vehicles WHERE id = ?");
        $s->bind_param("i", $id);
        return $s->execute();
    }

    function count() {
        return $this->conn->query("SELECT COUNT(*) AS c FROM vehicles")->fetch_assoc()["c"];
    }
}
