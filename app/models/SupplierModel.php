<?php
require_once __DIR__ . '/../config/database.php';

class SupplierModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM suppliers WHERE activo = 1 ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($supplier_id) {
        $sql = "SELECT * FROM suppliers WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$supplier_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nombre, $codigo, $contacto = null, $telefono = null, $email = null) {
        $sql = "INSERT INTO suppliers (nombre, codigo, contacto, telefono, email) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if ($stmt->execute([$nombre, $codigo, $contacto, $telefono, $email])) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update($supplier_id, $nombre, $codigo, $contacto = null, $telefono = null, $email = null) {
        $sql = "UPDATE suppliers SET nombre = ?, codigo = ?, contacto = ?, telefono = ?, email = ? WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nombre, $codigo, $contacto, $telefono, $email, $supplier_id]);
    }

    public function delete($supplier_id) {
        $sql = "UPDATE suppliers SET activo = 0 WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$supplier_id]);
    }
}
