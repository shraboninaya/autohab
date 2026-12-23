<?php
class User {
    private $conn;
    function __construct($conn) { $this->conn = $conn; }

    function findByEmail($email) {
        $s = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $s->bind_param("s", $email);
        $s->execute();
        return $s->get_result()->fetch_assoc();
    }

    function findById($id) {
        $s = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $s->bind_param("i", $id);
        $s->execute();
        return $s->get_result()->fetch_assoc();
    }

    function create($name, $email, $phone, $hash, $role) {
        $s = $this->conn->prepare("INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)");
        $s->bind_param("sssss", $name, $email, $phone, $hash, $role);
        return $s->execute();
    }

    function all() {
        return $this->conn->query("SELECT id, full_name, email, role FROM users ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }

    function delete($id) {
        $s = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $s->bind_param("i", $id);
        return $s->execute();
    }

    function count() {
        return $this->conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()["c"];
    }
}
