<?php
require_once __DIR__ . '/../config/database.php';

class MachineModel {
    private $conn;
    private $hasMachineStateChangesTable = null;
    private $hasMachineIndicatorsTable = null;
    private $machineStateColumn = null;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    private function hasMachineStateChangesTable() {
        if ($this->hasMachineStateChangesTable !== null) {
            return $this->hasMachineStateChangesTable;
        }

        try {
            $stmt = $this->conn->query("SHOW TABLES LIKE 'machine_state_changes'");
            $this->hasMachineStateChangesTable = (bool) $stmt->fetch(PDO::FETCH_NUM);
        } catch (PDOException $e) {
            $this->hasMachineStateChangesTable = false;
        }

        return $this->hasMachineStateChangesTable;
    }

    private function ensureMachineStateChangesTable() {
        if ($this->hasMachineStateChangesTable()) {
            return true;
        }

        try {
            $sql = "
                CREATE TABLE IF NOT EXISTS machine_state_changes (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    machine_id INT NOT NULL,
                    estado VARCHAR(50) NOT NULL,
                    fecha_inicio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    fecha_fin DATETIME NULL,
                    duracion_minutos INT NULL,
                    observaciones TEXT NULL,
                    INDEX idx_machine_id (machine_id),
                    INDEX idx_fecha_inicio (fecha_inicio)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ";
            $this->conn->exec($sql);
            $this->hasMachineStateChangesTable = null;
            return $this->hasMachineStateChangesTable();
        } catch (PDOException $e) {
            return false;
        }
    }

    private function hasMachineIndicatorsTable() {
        if ($this->hasMachineIndicatorsTable !== null) {
            return $this->hasMachineIndicatorsTable;
        }

        try {
            $stmt = $this->conn->query("SHOW TABLES LIKE 'machine_indicators'");
            $this->hasMachineIndicatorsTable = (bool) $stmt->fetch(PDO::FETCH_NUM);
        } catch (PDOException $e) {
            $this->hasMachineIndicatorsTable = false;
        }

        return $this->hasMachineIndicatorsTable;
    }

    private function getMachineStateColumn() {
        if ($this->machineStateColumn !== null) {
            return $this->machineStateColumn;
        }

        try {
            $stmt = $this->conn->query("SHOW COLUMNS FROM machines");
            $columns = $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN, 0) : [];
            foreach (['estado_maquina', 'estado', 'status'] as $candidate) {
                if (in_array($candidate, $columns, true)) {
                    $this->machineStateColumn = $candidate;
                    return $this->machineStateColumn;
                }
            }

            // Fallback flexible: primera columna que parezca de estado.
            foreach ($columns as $col) {
                if (preg_match('/estado|status/i', (string) $col)) {
                    $this->machineStateColumn = $col;
                    return $this->machineStateColumn;
                }
            }
        } catch (PDOException $e) {
            // Fallback handled by returning null.
        }

        $this->machineStateColumn = '';
        return null;
    }

