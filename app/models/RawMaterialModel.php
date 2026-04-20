<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/SerialSequenceModel.php';

class RawMaterialModel {
    private $conn;
    private $thresholdTableReady = false;
    private $transformationTablesReady = false;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll($estado = null) {
        $sql = "SELECT rmb.*, s.nombre as proveedor_nombre 
                FROM raw_material_bags rmb 
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id";
        
        if ($estado) {
            $sql .= " WHERE rmb.estado = ?";
        }
        
        $sql .= " ORDER BY rmb.fecha_recepcion DESC, rmb.bag_id DESC";
        
        $stmt = $this->conn->prepare($sql);
        if ($estado) {
            $stmt->execute([$estado]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($bag_id) {
        $sql = "SELECT rmb.*, s.nombre as proveedor_nombre, s.codigo as proveedor_codigo
                FROM raw_material_bags rmb 
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                WHERE rmb.bag_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bag_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByCodigo($codigo_master) {
        // Mantener por compatibilidad, pero usar serial
        return $this->getBySerial($codigo_master);
    }

    public function getBySerial($serial) {
        $sql = "SELECT rmb.*, s.nombre as proveedor_nombre
                FROM raw_material_bags rmb 
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                WHERE rmb.serial = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$serial]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($serial, $supplier_id, $lote_proveedor, $tipo_material, $descripcion, 
                          $peso_inicial, $fecha_recepcion, $fecha_vencimiento = null, $ubicacion = null, $observaciones = null) {
        // Convertir cadenas vacías a NULL para campos de fecha
        $fecha_vencimiento = empty($fecha_vencimiento) ? null : $fecha_vencimiento;
        
        // Normalizar valores numéricos: convertir strings vacíos a NULL
        $peso_inicial = ($peso_inicial === '' || $peso_inicial === null) ? null : floatval($peso_inicial);
        
        // codigo_master es igual al serial (ambos son identificadores únicos del costal)
        $codigo_master = $serial;
        
        $sql = "INSERT INTO raw_material_bags 
                (serial, codigo_master, supplier_id, lote_proveedor, tipo_material, descripcion, 
                 peso_inicial, peso_disponible, fecha_recepcion, fecha_vencimiento, ubicacion, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if ($stmt->execute([$serial, $codigo_master, $supplier_id, $lote_proveedor, $tipo_material, $descripcion, 
                           $peso_inicial, $peso_inicial, $fecha_recepcion, $fecha_vencimiento, $ubicacion, $observaciones])) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function update($bag_id, $supplier_id, $lote_proveedor, $tipo_material, $descripcion, 
                          $peso_inicial, $peso_disponible, $fecha_recepcion, $fecha_vencimiento, $ubicacion, $estado, $observaciones) {
        // Convertir cadenas vacías a NULL para campos de fecha
        $fecha_vencimiento = empty($fecha_vencimiento) ? null : $fecha_vencimiento;
        
        // Normalizar valores numéricos: convertir strings vacíos a NULL
        $peso_inicial = ($peso_inicial === '' || $peso_inicial === null) ? null : floatval($peso_inicial);
        $peso_disponible = ($peso_disponible === '' || $peso_disponible === null) ? null : floatval($peso_disponible);
        
        $sql = "UPDATE raw_material_bags 
                SET supplier_id = ?, lote_proveedor = ?, tipo_material = ?, descripcion = ?, 
                    peso_inicial = ?, peso_disponible = ?, fecha_recepcion = ?, fecha_vencimiento = ?, 
                    ubicacion = ?, estado = ?, observaciones = ?
                WHERE bag_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$supplier_id, $lote_proveedor, $tipo_material, $descripcion, 
                               $peso_inicial, $peso_disponible, $fecha_recepcion, $fecha_vencimiento, 
                               $ubicacion, $estado, $observaciones, $bag_id]);
    }

    public function tieneConsumos($bag_id) {
        $sql = "SELECT COUNT(*) FROM bag_consumption WHERE bag_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bag_id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function deleteById($bag_id) {
        $sql = "DELETE FROM raw_material_bags WHERE bag_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$bag_id]);
    }

    public function getAllActivos() {
        // Obtener costales con stock y estados activos (tolerante a variaciones de estado)
        $sql = "SELECT rmb.*, s.nombre as proveedor_nombre 
                FROM raw_material_bags rmb 
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                                WHERE COALESCE(rmb.peso_disponible, 0) > 0
                                    AND (
                                            UPPER(TRIM(COALESCE(rmb.estado, ''))) IN ('DISPONIBLE', 'EN_USO', 'EN USO', 'ACTIVO', 'NUEVO')
                                            OR COALESCE(TRIM(rmb.estado), '') = ''
                                    )
                ORDER BY rmb.fecha_recepcion DESC, rmb.bag_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllConFiltros($estado_filtro = 'activos', $busqueda = null, $tipo_material = null, $proveedor_id = null) {
        $sql = "SELECT rmb.*, s.nombre as proveedor_nombre 
                FROM raw_material_bags rmb 
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                WHERE 1=1";
        
        $params = [];
        
        // Filtro por estado
        if ($estado_filtro === 'agotados') {
            $sql .= " AND (UPPER(TRIM(COALESCE(rmb.estado, ''))) = 'AGOTADO' OR COALESCE(rmb.peso_disponible, 0) <= 0)";
        } elseif ($estado_filtro === 'activos') {
            $sql .= " AND COALESCE(rmb.peso_disponible, 0) > 0
                      AND (
                          UPPER(TRIM(COALESCE(rmb.estado, ''))) IN ('DISPONIBLE', 'EN_USO', 'EN USO', 'ACTIVO', 'NUEVO')
                          OR COALESCE(TRIM(rmb.estado), '') = ''
                      )";
        }
        // Si es 'todos', no agregar filtro de estado
        
        // Filtro por búsqueda de serial
        if ($busqueda && trim($busqueda) !== '') {
            $sql .= " AND rmb.serial LIKE ?";
            $params[] = "%$busqueda%";
        }
        
        // Filtro por tipo de material
        if ($tipo_material && trim($tipo_material) !== '') {
            $sql .= " AND rmb.tipo_material = ?";
            $params[] = $tipo_material;
        }
        
        // Filtro por proveedor
        if ($proveedor_id && trim($proveedor_id) !== '') {
            $sql .= " AND rmb.supplier_id = ?";
            $params[] = $proveedor_id;
        }
        
        $sql .= " ORDER BY rmb.fecha_recepcion DESC, rmb.bag_id DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTiposMaterialDisponibles($soloConStock = false) {
        $sql = "SELECT DISTINCT TRIM(tipo_material) AS tipo_material
                FROM raw_material_bags
                WHERE COALESCE(TRIM(tipo_material), '') <> ''";

        if ($soloConStock) {
            $sql .= " AND COALESCE(peso_disponible, 0) > 0";
        }

        $sql .= " ORDER BY tipo_material ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);

        return array_values(array_filter(array_map(function ($v) {
            $tipo = strtoupper(trim((string)$v));
            if ($tipo === 'OTRO' || $tipo === 'OTROS') {
                return '';
            }
            return $tipo;
        }, $rows), function ($v) {
            return $v !== '';
        }));
    }

    public function getStockResumenPorTipo(array $tipos = ['BAJA', 'LINEAL', 'ALTA', 'ADITIVO']) {
        if (empty($tipos)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($tipos), '?'));
        $sql = "SELECT 
                    tipo_material,
                    COUNT(*) AS total_costales,
                    SUM(CASE WHEN COALESCE(peso_disponible, 0) > 0 THEN 1 ELSE 0 END) AS costales_con_stock,
                    SUM(COALESCE(peso_disponible, 0)) AS kg_disponibles
                FROM raw_material_bags
                WHERE tipo_material IN ($placeholders)
                GROUP BY tipo_material";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($tipos);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $resumen = [];
        foreach ($tipos as $tipo) {
            $resumen[$tipo] = [
                'tipo_material' => $tipo,
                'total_costales' => 0,
                'costales_con_stock' => 0,
                'kg_disponibles' => 0.0,
            ];
        }

        foreach ($rows as $row) {
            $tipo = $row['tipo_material'];
            $resumen[$tipo] = [
                'tipo_material' => $tipo,
                'total_costales' => (int)($row['total_costales'] ?? 0),
                'costales_con_stock' => (int)($row['costales_con_stock'] ?? 0),
                'kg_disponibles' => (float)($row['kg_disponibles'] ?? 0),
            ];
        }

        return $resumen;
    }

    private function ensureThresholdTable() {
        if ($this->thresholdTableReady) {
            return;
        }

        $sql = "CREATE TABLE IF NOT EXISTS raw_material_thresholds (
                    tipo_material VARCHAR(100) NOT NULL,
                    umbral_kg DECIMAL(10,2) NOT NULL DEFAULT 100.00,
                    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (tipo_material)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->conn->exec($sql);
        $this->thresholdTableReady = true;
    }

    public function getUmbralesPorTipo(array $tipos, $default = 100.0) {
        $umbralDefault = max(0.0, (float)$default);
        if (empty($tipos)) {
            return [];
        }

        $this->ensureThresholdTable();

        $tiposNormalizados = array_values(array_unique(array_filter(array_map(function ($t) {
            return strtoupper(trim((string)$t));
        }, $tipos), function ($t) {
            return $t !== '';
        })));

        if (empty($tiposNormalizados)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($tiposNormalizados), '?'));
        $sql = "SELECT tipo_material, umbral_kg
                FROM raw_material_thresholds
                WHERE tipo_material IN ($placeholders)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($tiposNormalizados);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $map = [];
        foreach ($tiposNormalizados as $tipo) {
            $map[$tipo] = $umbralDefault;
        }

        foreach ($rows as $row) {
            $tipo = strtoupper(trim((string)($row['tipo_material'] ?? '')));
            if ($tipo === '') {
                continue;
            }
            $map[$tipo] = max(0.0, (float)($row['umbral_kg'] ?? $umbralDefault));
        }

        return $map;
    }

    public function guardarUmbralTipo($tipo_material, $umbral_kg) {
        $tipo = strtoupper(trim((string)$tipo_material));
        if ($tipo === '') {
            return false;
        }

        $umbral = max(0.0, (float)$umbral_kg);
        $this->ensureThresholdTable();

        $sql = "INSERT INTO raw_material_thresholds (tipo_material, umbral_kg)
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE umbral_kg = VALUES(umbral_kg), updated_at = CURRENT_TIMESTAMP";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$tipo, $umbral]);
    }

    public function consumir($bag_id, $cantidad_consumida, $bobina_id = null, $work_order_id = null, 
                            $operation_id = null, $operador = null, $observaciones = null) {
        // Registrar consumo
        $sql = "INSERT INTO bag_consumption 
                (bag_id, bobina_id, work_order_id, operation_id, cantidad_consumida, operador, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bag_id, $bobina_id, $work_order_id, $operation_id, $cantidad_consumida, $operador, $observaciones]);

        // Actualizar peso disponible y cambiar estado a AGOTADO si se acaba
        $sql = "UPDATE raw_material_bags 
                SET peso_disponible = peso_disponible - ?,
                    estado = CASE 
                        WHEN (peso_disponible - ?) <= 0 THEN 'AGOTADO'
                        ELSE 'EN_USO'
                    END
                WHERE bag_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$cantidad_consumida, $cantidad_consumida, $bag_id]);
    }

