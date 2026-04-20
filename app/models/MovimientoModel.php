<?php
class MovimientoModel {
    private $conn;
    private $table = 'movimientos';
    private $engine = null;

    public function __construct($db) {
        $this->conn = $db;
        if (is_object($db)) {
            $className = get_class($db);
            $this->engine = (strpos($className, 'mysqli') !== false) ? 'mysqli' : 'pdo';
        }
    }

    public function registrar($producto_id, $tipo, $cantidad, $observaciones) {
        $query = "INSERT INTO " . $this->table . " (producto_id, tipo, cantidad, observaciones) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("isis", $producto_id, $tipo, $cantidad, $observaciones);
            return $stmt->execute();
        } else {
            return $stmt->execute([$producto_id, $tipo, $cantidad, $observaciones]);
        }
    }

    public function obtenerPorProducto($producto_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE producto_id = ? ORDER BY fecha DESC";
        $stmt = $this->conn->prepare($query);
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("i", $producto_id);
            $stmt->execute();
            $res = $stmt->get_result();
            $data = [];
            if ($res) while ($row = $res->fetch_assoc()) $data[] = $row;
            return $data;
        } else {
            $stmt->execute([$producto_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
	
	
	public function obtenerUltimos($limite = 10) {
    $limite = max(1, (int)$limite);

    $query = "SELECT m.*, COALESCE(p.nombre, CONCAT('Producto #', m.producto_id)) AS producto_nombre
              FROM " . $this->table . " m
              LEFT JOIN productos p ON p.id_producto = m.producto_id
              ORDER BY m.fecha DESC
              LIMIT " . $limite;

    $stmt = $this->conn->prepare($query);

    if ($this->engine === 'mysqli') {
        $stmt->execute();
        $res = $stmt->get_result();
        $data = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}