    public function getByWorkCenter($work_center_id) {
        $sql = "SELECT m.*, wc.nombre as centro FROM machines m JOIN work_centers wc ON m.work_center_id = wc.work_center_id WHERE m.work_center_id = :wc AND m.activo = 1 ORDER BY m.nombre ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':wc', $work_center_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($machine_id) {
        $sql = "SELECT * FROM machines WHERE machine_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $machine_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $sql = "SELECT m.*, wc.nombre as centro FROM machines m JOIN work_centers wc ON m.work_center_id = wc.work_center_id WHERE m.activo = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($work_center_id, $nombre, $modelo, $serie) {
        $sql = "INSERT INTO machines(work_center_id, nombre, modelo, serie) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if ($stmt->execute([$work_center_id, $nombre, $modelo, $serie])) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update($machine_id, $nombre, $modelo, $serie) {
        $sql = "UPDATE machines SET nombre=?, modelo=?, serie=? WHERE machine_id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nombre, $modelo, $serie, $machine_id]);
    }

    public function delete($machine_id) {
        $sql = "UPDATE machines SET activo = 0 WHERE machine_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$machine_id]);
    }

    public function getIndicators($machine_id) {
        if (!$this->hasMachineIndicatorsTable()) {
            return [];
        }

        $sql = "SELECT * FROM machine_indicators WHERE machine_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $machine_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateIndicators($machine_id, $horas_trabajadas, $horas_mantenimiento) {
        if (!$this->hasMachineIndicatorsTable()) {
            return false;
        }

        $sql = "UPDATE machine_indicators SET horas_trabajadas=?, horas_mantenimiento=? WHERE machine_id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$horas_trabajadas, $horas_mantenimiento, $machine_id]);
    }

    public function getActiveOrderInMachine($machine_id) {
        $sql = "
            SELECT o.* FROM operations o
            WHERE o.machine_id = :mid AND o.status = 'ACTIVA'
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':mid', $machine_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarFoto($machine_id, $foto_path) {
        $sql = "UPDATE machines SET foto = ? WHERE machine_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$foto_path, $machine_id]);
    }

    public function actualizarIndicadores($machine_id, $horas_trabajadas, $horas_mantenimiento, $velocidad_promedio = 0, $producion_total = 0, $defectos_totales = 0) {
        if (!$this->hasMachineIndicatorsTable()) {
            return false;
        }

        $sql = "
            UPDATE machine_indicators 
            SET horas_trabajadas = ?, 
                horas_mantenimiento = ?, 
                velocidad_promedio = ?,
                producion_total = ?,
                defectos_totales = ?
            WHERE machine_id = ?
        ";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$horas_trabajadas, $horas_mantenimiento, $velocidad_promedio, $producion_total, $defectos_totales, $machine_id]);
    }

    public function incrementarHoras($machine_id, $horas = 1) {
        if (!$this->hasMachineIndicatorsTable()) {
            return false;
        }

        $sql = "UPDATE machine_indicators SET horas_trabajadas = horas_trabajadas + ? WHERE machine_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$horas, $machine_id]);
    }

    public function incrementarMantenimiento($machine_id, $horas = 0.5) {
        if (!$this->hasMachineIndicatorsTable()) {
            return false;
        }

        // Sumar horas de mantenimiento (puede llamarse si hay evento especial o rutina)
        $sql = "UPDATE machine_indicators SET horas_mantenimiento = horas_mantenimiento + ? WHERE machine_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$horas, $machine_id]);
    }

    public function resetearHorasTrabajadas($machine_id) {
        if (!$this->hasMachineIndicatorsTable()) {
            return false;
        }

        // Resetear contador de horas trabajadas a cero
        $sql = "UPDATE machine_indicators SET horas_trabajadas = 0 WHERE machine_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$machine_id]);
    }

    // ===== GESTIÓN DE ESTADOS =====
    
    public function cambiarEstado($machine_id, $nuevo_estado) {
        return $this->updateStatus($machine_id, $nuevo_estado);
    }

    public function finalizarEstadoActual($machine_id) {
        if (!$this->hasMachineStateChangesTable()) {
            return false;
        }

        $ahora = date('Y-m-d H:i:s');

        // Cierra el estado actual y calcula duración
        $sql = "
            UPDATE machine_state_changes
            SET fecha_fin = ?,
                duracion_minutos = TIMESTAMPDIFF(MINUTE, fecha_inicio, ?)
            WHERE machine_id = ? AND fecha_fin IS NULL
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$ahora, $ahora, $machine_id]);
    }

