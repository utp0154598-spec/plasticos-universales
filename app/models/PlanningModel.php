<?php
require_once __DIR__ . '/../config/database.php';

class PlanningModel {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function crearPlaneacion($codigo, $producto, $cantidad, $prioridad, $procesos) {

        // 1️⃣ Crear orden de trabajo
        $sql = "INSERT INTO work_orders
                (codigo, producto, cantidad_planeada, prioridad, fecha_produccion, hora_creacion)
                VALUES (?, ?, ?, ?, CURDATE(), CURTIME())";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $codigo, $producto, $cantidad, $prioridad
            ]);

            $work_order_id = $this->conn->lastInsertId();

            // 2️⃣ Mapa de procesos - Solo Extrusión (1) y Sellado (2)
            $mapa = [
                'EXTRUSION' => ['Extrusión', 10, 1],
                'SELLADO'   => ['Sellado', 20, 2]
            ];

            $primera = true;

            foreach ($procesos as $p) {
                if (!isset($mapa[$p])) {
                    throw new Exception("Proceso inválido: $p");
                }

                $op = $mapa[$p];
                $status = $primera ? 'PENDIENTE' : 'BLOQUEADA';

                $sqlOp = "INSERT INTO operations
                          (work_order_id, work_center_id, nombre_operacion, secuencia, status)
                          VALUES (?, ?, ?, ?, ?)";

                $stmtOp = $this->conn->prepare($sqlOp);
                $stmtOp->execute([
                    $work_order_id,
                    $op[2],
                    $op[0],
                    $op[1],
                    $status
                ]);

                $primera = false;
            }

            return $work_order_id;
        } catch (Exception $e) {
            throw new Exception("Error al crear planeación: " . $e->getMessage());
        }
    }
}
