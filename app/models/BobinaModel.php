<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/SerialSequenceModel.php';

class BobinaModel {
    private $conn;
    private $columnCache = [];

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    private function columnExists($table, $column) {
        $cacheKey = $table . '.' . $column;
        if (array_key_exists($cacheKey, $this->columnCache)) {
            return $this->columnCache[$cacheKey];
        }

        try {
            $stmt = $this->conn->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
            $stmt->execute([$column]);
            $exists = (bool)$stmt->fetch(PDO::FETCH_ASSOC);
            $this->columnCache[$cacheKey] = $exists;
            return $exists;
        } catch (Exception $e) {
            $this->columnCache[$cacheKey] = false;
            return false;
        }
    }

    public function getAll($estado = null) {
        $sql = "SELECT b.*, 
                       wo.codigo as orden_codigo, wo.producto, wo.customer_id,
                       o.nombre_operacion,
                       m.nombre as maquina_nombre,
                       c.nombre as cliente_nombre
                FROM bobinas b
                LEFT JOIN work_orders wo ON b.work_order_id = wo.work_order_id
                LEFT JOIN operations o ON b.operation_id = o.operation_id
                LEFT JOIN machines m ON b.machine_id = m.machine_id
                LEFT JOIN customers c ON wo.customer_id = c.customer_id";
        
        if ($estado) {
            $sql .= " WHERE b.estado = ?";
        }
        
        $sql .= " ORDER BY b.fecha_produccion DESC, b.bobina_id DESC";
        
        $stmt = $this->conn->prepare($sql);
        if ($estado) {
            $stmt->execute([$estado]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($bobina_id) {
        $sql = "SELECT b.*, 
                       wo.codigo as orden_codigo, wo.producto, wo.customer_id,
                       o.nombre_operacion,
                       m.nombre as maquina_nombre,
                       c.nombre as cliente_nombre
                FROM bobinas b
                LEFT JOIN work_orders wo ON b.work_order_id = wo.work_order_id
                LEFT JOIN operations o ON b.operation_id = o.operation_id
                LEFT JOIN machines m ON b.machine_id = m.machine_id
                LEFT JOIN customers c ON wo.customer_id = c.customer_id
                WHERE b.bobina_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bobina_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByCodigo($codigo_bobina) {
        $sql = "SELECT b.*, 
                       wo.codigo as orden_codigo, wo.producto, wo.customer_id,
                       m.nombre as maquina_nombre,
                       c.nombre as cliente_nombre
                FROM bobinas b
                LEFT JOIN work_orders wo ON b.work_order_id = wo.work_order_id
                LEFT JOIN machines m ON b.machine_id = m.machine_id
                LEFT JOIN customers c ON wo.customer_id = c.customer_id
                WHERE b.codigo_bobina = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$codigo_bobina]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($codigo_bobina, $work_order_id, $operation_id, $machine_id, 
                          $peso_kg = null, $metraje = null, $ancho_mm = null, $calibre_micras = null,
                          $fecha_produccion = null, $hora_produccion = null, $turno = null, 
                          $operador = null, $calidad = 'A', $ubicacion = null, $observaciones = null) {
        
        if (!$fecha_produccion) $fecha_produccion = date('Y-m-d');
        if (!$hora_produccion) $hora_produccion = date('H:i:s');
        
        // Normalizar valores numéricos: convertir strings vacíos a NULL
        $peso_kg = ($peso_kg === '' || $peso_kg === null) ? null : floatval($peso_kg);
        $metraje = ($metraje === '' || $metraje === null) ? null : floatval($metraje);
        $ancho_mm = ($ancho_mm === '' || $ancho_mm === null) ? null : floatval($ancho_mm);
        $calibre_micras = ($calibre_micras === '' || $calibre_micras === null) ? null : floatval($calibre_micras);
        
        $sql = "INSERT INTO bobinas 
                (codigo_bobina, work_order_id, operation_id, machine_id, peso_kg, metraje, 
                 ancho_mm, calibre_micras, fecha_produccion, hora_produccion, turno, operador, 
                 calidad, ubicacion, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if ($stmt->execute([$codigo_bobina, $work_order_id, $operation_id, $machine_id, $peso_kg, $metraje,
                           $ancho_mm, $calibre_micras, $fecha_produccion, $hora_produccion, $turno, $operador,
                           $calidad, $ubicacion, $observaciones])) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update($bobina_id, $peso_kg, $metraje, $ancho_mm, $calibre_micras, 
                          $calidad, $estado, $ubicacion, $observaciones) {
        // Convertir strings vacíos a NULL para campos numéricos
        $peso_kg = ($peso_kg === '' || $peso_kg === null) ? null : floatval($peso_kg);
        $metraje = ($metraje === '' || $metraje === null) ? null : floatval($metraje);
        $ancho_mm = ($ancho_mm === '' || $ancho_mm === null) ? null : floatval($ancho_mm);
        $calibre_micras = ($calibre_micras === '' || $calibre_micras === null) ? null : floatval($calibre_micras);
        
        $sql = "UPDATE bobinas 
                SET peso_kg = ?, metraje = ?, ancho_mm = ?, calibre_micras = ?, 
                    calidad = ?, estado = ?, ubicacion = ?, observaciones = ?
                WHERE bobina_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$peso_kg, $metraje, $ancho_mm, $calibre_micras, 
                               $calidad, $estado, $ubicacion, $observaciones, $bobina_id]);
    }

    public function consumirEnSellado($bobina_id, $work_order_id, $operation_id = null, 
                                     $metraje_consumido = null, $peso_consumido = null, 
                                     $operador = null, $observaciones = null) {
        // Obtener peso actual de la bobina
        $bobina = $this->getById($bobina_id);
        if (!$bobina) {
            return false;
        }
        
        $peso_actual = floatval($bobina['peso_kg']);
        $peso_a_consumir = floatval($peso_consumido);
        
        // Normalizar valores numéricos para el INSERT
        $metraje_consumido = ($metraje_consumido === '' || $metraje_consumido === null) ? null : floatval($metraje_consumido);
        $peso_consumido = ($peso_consumido === '' || $peso_consumido === null) ? null : floatval($peso_consumido);
        
        // Registrar consumo de bobina en sellado
        $sql = "INSERT INTO bobina_consumption 
                (bobina_id, work_order_id, operation_id, metraje_consumido, peso_consumido, operador, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bobina_id, $work_order_id, $operation_id, $metraje_consumido, $peso_consumido, $operador, $observaciones]);

        // Restar peso consumido del peso de la bobina
        $peso_restante = $peso_actual - $peso_a_consumir;
        
        // Si el peso restante es muy bajo (< 0.5 kg), marcar como CONSUMIDA
        if ($peso_restante < 0.5) {
            $sql = "UPDATE bobinas SET peso_kg = 0, estado = 'CONSUMIDA' WHERE bobina_id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$bobina_id]);
        } else {
            // Si aún tiene peso suficiente, mantener DISPONIBLE y actualizar peso
            $sql = "UPDATE bobinas SET peso_kg = ? WHERE bobina_id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$peso_restante, $bobina_id]);
        }
    }

    public function getMaterialOrigen($bobina_id) {
        // Trazabilidad Backward: Bobina → Costales usados
        $sql = "SELECT rmb.*, 
                       bc.cantidad_consumida as cantidad_kg, 
                       bc.fecha_consumo,
                       s.nombre as nombre_proveedor
                FROM bag_consumption bc
                INNER JOIN raw_material_bags rmb ON bc.bag_id = rmb.bag_id
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                WHERE bc.bobina_id = ?
                ORDER BY bc.fecha_consumo ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bobina_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMaterialOrigenConFallback($bobina_id, $operation_id = null, $work_order_id = null) {
        $material = $this->getMaterialOrigen($bobina_id);
        if (!empty($material)) {
            return $material;
        }

        // Compatibilidad con historicos: algunos consumos antiguos no guardaron bobina_id.
        if (empty($operation_id) && empty($work_order_id)) {
            return [];
        }

        $conditions = ["bc.bobina_id IS NULL"];
        $params = [];

        if (!empty($operation_id)) {
            $conditions[] = "bc.operation_id = ?";
            $params[] = $operation_id;
        }
        if (!empty($work_order_id)) {
            $conditions[] = "bc.work_order_id = ?";
            $params[] = $work_order_id;
        }

        $where = implode(' AND ', $conditions);

        $sql = "SELECT rmb.*, 
                       bc.cantidad_consumida as cantidad_kg, 
                       bc.fecha_consumo,
                       s.nombre as nombre_proveedor
                FROM bag_consumption bc
                INNER JOIN raw_material_bags rmb ON bc.bag_id = rmb.bag_id
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                WHERE {$where}
                ORDER BY bc.fecha_consumo ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getConsumos($bobina_id) {
        // Ver dónde se usó esta bobina (en qué órdenes de sellado)
        $sql = "SELECT bc.*, 
                       wo.codigo as orden_codigo, wo.producto,
                       o.nombre_operacion
                FROM bobina_consumption bc
                LEFT JOIN work_orders wo ON bc.work_order_id = wo.work_order_id
                LEFT JOIN operations o ON bc.operation_id = o.operation_id
                WHERE bc.bobina_id = ?
                ORDER BY bc.fecha_consumo DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bobina_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function generarCodigoBobina($machine_id = null) {
        $serialModel = new SerialSequenceModel();
        return $serialModel->nextCode();
    }

    public function getBobinasDisponibles() {
        // Obtener bobinas disponibles con información de la orden que las generó (incluyendo medida)
        $sql = "SELECT 
                    b.bobina_id,
                    b.codigo_bobina,
                    b.peso_kg,
                    b.metraje,
                    b.ancho_mm,
                    b.calibre_micras,
                    b.estado,
                    b.calidad,
                    wo.medida,
                    wo.producto,
                    wo.codigo AS orden_codigo
                FROM bobinas b
                LEFT JOIN work_orders wo ON b.work_order_id = wo.work_order_id
                WHERE b.estado = 'DISPONIBLE' 
                  AND b.peso_kg > 0
                ORDER BY b.fecha_produccion DESC, b.bobina_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTrazabilidadCompleta($codigo_bobina) {
        // Obtener información completa de trazabilidad de una bobina
        $columnaConsumo = null;
        if ($this->columnExists('bobina_consumption', 'peso_consumido')) {
            $columnaConsumo = 'peso_consumido';
        } elseif ($this->columnExists('bobina_consumption', 'cantidad_consumida')) {
            $columnaConsumo = 'cantidad_consumida';
        } elseif ($this->columnExists('bobina_consumption', 'metraje_consumido')) {
            $columnaConsumo = 'metraje_consumido';
        }

        $totalConsumidoExpr = $columnaConsumo
            ? "(SELECT SUM({$columnaConsumo}) FROM bobina_consumption WHERE bobina_id = b.bobina_id)"
            : "0";

        $sql = "SELECT 
                    b.*,
                    wo.codigo as orden_codigo,
                    wo.producto,
                    wo.medida,
                    wo.customer_id,
                    COALESCE(wo.fecha_creacion, NOW()) as orden_fecha,
                    wo.fecha_produccion,
                    wo.fecha_entrega,
                    o.nombre_operacion,
                    o.status as operacion_status,
                    m.nombre as maquina_nombre,
                    m.serie as maquina_serie,
                    m.modelo as maquina_modelo,
                    c.nombre as cliente_nombre,
                    wc.nombre as centro_trabajo,
                    -- Información de bag_codes (especificaciones del producto)
                    bc.codigo AS codigo_bolsa,
                    bc.descripcion AS bag_descripcion,
                    bc.tipo_bolsa,
                    bc.medida AS bag_medida,
                    bc.ancho,
                    bc.largo,
                    bc.calibre,
                    bc.espesor,
                    bc.tipo_material,
                    bc.tipo_uso,
                    bc.peso_kg AS bag_peso_kg,
                    bc.peso_unitario_g,
                    bc.aditivos AS bag_aditivos,
                    bc.porcentaje_aditivo,
                    bc.color,
                    bc.porcentaje_color,
                    bc.unidad_medida,
                    bc.cantidad AS piezas_por_paquete,
                    -- Materia prima consumida (costales usados para crear esta bobina)
                    GROUP_CONCAT(DISTINCT CONCAT(rmb.serial, ' (', bagc.cantidad_consumida, ' kg)') SEPARATOR ', ') as materiaprima_usada,
                    -- Información de consumo de esta bobina en sellado
                    (SELECT COUNT(*) FROM bobina_consumption WHERE bobina_id = b.bobina_id) as veces_usada,
                    {$totalConsumidoExpr} as total_consumido_kg
                FROM bobinas b
                LEFT JOIN work_orders wo ON b.work_order_id = wo.work_order_id
                LEFT JOIN operations o ON b.operation_id = o.operation_id
                LEFT JOIN machines m ON b.machine_id = m.machine_id
                LEFT JOIN customers c ON wo.customer_id = c.customer_id
                LEFT JOIN work_centers wc ON o.work_center_id = wc.work_center_id
                LEFT JOIN bag_codes bc ON wo.bag_code_id = bc.bag_code_id
                LEFT JOIN bag_consumption bagc ON bagc.bobina_id = b.bobina_id
                LEFT JOIN raw_material_bags rmb ON bagc.bag_id = rmb.bag_id
                WHERE b.codigo_bobina = ?
                GROUP BY b.bobina_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$codigo_bobina]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