    public function getEstadoActual($machine_id) {
        if ($this->hasMachineStateChangesTable()) {
            try {
                $sql = "
                    SELECT *
                    FROM machine_state_changes
                    WHERE machine_id = ? AND fecha_fin IS NULL
                    ORDER BY fecha_inicio DESC
                    LIMIT 1
                ";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$machine_id]);
                $actual = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($actual) {
                    return $actual;
                }

                // Si no hay estado abierto, tomar el ultimo registrado para visualizacion.
                $sqlUltimo = "
                    SELECT *
                    FROM machine_state_changes
                    WHERE machine_id = ?
                    ORDER BY fecha_inicio DESC
                    LIMIT 1
                ";
                $stmtUltimo = $this->conn->prepare($sqlUltimo);
                $stmtUltimo->execute([$machine_id]);
                $ultimo = $stmtUltimo->fetch(PDO::FETCH_ASSOC);
                if ($ultimo) {
                    return $ultimo;
                }
            } catch (PDOException $e) {
                // fallback abajo
            }
        }

        $estado = $this->getCurrentStatus($machine_id);
        if (!empty($estado) && $estado !== 'NO PROGRAMADO') {
            return [
                'machine_id' => $machine_id,
                'estado' => $estado,
                'fecha_inicio' => date('Y-m-d H:i:s')
            ];
        }

        return null;
    }

