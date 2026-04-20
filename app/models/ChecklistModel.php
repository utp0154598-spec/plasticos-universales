<?php
class ChecklistModel
{
    private $conn;
    private $table = 'tareas_checklist';

    public function __construct($db)
    {
        $this->conn = $db;
    }

        public function obtenerTodas() {
        $query = "SELECT * FROM " . $this->table . " WHERE activo = 1 ORDER BY titulo ASC";
        $result = $this->conn->query($query);
        $data = [];
        if ($result) {
            if (method_exists($result, 'fetch_assoc')) {
                while ($row = $result->fetch_assoc()) $data[] = $row;
            } else {
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) $data[] = $row;
            }
        }
        return $data;
    }

    public function obtenerPorArea($area)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE area_maquina = ? AND activo = 1 ORDER BY titulo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$area]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorAreaYGeneral($area)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE (area_maquina = ? OR area_maquina = 'General') AND activo = 1 ORDER BY area_maquina DESC, titulo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$area]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorIds($ids)
    {
        if (empty($ids))
            return [];

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $query = "SELECT * FROM " . $this->table . " WHERE id IN ($placeholders) AND activo = 1 ORDER BY titulo ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($ids);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crear($titulo, $descripcion, $area, $frecuencia, $fecha_inicio)
    {
        $query = "INSERT INTO " . $this->table . " (titulo, descripcion, area_maquina, frecuencia_dias, fecha_inicio) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$titulo, $descripcion, $area, $frecuencia, $fecha_inicio]);
    }

    public function actualizar($id, $titulo, $descripcion, $area, $frecuencia, $fecha_inicio)
    {
        $query = "UPDATE " . $this->table . " SET titulo = ?, descripcion = ?, area_maquina = ?, frecuencia_dias = ?, fecha_inicio = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$titulo, $descripcion, $area, $frecuencia, $fecha_inicio, $id]);
    }

    public function eliminar($id)
    {
        // Soft delete
        $query = "UPDATE " . $this->table . " SET activo = 0 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function obtenerPorId($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
