<?php
class OrdenModel
{
    private $conn;
    private $table = 'ordenes_mantenimiento';
    private $engine = null;

    public function __construct($db)
    {
        $this->conn = $db;
        if (is_object($db)) {
            $className = get_class($db);
            $this->engine = (strpos($className, 'mysqli') !== false) ? 'mysqli' : 'pdo';
        }
    }

    public function obtenerUltimoFolio()
    {
        $query = "SELECT id FROM " . $this->table . " ORDER BY id DESC LIMIT 1";
        if ($this->engine === 'mysqli') {
            $result = $this->conn->query($query);
            $row = $result->fetch_assoc();
            return $row ? $row['id'] : 0;
        } else {
            $stmt = $this->conn->query($query);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? $row['id'] : 0;
        }
    }

    public function crear($datos)
{
    $prioridad = $datos['prioridad'] ?? 'Media';
    $vencimiento = !empty($datos['fecha_vencimiento']) ? $datos['fecha_vencimiento'] : null;
    $asignado = $datos['asignado_a'] ?? '';
    $estado = 'Asignado';

    $query = "INSERT INTO " . $this->table . " 
              (folio, equipo, tipo_mantenimiento, solicitante, fecha, hora, descripcion, prioridad, fecha_vencimiento, asignado_a, estado) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($query);
    if ($this->engine === 'mysqli') {
        // CAMBIO AQUÍ: La séptima "s" era una "i". Ahora todas son "s" (strings)
        $stmt->bind_param(
            "sssssssssss", 
            $datos['folio'],
            $datos['equipo'],
            $datos['tipo_mantenimiento'],
            $datos['solicitante'],
            $datos['fecha'],
            $datos['hora'],
            $datos['descripcion'],
            $prioridad,
            $vencimiento,
            $asignado,
            $estado
        );
        return $stmt->execute();
    } else {
        return $stmt->execute([
            $datos['folio'],
            $datos['equipo'],
            $datos['tipo_mantenimiento'],
            $datos['solicitante'],
            $datos['fecha'],
            $datos['hora'],
            $datos['descripcion'],
            $prioridad,
            $vencimiento,
            $asignado,
            $estado
        ]);
    }
}

    public function obtenerTodas($filtros = [])
    {
        $sql = "SELECT * FROM " . $this->table;
        $conditions = [];
        $params = [];
        $types = "";

        if (!empty($filtros['equipo'])) {
            $conditions[] = "equipo LIKE ?";
            $params[] = "%" . $filtros['equipo'] . "%";
            $types .= "s";
        }

        if (!empty($filtros['prioridad'])) {
            $conditions[] = "prioridad = ?";
            $params[] = $filtros['prioridad'];
            $types .= "s";
        }

        if (!empty($filtros['estado']) && $filtros['estado'] !== 'Todos') {
            $conditions[] = "estado = ?";
            $params[] = $filtros['estado'];
            $types .= "s";
        }

        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY created_at DESC LIMIT 100";

        $stmt = $this->conn->prepare($sql);
        if ($this->engine === 'mysqli') {
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            $res = $stmt->get_result();
            return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function obtenerEquiposUnicos()
{
    $query = "SELECT DISTINCT TRIM(nombre) as equipo FROM machines WHERE nombre IS NOT NULL AND TRIM(nombre) != '' AND activo = 1 ORDER BY equipo ASC";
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
        $query = "SELECT * FROM " . $this->table . " WHERE equipo = ? ORDER BY fecha DESC, created_at DESC";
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

    public function cerrarOrden($id, $datos) {
    $est = 'Cerrado';
    $dia = $datos['diagnostico'] ?? '';
    $sol = $datos['solucion'] ?? '';
    $tec = $datos['tecnico'] ?? '';
    $mat = $datos['materiales'] ?? '';
    $foto = $datos['foto_path'] ?? '';

    $query = "UPDATE " . $this->table . " SET estado = ?, diagnostico = ?, solucion = ?, tecnico_cierre = ?, materiales_usados = ?, foto_cierre = ? WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    if ($this->engine === 'mysqli') {
        $stmt->bind_param("ssssssi", $est, $dia, $sol, $tec, $mat, $foto, $id);
        return $stmt->execute();
    } else {
        return $stmt->execute([$est, $dia, $sol, $tec, $mat, $foto, (int)$id]);
    }
}

}
?>