    public function getAnalisisEstados($machine_id, $fecha_inicio = null, $fecha_fin = null) {
        if (!$this->hasMachineStateChangesTable()) {
            return [];
        }

        // Si no se especifican fechas, trae últimos 30 días
        if (!$fecha_inicio) {
            $fecha_inicio = date('Y-m-d', strtotime('-30 days'));
        }
        if (!$fecha_fin) {
            $fecha_fin = date('Y-m-d');
        }

        $ahora = date('Y-m-d H:i:s');

        $sql = "
            SELECT 
                CASE WHEN estado = 'NO PROGRAMADO' THEN 'PARO' ELSE estado END as estado,
                COUNT(*) as eventos,
                ROUND(SUM(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))) / 60, 2) as minutos_totales,
                SUM(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))) as segundos_totales,
                ROUND(SUM(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))) / 3600, 2) as horas_totales,
                ROUND(AVG(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))) / 60, 2) as duracion_promedio_minutos,
                ROUND(AVG(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))), 0) as duracion_promedio_segundos,
                MIN(fecha_inicio) as primera_vez,
                MAX(fecha_inicio) as ultima_vez
            FROM machine_state_changes
            WHERE machine_id = ? 
                AND DATE(fecha_inicio) >= ? 
                AND DATE(fecha_inicio) <= ?
            GROUP BY CASE WHEN estado = 'NO PROGRAMADO' THEN 'PARO' ELSE estado END
            ORDER BY horas_totales DESC
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$ahora, $ahora, $ahora, $ahora, $ahora, $machine_id, $fecha_inicio, $fecha_fin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHistorialEstados($machine_id, $limite = 50) {
        if (!$this->hasMachineStateChangesTable()) {
            return [];
        }

        if ($limite === null) {
            $sql = "
                SELECT *,
                    TIMESTAMPDIFF(SECOND, fecha_inicio, IFNULL(fecha_fin, NOW())) as duracion_segundos
                FROM machine_state_changes
                WHERE machine_id = ?
                ORDER BY fecha_inicio DESC
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$machine_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $sql = "
            SELECT *,
                TIMESTAMPDIFF(SECOND, fecha_inicio, IFNULL(fecha_fin, NOW())) as duracion_segundos
            FROM machine_state_changes
            WHERE machine_id = ?
            ORDER BY fecha_inicio DESC
            LIMIT ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(1, $machine_id, PDO::PARAM_INT);
        $stmt->bindParam(2, $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalTiemposPorMaquina($machine_id) {
        if (!$this->hasMachineStateChangesTable()) {
            return [];
        }

        $ahora = date('Y-m-d H:i:s');

        // Resumen total de tiempo por estado (incluyendo estados incompletos)
        $sql = "
            SELECT 
                CASE WHEN estado = 'NO PROGRAMADO' THEN 'PARO' ELSE estado END as estado,
                ROUND(SUM(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))) / 60, 2) as minutos_totales,
                SUM(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))) as segundos_totales,
                ROUND(SUM(TIMESTAMPDIFF(SECOND, fecha_inicio, COALESCE(fecha_fin, ?))) / 3600, 2) as horas_totales,
                COUNT(*) as eventos
            FROM machine_state_changes
            WHERE machine_id = ?
            GROUP BY CASE WHEN estado = 'NO PROGRAMADO' THEN 'PARO' ELSE estado END
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$ahora, $ahora, $ahora, $machine_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCurrentStatus($machine_id) {
        if ($this->hasMachineStateChangesTable()) {
            try {
                $sql = "
                    SELECT estado 
                    FROM machine_state_changes 
                    WHERE machine_id = ? AND fecha_fin IS NULL 
                    ORDER BY fecha_inicio DESC 
                    LIMIT 1
                ";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$machine_id]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($result && !empty($result['estado'])) {
                    return $result['estado'];
                }
            } catch (PDOException $e) {
                // Si falla historial, intentar fallback en tabla machines.
            }
        }

        $stateColumn = $this->getMachineStateColumn();
        if ($stateColumn) {
            try {
                $sqlFallback = "SELECT {$stateColumn} as estado FROM machines WHERE machine_id = ? LIMIT 1";
                $stmtFallback = $this->conn->prepare($sqlFallback);
                $stmtFallback->execute([$machine_id]);
                $resultFallback = $stmtFallback->fetch(PDO::FETCH_ASSOC);
                if (!empty($resultFallback['estado'])) {
                    return $resultFallback['estado'];
                }
            } catch (PDOException $e) {
                // Sin fallback adicional.
            }
        }

        return 'NO PROGRAMADO';
    }

    public function updateStatus($machine_id, $nuevo_estado) {
        // Mapear estados comunes al ENUM de la base de datos sin acentos
        $mapeo_estados = [
            'PRODUCCION' => 'FUNCIONANDO',
            'PRODUCCIÓN' => 'FUNCIONANDO',
            'MANTENIMIENTO' => 'MANTENIMIENTO',
            'MANTENIMIENTO PREVENTIVO' => 'MANTENIMIENTO',
            'MANTENIMIENTO CORRECTIVO' => 'MANTENIMIENTO',
            'NO PROGRAMADO' => 'PARO',
            'PARO' => 'PARO',
            'CALIDAD' => 'CALIDAD',
            'FUNCIONANDO' => 'FUNCIONANDO'
        ];
        
        $estado_insertable = $mapeo_estados[$nuevo_estado] ?? 'NO PROGRAMADO';
        $ahora = date('Y-m-d H:i:s');

        if ($this->ensureMachineStateChangesTable()) {
            try {
                // Cerrar estado anterior
                $sqlCerrar = "
                    UPDATE machine_state_changes 
                    SET fecha_fin = ?,
                        duracion_minutos = TIMESTAMPDIFF(MINUTE, fecha_inicio, ?)
                    WHERE machine_id = ? AND fecha_fin IS NULL
                ";
                $stmtCerrar = $this->conn->prepare($sqlCerrar);
                $stmtCerrar->execute([$ahora, $ahora, $machine_id]);

                // Crear nuevo estado
                $sqlNuevo = "
                    INSERT INTO machine_state_changes 
                    (machine_id, estado, fecha_inicio) 
                    VALUES (?, ?, ?)
                ";
                $stmtNuevo = $this->conn->prepare($sqlNuevo);
                if ($stmtNuevo->execute([$machine_id, $estado_insertable, $ahora])) {
                    return true;
                }
            } catch (PDOException $e) {
                // Fallback a tabla machines.
            }
        }

        $stateColumn = $this->getMachineStateColumn();
        if ($stateColumn) {
            try {
                $sqlFallback = "UPDATE machines SET {$stateColumn} = ? WHERE machine_id = ?";
                $stmtFallback = $this->conn->prepare($sqlFallback);
                return $stmtFallback->execute([$estado_insertable, $machine_id]);
            } catch (PDOException $e) {
                return false;
            }
        }

        return false;
    }
}
