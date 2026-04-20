<?php
class PreventivoModel
{
    private $conn;
    private $table = 'mant_preventivos';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function obtenerTodos()
    {
        // Obtiene el historial (solo los realizados)
        $query = "SELECT * FROM " . $this->table . " WHERE estado = 'realizado' ORDER BY fecha_ejecucion DESC LIMIT 50";
        $result = $this->conn->query($query);
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }

    public function obtenerPendientes()
    {
        // Obtiene los próximos mantenimientos
        $query = "SELECT * FROM " . $this->table . " WHERE estado = 'pendiente' ORDER BY fecha_programada ASC";
        $result = $this->conn->query($query);
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }

    public function programar($equipo, $fecha, $frecuencia_dias = null, $tareas_planificadas = null)
    {
        $query = "INSERT INTO " . $this->table . " (equipo, fecha_programada, estado, frecuencia_dias, tareas_planificadas) VALUES (?, ?, 'pendiente', ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssis", $equipo, $fecha, $frecuencia_dias, $tareas_planificadas);
        return $stmt->execute();
    }

    public function completar($id, $tareas_json)
    {
        $query = "UPDATE " . $this->table . " SET tareas_json = ?, fecha_ejecucion = NOW(), estado = 'realizado' WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $tareas_json, $id);
        return $stmt->execute();
    }

    public function obtenerPorId($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function actualizar($id, $datos)
    {
        $query = "UPDATE " . $this->table . " SET equipo = ?, tareas_json = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssi", $datos['equipo'], $datos['tareas'], $id);
        return $stmt->execute();
    }

    // --- HOJA DE VIDA ---
    public function obtenerEquiposUnicos()
    {
        // DISTINCT de equipos
        $query = "SELECT DISTINCT equipo FROM " . $this->table . " WHERE equipo != '' ORDER BY equipo ASC";
        $result = $this->conn->query($query);
        $items = [];
        if ($result) {
            while ($row = $result->fetch_assoc())
                $items[] = $row['equipo'];
        }
        return $items;
    }

    public function obtenerHistorialEquipo($equipo)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE equipo = ? ORDER BY fecha_ejecucion DESC, fecha_programada DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $equipo);
        $stmt->execute();
        $res = $stmt->get_result();
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function vaciarTodo()
    {
        $query = "DELETE FROM " . $this->table;
        return $this->conn->query($query);
    }
}
?>