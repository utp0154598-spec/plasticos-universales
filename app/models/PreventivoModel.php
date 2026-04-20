<?php
class PreventivoModel
{
    private $conn;
    private $table = 'mant_preventivos';
    private $engine = null;

    public function __construct($db)
    {
        $this->conn = $db;
        if (is_object($db)) {
            $className = get_class($db);
            $this->engine = (strpos($className, 'mysqli') !== false) ? 'mysqli' : 'pdo';
        }
    }

    public function obtenerTodos()
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY fecha_ejecucion DESC, fecha_programada DESC";
        if ($this->engine === 'mysqli') {
            $result = $this->conn->query($query);
            return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            $stmt = $this->conn->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function obtenerPendientes()
    {
        $query = "SELECT * FROM " . $this->table . " WHERE estado = 'pendiente' ORDER BY fecha_programada ASC";
        if ($this->engine === 'mysqli') {
            $result = $this->conn->query($query);
            return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            $stmt = $this->conn->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function programar($equipo, $fecha, $frecuencia, $tareas_planificadas)
    {
        $query = "INSERT INTO " . $this->table . " (equipo, fecha_programada, frecuencia_dias, tareas_planificadas) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("ssis", $equipo, $fecha, $frecuencia, $tareas_planificadas);
            return $stmt->execute();
        } else {
            return $stmt->execute([$equipo, $fecha, $frecuencia, $tareas_planificadas]);
        }
    }

    public function completar($id, $resultado_json)
    {
        $query = "UPDATE " . $this->table . " SET estado = 'realizado', fecha_ejecucion = NOW(), tareas_json = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("si", $resultado_json, $id);
            return $stmt->execute();
        } else {
            return $stmt->execute([$resultado_json, $id]);
        }
    }

    public function obtenerPorId($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        } else {
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    public function actualizar($id, $datos)
    {
        $query = "UPDATE " . $this->table . " SET equipo = ?, tareas_json = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("ssi", $datos['equipo'], $datos['tareas'], $id);
            return $stmt->execute();
        } else {
            return $stmt->execute([$datos['equipo'], $datos['tareas'], $id]);
        }
    }

    public function obtenerEquiposUnicos()
    {
        $query = "SELECT DISTINCT TRIM(equipo) as equipo FROM " . $this->table . " WHERE equipo IS NOT NULL AND TRIM(equipo) != '' ORDER BY equipo ASC";
        $items = [];
        if ($this->engine === 'mysqli') {
            $result = $this->conn->query($query);
            if ($result) {
                while ($row = $result->fetch_assoc())
                    $items[] = $row['equipo'];
            }
        } else {
            $result = $this->conn->query($query);
            if ($result) {
                while ($row = $result->fetch(PDO::FETCH_ASSOC))
                    $items[] = $row['equipo'];
            }
        }
        return $items;
    }

    public function obtenerHistorialEquipo($equipo)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE equipo = ? ORDER BY fecha_ejecucion DESC, fecha_programada DESC";
        $stmt = $this->conn->prepare($query);
        if ($this->engine === 'mysqli') {
            $stmt->bind_param("s", $equipo);
            $stmt->execute();
            $res = $stmt->get_result();
            return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            $stmt->execute([$equipo]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function vaciarTodo()
    {
        $query = "DELETE FROM " . $this->table;
        return $this->conn->query($query);
    }
}
?>