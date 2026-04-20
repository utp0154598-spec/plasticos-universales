<?php
require_once __DIR__ . '/../config/database.php';

class WorkCenterModel {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getActivos() {
        $sql = "SELECT work_center_id, nombre
            FROM work_centers
            WHERE activo = 1
            ORDER BY nombre";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
