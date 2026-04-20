<?php
require_once __DIR__ . '/../config/database.php';

class AuditLogModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function registrarCambio($tabla, $registro_id, $tipo_evento, $descripcion = null, $cambios = null) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $usuarioSesion = trim((string)($_SESSION['user_name'] ?? $_SESSION['usuario'] ?? ''));
        if ($usuarioSesion === '' && !empty($_SESSION['user_id'])) {
            $usuarioSesion = 'USER_ID:' . (string)$_SESSION['user_id'];
        }
        $usuario = $usuarioSesion !== '' ? $usuarioSesion : 'SISTEMA';
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;

        $fechaEvento = date('Y-m-d H:i:s');

        $sql = "INSERT INTO audit_log (tabla_afectada, registro_id, tipo_evento, usuario, descripcion, cambios, ip_address, fecha_evento)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $cambios_json = $cambios ? json_encode($cambios) : null;
        
        return $stmt->execute([
            $tabla,
            $registro_id,
            $tipo_evento,
            $usuario,
            $descripcion,
            $cambios_json,
            $ip,
            $fechaEvento
        ]);
    }

    public function obtenerHistorial($tabla = null, $registro_id = null, $tipo_evento = null, $limit = 100) {
        $sql = "SELECT * FROM audit_log WHERE 1=1";
        $params = [];

        if ($tabla) {
            $sql .= " AND tabla_afectada = ?";
            $params[] = $tabla;
        }

        if ($registro_id) {
            $sql .= " AND registro_id = ?";
            $params[] = $registro_id;
        }

        if ($tipo_evento) {
            $sql .= " AND tipo_evento = ?";
            $params[] = $tipo_evento;
        }

        $limit = max(1, (int)$limit);
        $sql .= " ORDER BY fecha_evento DESC LIMIT " . $limit;

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerHistorialOrden($work_order_id) {
        return $this->obtenerHistorial('work_orders', $work_order_id, null, 50);
    }

    public function obtenerBitacoraCriticaPorOrden($work_order_id, $limit = 150) {
        $eventos = [];

        $sqlOrden = "SELECT * FROM audit_log
                     WHERE tabla_afectada = 'work_orders' AND registro_id = ?";
        $stmtOrden = $this->conn->prepare($sqlOrden);
        $stmtOrden->execute([$work_order_id]);
        $eventos = array_merge($eventos, $stmtOrden->fetchAll(PDO::FETCH_ASSOC));

        $sqlMezcla = "SELECT * FROM audit_log
                      WHERE tabla_afectada = 'production_mix' AND registro_id = ?";
        $stmtMezcla = $this->conn->prepare($sqlMezcla);
        $stmtMezcla->execute([$work_order_id]);
        $eventos = array_merge($eventos, $stmtMezcla->fetchAll(PDO::FETCH_ASSOC));

        $sqlCostales = "SELECT al.*
                        FROM audit_log al
                        WHERE al.tabla_afectada = 'raw_material_bags'
                          AND al.registro_id IN (
                              SELECT DISTINCT bc.bag_id
                              FROM bag_consumption bc
                              WHERE bc.work_order_id = ?

                              UNION

                              SELECT DISTINCT pm.bag_id
                              FROM production_mix pm
                              INNER JOIN operation_outputs oo ON oo.operation_output_id = pm.operation_output_id
                              INNER JOIN operations o ON o.operation_id = oo.operation_id
                              WHERE o.work_order_id = ?
                          )";
        $stmtCostales = $this->conn->prepare($sqlCostales);
        $stmtCostales->execute([$work_order_id, $work_order_id]);
        $eventos = array_merge($eventos, $stmtCostales->fetchAll(PDO::FETCH_ASSOC));

        usort($eventos, function($a, $b) {
            return strtotime($b['fecha_evento']) <=> strtotime($a['fecha_evento']);
        });

        return array_slice($eventos, 0, (int)$limit);
    }
}
?>