    public function getConsumos($bag_id) {
        $sql = "SELECT bc.*, 
                       bo.codigo_bobina,
                       wo.codigo as orden_codigo,
                       o.nombre_operacion
                FROM bag_consumption bc
                LEFT JOIN bobinas bo ON bc.bobina_id = bo.bobina_id
                LEFT JOIN work_orders wo ON bc.work_order_id = wo.work_order_id
                LEFT JOIN operations o ON bc.operation_id = o.operation_id
                WHERE bc.bag_id = ?
                ORDER BY bc.fecha_consumo DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bag_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTrazabilidadForward($bag_id) {
        // Forward: Costal → En qué órdenes/bobinas se usó
        $sql = "SELECT bc.*, 
                       bo.codigo_bobina, bo.peso_kg, bo.metraje,
                       wo.codigo as orden_codigo, wo.producto,
                       o.nombre_operacion,
                       m.nombre as maquina_nombre
                FROM bag_consumption bc
                LEFT JOIN bobinas bo ON bc.bobina_id = bo.bobina_id
                LEFT JOIN work_orders wo ON bc.work_order_id = wo.work_order_id
                LEFT JOIN operations o ON bc.operation_id = o.operation_id
                LEFT JOIN machines m ON bo.machine_id = m.machine_id
                WHERE bc.bag_id = ?
                ORDER BY bc.fecha_consumo DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bag_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTrazabilidadBobinas($bag_id) {
        // Todas las bobinas creadas a partir de este costal
        $sql = "
            SELECT DISTINCT
                bo.bobina_id,
                bo.codigo_bobina,
                bo.peso_kg,
                bo.metraje,
                bo.ancho_mm,
                bo.calibre_micras,
                bo.fecha_produccion,
                bo.hora_produccion,
                bo.turno,
                bo.operador,
                bo.estado,
                bo.calidad,
                wo.codigo as orden_codigo,
                wo.producto,
                m.nombre as maquina_extrusion,
                COUNT(DISTINCT bc2.consumption_id) as usos_en_sellado
            FROM bag_consumption bc
            INNER JOIN bobinas bo ON bc.bobina_id = bo.bobina_id
            LEFT JOIN work_orders wo ON bo.work_order_id = wo.work_order_id
            LEFT JOIN machines m ON bo.machine_id = m.machine_id
            LEFT JOIN bobina_consumption bc2 ON bo.bobina_id = bc2.bobina_id
            WHERE bc.bag_id = ?
            GROUP BY bo.bobina_id
            ORDER BY bo.fecha_produccion DESC
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bag_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function generarCodigoMaster() {
        // Mantener por compatibilidad
        return $this->generarSerial();
    }

    public function generarSerial() {
        $serialModel = new SerialSequenceModel();
        return $serialModel->nextCode();
    }

    public function getConsumoPorCostal() {
        // Dashboard: Muestra consumo total de cada costal
        $sql = "
            SELECT 
                rmb.bag_id,
                rmb.serial,
                rmb.peso_inicial,
                rmb.peso_disponible,
                ROUND(rmb.peso_inicial - rmb.peso_disponible, 2) as peso_consumido,
                ROUND((rmb.peso_inicial - rmb.peso_disponible) / rmb.peso_inicial * 100, 1) as porcentaje_uso,
                COUNT(DISTINCT bc.consumption_id) as total_consumos,
                rmb.estado,
                rmb.tipo_material,
                s.nombre as proveedor,
                rmb.fecha_recepcion,
                (SELECT GROUP_CONCAT(DISTINCT DATE(bc2.fecha_consumo)) 
                 FROM bag_consumption bc2 
                 WHERE bc2.bag_id = rmb.bag_id 
                 LIMIT 3) as fechas_consumo
            FROM raw_material_bags rmb
            LEFT JOIN bag_consumption bc ON rmb.bag_id = bc.bag_id
            LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
            GROUP BY rmb.bag_id
            ORDER BY rmb.peso_disponible ASC, rmb.fecha_recepcion DESC
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetalleConsumosCostal($bag_id) {
        // Detalle línea por línea: cada que se consumió del costal
        $sql = "
            SELECT 
                bc.consumption_id,
                bc.fecha_consumo,
                bc.cantidad_consumida,
                bc.operador,
                o.nombre_operacion,
                o.operation_id,
                m.nombre as maquina,
                m.work_center_id,
                wc.nombre as centro_trabajo,
                bo.codigo_bobina,
                wo.codigo as orden_codigo,
                wo.producto as orden_producto,
                bc.observaciones
            FROM bag_consumption bc
            LEFT JOIN operations o ON bc.operation_id = o.operation_id
            LEFT JOIN machines m ON o.machine_id = m.machine_id
            LEFT JOIN work_centers wc ON m.work_center_id = wc.work_center_id
            LEFT JOIN bobinas bo ON bc.bobina_id = bo.bobina_id
            LEFT JOIN work_orders wo ON bc.work_order_id = wo.work_order_id
            WHERE bc.bag_id = ?
            ORDER BY bc.fecha_consumo DESC
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$bag_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCostalesDisponibles() {
        // Obtener todos los costales para visualización en panel
        // (incluye agotados para que aparezcan en filtros)
        $sql = "
            SELECT 
                rmb.bag_id,
                rmb.serial,
                rmb.tipo_material,
                rmb.descripcion,
                rmb.peso_inicial,
                rmb.peso_disponible,
                rmb.estado,
                s.nombre as proveedor
            FROM raw_material_bags rmb
            LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
            ORDER BY (rmb.peso_disponible > 0) DESC, rmb.fecha_recepcion DESC, rmb.serial ASC
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCostalesActivosPorTipo($tipo_material, $exclude_bag_id = null) {
        $sql = "SELECT rmb.*, s.nombre as proveedor_nombre
                FROM raw_material_bags rmb
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                WHERE COALESCE(rmb.peso_disponible, 0) > 0
                  AND UPPER(TRIM(COALESCE(rmb.tipo_material, ''))) = ?";
        $params = [strtoupper(trim((string)$tipo_material))];

        if (!empty($exclude_bag_id)) {
            $sql .= " AND rmb.bag_id <> ?";
            $params[] = (int)$exclude_bag_id;
        }

        $sql .= " ORDER BY rmb.fecha_recepcion DESC, rmb.bag_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function particionarCostal($bag_id, array $pesosHijos, $motivo = null) {
        $this->ensureTransformationTables();

        $pesos = [];
        foreach ($pesosHijos as $peso) {
            $valor = (float)$peso;
            if ($valor > 0) {
                $pesos[] = round($valor, 3);
            }
        }

        if (count($pesos) === 0) {
            throw new RuntimeException('Debes indicar al menos un peso válido para los seriales hijos.');
        }

        $this->conn->beginTransaction();
        try {
            $stmtParent = $this->conn->prepare("SELECT * FROM raw_material_bags WHERE bag_id = ? FOR UPDATE");
            $stmtParent->execute([(int)$bag_id]);
            $parent = $stmtParent->fetch(PDO::FETCH_ASSOC);

            if (!$parent) {
                throw new RuntimeException('No se encontró el serial padre a particionar.');
            }

            $pesoDisponible = (float)($parent['peso_disponible'] ?? 0);
            $totalParticion = array_sum($pesos);

            if ($totalParticion > $pesoDisponible + 0.0001) {
                throw new RuntimeException('No hay suficiente cantidad disponible para la partición solicitada.');
            }

            $usuario = $this->resolveSessionUser();
            $descripcionEvento = 'Partición de serial ' . ($parent['serial'] ?? ('ID ' . $parent['bag_id'])) . '. Motivo: ' . (trim((string)$motivo) !== '' ? trim((string)$motivo) : 'Sin motivo');
            $stmtEvent = $this->conn->prepare("INSERT INTO raw_material_transform_events (event_type, tipo_material, descripcion, created_by) VALUES ('SPLIT', ?, ?, ?)");
            $stmtEvent->execute([$parent['tipo_material'] ?? null, $descripcionEvento, $usuario]);
            $eventId = (int)$this->conn->lastInsertId();

            $stmtCreate = $this->conn->prepare(
                "INSERT INTO raw_material_bags
                    (serial, codigo_master, supplier_id, lote_proveedor, tipo_material, descripcion, peso_inicial, peso_disponible, fecha_recepcion, fecha_vencimiento, ubicacion, estado, observaciones)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmtLine = $this->conn->prepare(
                "INSERT INTO raw_material_transform_lines (transform_event_id, source_bag_id, target_bag_id, cantidad_kg)
                 VALUES (?, ?, ?, ?)"
            );

            $children = [];
            foreach ($pesos as $pesoHijo) {
                $nuevoSerial = $this->generarSerial();
                $descBase = trim((string)($parent['descripcion'] ?? ''));
                $descHijo = $descBase !== ''
                    ? ($descBase . ' | Hijo de ' . ($parent['serial'] ?? 'N/A'))
                    : ('Hijo de serial ' . ($parent['serial'] ?? 'N/A'));

                $stmtCreate->execute([
                    $nuevoSerial,
                    $nuevoSerial,
                    $parent['supplier_id'] ?? null,
                    $parent['lote_proveedor'] ?? null,
                    $parent['tipo_material'] ?? null,
                    $descHijo,
                    $pesoHijo,
                    $pesoHijo,
                    date('Y-m-d'),
                    $parent['fecha_vencimiento'] ?? null,
                    $parent['ubicacion'] ?? null,
                    'DISPONIBLE',
                    'Serial hijo generado por partición desde ' . ($parent['serial'] ?? 'N/A'),
                ]);

                $childId = (int)$this->conn->lastInsertId();
                $stmtLine->execute([$eventId, (int)$parent['bag_id'], $childId, $pesoHijo]);

                $children[] = [
                    'bag_id' => $childId,
                    'serial' => $nuevoSerial,
                    'peso' => $pesoHijo,
                ];
            }

            $stmtUpdateParent = $this->conn->prepare(
                "UPDATE raw_material_bags
                 SET peso_disponible = peso_disponible - ?,
                     estado = CASE
                        WHEN (peso_disponible - ?) <= 0 THEN 'AGOTADO'
                        ELSE 'EN_USO'
                     END
                 WHERE bag_id = ?"
            );
            $stmtUpdateParent->execute([$totalParticion, $totalParticion, (int)$parent['bag_id']]);

            $this->conn->commit();

            return [
                'event_id' => $eventId,
                'parent_bag_id' => (int)$parent['bag_id'],
                'parent_serial' => $parent['serial'] ?? null,
                'children' => $children,
                'total_particionado' => $totalParticion,
            ];
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function unirCostales(array $sourceBagIds, $motivo = null, $targetBagId = null) {
        $this->ensureTransformationTables();

        $sourceIds = array_values(array_unique(array_filter(array_map('intval', $sourceBagIds), function ($id) {
            return $id > 0;
        })));

        if (count($sourceIds) < 2) {
            throw new RuntimeException('Para unir seriales debes seleccionar al menos 2 costales.');
        }

        $this->conn->beginTransaction();
        try {
            $placeholders = implode(',', array_fill(0, count($sourceIds), '?'));
            $sqlSources = "SELECT * FROM raw_material_bags WHERE bag_id IN ($placeholders) FOR UPDATE";
            $stmtSources = $this->conn->prepare($sqlSources);
            $stmtSources->execute($sourceIds);
            $sources = $stmtSources->fetchAll(PDO::FETCH_ASSOC);

            if (count($sources) !== count($sourceIds)) {
                throw new RuntimeException('Uno o más seriales seleccionados no existen.');
            }

            $tipoBase = strtoupper(trim((string)($sources[0]['tipo_material'] ?? '')));
            $pesoTotal = 0.0;
            foreach ($sources as $src) {
                $tipoSrc = strtoupper(trim((string)($src['tipo_material'] ?? '')));
                if ($tipoSrc !== $tipoBase) {
                    throw new RuntimeException('Solo se pueden unir seriales del mismo tipo de material.');
                }
                $disponible = (float)($src['peso_disponible'] ?? 0);
                if ($disponible <= 0) {
                    throw new RuntimeException('Uno de los seriales seleccionados no tiene cantidad disponible para unir.');
                }
                $pesoTotal += $disponible;
            }

            $base = $sources[0];
            $usuario = $this->resolveSessionUser();

            $targetBagId = (int)$targetBagId;
            if ($targetBagId <= 0) {
                $targetBagId = (int)$base['bag_id'];
            }

            $target = null;
            foreach ($sources as $src) {
                if ((int)$src['bag_id'] === $targetBagId) {
                    $target = $src;
                    break;
                }
            }
            if (!$target) {
                throw new RuntimeException('El serial destino debe estar dentro de los seriales seleccionados.');
            }

            $serialesOrigen = array_map(function ($row) {
                return (string)($row['serial'] ?? ('ID:' . $row['bag_id']));
            }, $sources);

            $descripcionEvento = 'Unión de seriales en destino ' . ($target['serial'] ?? ('ID:' . $targetBagId)) . ': ' . implode(', ', $serialesOrigen) . '. Motivo: ' . (trim((string)$motivo) !== '' ? trim((string)$motivo) : 'Sin motivo');
            $stmtEvent = $this->conn->prepare("INSERT INTO raw_material_transform_events (event_type, tipo_material, descripcion, created_by) VALUES ('MERGE', ?, ?, ?)");
            $stmtEvent->execute([$tipoBase, $descripcionEvento, $usuario]);
            $eventId = (int)$this->conn->lastInsertId();

            $stmtLine = $this->conn->prepare(
                "INSERT INTO raw_material_transform_lines (transform_event_id, source_bag_id, target_bag_id, cantidad_kg)
                 VALUES (?, ?, ?, ?)"
            );
            $stmtConsumeSource = $this->conn->prepare(
                "UPDATE raw_material_bags
                 SET peso_disponible = 0,
                     estado = 'AGOTADO'
                 WHERE bag_id = ?"
            );

            $stmtUpdateTarget = $this->conn->prepare(
                "UPDATE raw_material_bags
                 SET peso_disponible = peso_disponible + ?,
                     peso_inicial = COALESCE(peso_inicial, 0) + ?,
                     estado = 'EN_USO'
                 WHERE bag_id = ?"
            );

            $totalTransferido = 0.0;

            foreach ($sources as $src) {
                if ((int)$src['bag_id'] === $targetBagId) {
                    continue;
                }
                $cantidad = (float)($src['peso_disponible'] ?? 0);
                $stmtLine->execute([$eventId, (int)$src['bag_id'], $targetBagId, $cantidad]);
                $stmtConsumeSource->execute([(int)$src['bag_id']]);
                $totalTransferido += $cantidad;
            }

            if ($totalTransferido <= 0) {
                throw new RuntimeException('No hay cantidades disponibles para transferir al serial destino.');
            }

            $stmtUpdateTarget->execute([$totalTransferido, $totalTransferido, $targetBagId]);

            $this->conn->commit();

            return [
                'event_id' => $eventId,
                'target_bag_id' => $targetBagId,
                'target_serial' => $target['serial'] ?? null,
                'total_unido' => $totalTransferido,
            ];
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function getTransformacionesOrigen($bag_id) {
        try {
            $this->ensureTransformationTables();

            $sql = "SELECT rtl.cantidad_kg,
                           rte.event_type,
                           rte.descripcion,
                           rte.created_by,
                           rte.created_at,
                           src.bag_id as source_bag_id,
                           src.serial as source_serial,
                           src.tipo_material as source_tipo_material
                    FROM raw_material_transform_lines rtl
                    INNER JOIN raw_material_transform_events rte ON rte.transform_event_id = rtl.transform_event_id
                    INNER JOIN raw_material_bags src ON src.bag_id = rtl.source_bag_id
                    WHERE rtl.target_bag_id = ?
                    ORDER BY rte.created_at DESC, rtl.line_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([(int)$bag_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }

    public function getTransformacionesDerivadas($bag_id) {
        try {
            $this->ensureTransformationTables();

            $sql = "SELECT rtl.cantidad_kg,
                           rte.event_type,
                           rte.descripcion,
                           rte.created_by,
                           rte.created_at,
                           dst.bag_id as target_bag_id,
                           dst.serial as target_serial,
                           dst.tipo_material as target_tipo_material
                    FROM raw_material_transform_lines rtl
                    INNER JOIN raw_material_transform_events rte ON rte.transform_event_id = rtl.transform_event_id
                    INNER JOIN raw_material_bags dst ON dst.bag_id = rtl.target_bag_id
                    WHERE rtl.source_bag_id = ?
                    ORDER BY rte.created_at DESC, rtl.line_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([(int)$bag_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }

    public function getCadenaTransformaciones($bag_id, $maxDepth = 10) {
        $bag_id = (int)$bag_id;
        $maxDepth = max(1, (int)$maxDepth);

        $ancestros = [];
        $descendientes = [];

        // Recorrido hacia atras: quienes originaron este serial.
        $visitadosAtras = [$bag_id => true];
        $fronteraAtras = [$bag_id];

        for ($nivel = 1; $nivel <= $maxDepth && !empty($fronteraAtras); $nivel++) {
            $siguiente = [];
            foreach ($fronteraAtras as $actual) {
                $rows = $this->getTransformacionesOrigen($actual);
                foreach ($rows as $row) {
                    $sourceId = (int)($row['source_bag_id'] ?? 0);
                    if ($sourceId <= 0) {
                        continue;
                    }

                    $clave = $sourceId . '-' . $actual . '-' . ($row['event_type'] ?? '') . '-' . ($row['created_at'] ?? '');
                    if (!isset($ancestros[$clave])) {
                        $row['depth'] = $nivel;
                        $row['from_bag_id'] = (int)$actual;
                        $ancestros[$clave] = $row;
                    }

                    if (!isset($visitadosAtras[$sourceId])) {
                        $visitadosAtras[$sourceId] = true;
                        $siguiente[] = $sourceId;
                    }
                }
            }
            $fronteraAtras = $siguiente;
        }

        // Recorrido hacia adelante: seriales derivados desde este serial.
        $visitadosAdelante = [$bag_id => true];
        $fronteraAdelante = [$bag_id];

        for ($nivel = 1; $nivel <= $maxDepth && !empty($fronteraAdelante); $nivel++) {
            $siguiente = [];
            foreach ($fronteraAdelante as $actual) {
                $rows = $this->getTransformacionesDerivadas($actual);
                foreach ($rows as $row) {
                    $targetId = (int)($row['target_bag_id'] ?? 0);
                    if ($targetId <= 0) {
                        continue;
                    }

                    $clave = $actual . '-' . $targetId . '-' . ($row['event_type'] ?? '') . '-' . ($row['created_at'] ?? '');
                    if (!isset($descendientes[$clave])) {
                        $row['depth'] = $nivel;
                        $row['from_bag_id'] = (int)$actual;
                        $descendientes[$clave] = $row;
                    }

                    if (!isset($visitadosAdelante[$targetId])) {
                        $visitadosAdelante[$targetId] = true;
                        $siguiente[] = $targetId;
                    }
                }
            }
            $fronteraAdelante = $siguiente;
        }

        return [
            'ancestros' => array_values($ancestros),
            'descendientes' => array_values($descendientes),
            'is_root' => empty($ancestros),
        ];
    }

    public function getTrazabilidadCompleta($serial) {
        // Obtener información completa de trazabilidad de un costal (acepta serial o bag_id)
        $esBagId = is_numeric($serial);
        $sql = "SELECT 
                    rmb.*,
                    s.nombre as proveedor_nombre,
                    s.codigo as proveedor_codigo,
                    s.contacto as proveedor_contacto,
                    s.telefono as proveedor_telefono,
                    (SELECT COUNT(*) FROM bag_consumption WHERE bag_id = rmb.bag_id) as num_consumos,
                    (SELECT SUM(cantidad_consumida) FROM bag_consumption WHERE bag_id = rmb.bag_id) as total_consumido,
                    -- Bobinas generadas con este costal
                    (SELECT GROUP_CONCAT(DISTINCT bo.codigo_bobina SEPARATOR ', ')
                     FROM bag_consumption bc
                     JOIN bobinas bo ON bc.bobina_id = bo.bobina_id
                     WHERE bc.bag_id = rmb.bag_id) as bobinas_generadas,
                    -- Órdenes donde se usó
                    (SELECT GROUP_CONCAT(DISTINCT wo.codigo SEPARATOR ', ')
                     FROM bag_consumption bc
                     JOIN work_orders wo ON bc.work_order_id = wo.work_order_id
                     WHERE bc.bag_id = rmb.bag_id) as ordenes_usadas
                FROM raw_material_bags rmb
                LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
                WHERE " . ($esBagId ? "rmb.bag_id = ?" : "rmb.serial = ?");
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$serial]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function resolveSessionUser() {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }

        $nombre = trim((string)($_SESSION['user_name'] ?? $_SESSION['usuario'] ?? ''));
        if ($nombre !== '') {
            return $nombre;
        }
        if (!empty($_SESSION['user_id'])) {
            return 'USER_ID:' . (string)$_SESSION['user_id'];
        }
        return 'SISTEMA';
    }

    private function ensureTransformationTables() {
        if ($this->transformationTablesReady) {
            return;
        }

        $sqlEvent = "CREATE TABLE IF NOT EXISTS raw_material_transform_events (
            transform_event_id INT AUTO_INCREMENT PRIMARY KEY,
            event_type VARCHAR(20) NOT NULL,
            tipo_material VARCHAR(50) NULL,
            descripcion TEXT NULL,
            created_by VARCHAR(120) NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_event_type (event_type),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $sqlLines = "CREATE TABLE IF NOT EXISTS raw_material_transform_lines (
            line_id INT AUTO_INCREMENT PRIMARY KEY,
            transform_event_id INT NOT NULL,
            source_bag_id INT NOT NULL,
            target_bag_id INT NOT NULL,
            cantidad_kg DECIMAL(12,3) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_event (transform_event_id),
            INDEX idx_source_bag (source_bag_id),
            INDEX idx_target_bag (target_bag_id),
            CONSTRAINT fk_rmtl_event FOREIGN KEY (transform_event_id)
                REFERENCES raw_material_transform_events(transform_event_id)
                ON DELETE CASCADE,
            CONSTRAINT fk_rmtl_source FOREIGN KEY (source_bag_id)
                REFERENCES raw_material_bags(bag_id)
                ON DELETE RESTRICT,
            CONSTRAINT fk_rmtl_target FOREIGN KEY (target_bag_id)
                REFERENCES raw_material_bags(bag_id)
                ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $this->conn->exec($sqlEvent);
        $this->conn->exec($sqlLines);
        $this->transformationTablesReady = true;
    }
}
