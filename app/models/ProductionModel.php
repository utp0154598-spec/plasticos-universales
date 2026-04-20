<?php
require_once __DIR__ . '/../config/database.php';

class ProductionModel {

    private $conn;
    private $columnCache = [];

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function actualizarPlaneacion($work_order_id, $data)
    {
        // Tomar valores existentes y sólo sobrescribir los que se pasan en $data
        $existing = $this->getOrdenById($work_order_id);
        if (!$existing) throw new Exception('Orden no encontrada');

        $customer_id = $data['customer_id'] ?? $existing['customer_id'];
        $bag_code_id = $data['bag_code_id'] ?? $existing['bag_code_id'];
        $producto = $data['producto'] ?? $existing['producto'];
        $medida = $data['medida'] ?? $existing['medida'];
        $cantidad_planeada = $data['cantidad_planeada'] ?? $existing['cantidad_planeada'];
        $fecha_produccion = $data['fecha_produccion'] ?? $existing['fecha_produccion'];
        $fecha_entrega = $data['fecha_entrega'] ?? $existing['fecha_entrega'];
        $observaciones = $data['observaciones'] ?? $existing['observaciones'];
        $prioridad = $data['prioridad'] ?? $existing['prioridad'];
        $tipo_proceso = $data['tipo_proceso'] ?? $existing['tipo_proceso'];
        $unidad_medida = strtoupper(trim((string)($data['unidad_medida'] ?? ($existing['unidad_medida'] ?? ''))));
        if (!in_array($unidad_medida, ['KG', 'PIEZAS'], true)) {
            $unidad_medida = 'KG';
        }

        $sql = "UPDATE work_orders SET customer_id = :customer_id, bag_code_id = :bag_code_id, producto = :producto, medida = :medida, cantidad_planeada = :cantidad_planeada, fecha_produccion = :fecha_produccion, fecha_entrega = :fecha_entrega, observaciones = :observaciones, prioridad = :prioridad, tipo_proceso = :tipo_proceso";
        if ($this->columnExists('work_orders', 'unidad_medida')) {
            $sql .= ", unidad_medida = :unidad_medida";
        }
        $sql .= " WHERE work_order_id = :work_order_id";
        $stmt = $this->conn->prepare($sql);
        $params = [
            ':customer_id' => $customer_id,
            ':bag_code_id' => $bag_code_id,
            ':producto' => $producto,
            ':medida' => $medida,
            ':cantidad_planeada' => $cantidad_planeada,
            ':fecha_produccion' => $fecha_produccion,
            ':fecha_entrega' => $fecha_entrega,
            ':observaciones' => $observaciones,
            ':prioridad' => $prioridad,
            ':tipo_proceso' => $tipo_proceso,
            ':work_order_id' => $work_order_id,
        ];
        if ($this->columnExists('work_orders', 'unidad_medida')) {
            $params[':unidad_medida'] = $unidad_medida;
        }
        $stmt->execute($params);

        // Actualizar asignaciones de máquinas en operaciones relacionadas si se proveen
        if (isset($data['machine_extrusion_id'])) {
            $sql2 = "UPDATE operations SET machine_id = :machine_id WHERE work_order_id = :work_order_id AND nombre_operacion LIKE '%Extrusi%'";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->execute([':machine_id' => $data['machine_extrusion_id'] ?? null, ':work_order_id' => $work_order_id]);
        }
        if (isset($data['machine_sellado_id'])) {
            $sql3 = "UPDATE operations SET machine_id = :machine_id WHERE work_order_id = :work_order_id AND nombre_operacion LIKE '%Sellad%'";
            $stmt3 = $this->conn->prepare($sql3);
            $stmt3->execute([':machine_id' => $data['machine_sellado_id'] ?? null, ':work_order_id' => $work_order_id]);
        }

        return true;
    }

    public function pruebaConexion() {
        return "Conexión a la base de datos exitosa";
    }

    public function searchGlobalOrders($query, $limit = 3)
    {
        $query = trim((string)$query);
        if ($query === '') {
            return [];
        }

        $limit = max(1, (int)$limit);
        $like = '%' . $query . '%';

        $sql = "
            SELECT
                wo.work_order_id,
                wo.codigo,
                COALESCE(NULLIF(wo.producto, ''), bc.descripcion, 'N/A') AS producto,
                COALESCE(NULLIF(wo.medida, ''), bc.medida, '') AS medida
            FROM work_orders wo
            LEFT JOIN bag_codes bc ON bc.bag_code_id = wo.bag_code_id
            LEFT JOIN customers c ON c.customer_id = wo.customer_id
            WHERE wo.codigo LIKE :q
               OR wo.producto LIKE :q
               OR wo.medida LIKE :q
               OR c.nombre LIKE :q
            ORDER BY wo.work_order_id DESC
            LIMIT {$limit}
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':q', $like, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    private function columnExists($table, $column)
    {
        $cacheKey = $table . '.' . $column;
        if (array_key_exists($cacheKey, $this->columnCache)) {
            return $this->columnCache[$cacheKey];
        }

        try {
            $stmt = $this->conn->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
            $stmt->execute([$column]);
            $exists = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
            $this->columnCache[$cacheKey] = $exists;
            return $exists;
        } catch (Exception $e) {
            $this->columnCache[$cacheKey] = false;
            return false;
        }
    }

  public function getPendientesPorCentro($work_center_id)
{
    $objetivoExpr = 'wo.cantidad_planeada';
    if ($this->columnExists('work_orders', 'cantidad_objetivo') && $this->columnExists('work_orders', 'cantidad_planeada')) {
        $objetivoExpr = 'COALESCE(wo.cantidad_objetivo, wo.cantidad_planeada)';
    } elseif ($this->columnExists('work_orders', 'cantidad_objetivo')) {
        $objetivoExpr = 'wo.cantidad_objetivo';
    }

    $producidoExpr = $this->columnExists('operation_outputs', 'cantidad_producida')
        ? 'oo.cantidad_producida'
        : 'oo.cantidad_generada';

    $enviadoDirectoExpr = $this->columnExists('work_orders', 'enviado_directo')
        ? 'COALESCE(wo.enviado_directo, 0)'
        : '0';

    $fechaEntregaExpr = $this->columnExists('work_orders', 'fecha_entrega')
        ? 'wo.fecha_entrega'
        : 'NULL';
    $unidadOrdenExpr = $this->columnExists('work_orders', 'unidad_medida')
        ? "NULLIF(wo.unidad_medida, '')"
        : "NULL";

    $sql = "
        SELECT
            o.operation_id,
            o.work_center_id,
            o.machine_id,
            m.nombre AS machine_nombre,
            wo.work_order_id,
            wo.codigo AS orden,
            wo.producto_id,
            COALESCE(NULLIF(wo.producto, ''), bc.descripcion, 'N/A') AS producto,
            COALESCE(NULLIF(bc.codigo, ''), 'N/A') AS bag_codigo,
            COALESCE(NULLIF(wo.medida, ''), bc.medida, '') AS medida,
            bc.peso_unitario_g AS peso_unitario_g,
            COALESCE(c.nombre, 'N/A') AS cliente_nombre,
            COALESCE(NULLIF(wo.observaciones, ''), 'Sin descripción') AS descripcion,
            COALESCE(
                {$unidadOrdenExpr},
                NULLIF(bc.unidad_medida, ''),
                'KG'
            ) AS unidad_medida,

            {$fechaEntregaExpr} AS fecha_entrega,
            wo.prioridad,
            {$enviadoDirectoExpr} AS enviado_directo,
            o.nombre_operacion,
            o.secuencia,
            o.status,
            wo.tipo_proceso,
            {$objetivoExpr} AS cantidad_objetivo,
            IFNULL(SUM({$producidoExpr}), 0) AS producido,
            ({$objetivoExpr} - IFNULL(SUM({$producidoExpr}), 0)) AS pendiente

        FROM operations o

        INNER JOIN work_orders wo
            ON wo.work_order_id = o.work_order_id

        LEFT JOIN customers c
            ON c.customer_id = wo.customer_id

        LEFT JOIN bag_codes bc
            ON bc.bag_code_id = wo.bag_code_id

        LEFT JOIN operation_outputs oo
            ON oo.operation_id = o.operation_id

        LEFT JOIN machines m
            ON m.machine_id = o.machine_id

        WHERE o.work_center_id = :work_center_id
          AND (
              o.status IN ('PENDIENTE', 'ACTIVA')
              OR (
                  o.status = 'BLOQUEADA' 
                  AND wo.tipo_proceso = 'AMBOS'
              )
          )

        GROUP BY o.operation_id

        HAVING pendiente > 0

        ORDER BY
            CASE WHEN {$fechaEntregaExpr} IS NULL THEN 1 ELSE 0 END ASC,
            {$fechaEntregaExpr} ASC,
            wo.prioridad ASC,
            o.secuencia ASC
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':work_center_id', $work_center_id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    public function registrarProduccion($operation_id, $lot_id, $cantidad, $merma = 0, $observaciones = '', $material_disponible = 1, $machine_id = null, $usuario_simulado = 'SISTEMA', $cantidad_consumo_material = null)
{
        // Evita fallos FK: solo usar lot_id si realmente existe en tabla lots.
        $lot_id = $this->resolveValidLotId($lot_id);

    /* ===============================
       1️⃣ Registrar producción
       =============================== */
 
    $sql = "
        INSERT INTO operation_outputs
        (operation_id, lot_id, cantidad_producida)
        VALUES (?, ?, ?)
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$operation_id, $lot_id, $cantidad]);
    $operation_output_id = (int)$this->conn->lastInsertId();
    
    /* ===============================
       1️⃣ BONUS: Registrar en historial de producción
       =============================== */
    $this->registrarEnHistorial($operation_id, $cantidad, $merma, $observaciones, $machine_id, $usuario_simulado);


    /* ===============================
       2️⃣ Obtener datos de la operación
       =============================== */
    $sql = "
        SELECT work_order_id, secuencia, status
        FROM operations
        WHERE operation_id = ?
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$operation_id]);
    $op = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$op) {
        return false;
    }

    // Si la producción indica que el material está disponible, consumir la reserva si existe
    // o decrementar el inventario disponible en su lugar.
    if ($material_disponible) {
        $stmtWo = $this->conn->prepare("SELECT bag_code_id FROM work_orders WHERE work_order_id = ?");
        $stmtWo->execute([$op['work_order_id']]);
        $wo = $stmtWo->fetch(PDO::FETCH_ASSOC);
        if ($wo && $wo['bag_code_id']) {
            require_once __DIR__ . '/BagCodeModel.php';
            $bagModel = new BagCodeModel();
            $inv = $bagModel->getInventory($wo['bag_code_id']);
            if ($inv) {
                $cant = (int)($cantidad_consumo_material !== null ? $cantidad_consumo_material : $cantidad);
                if ($inv['cantidad_reservada'] >= $cant) {
                    // Consumir reserva
                    $bagModel->consumeReserved($wo['bag_code_id'], $cant);
                } elseif ($inv['cantidad_disponible'] >= $cant) {
                    // No había reserva: reducir directamente cantidad_disponible
                    $nueva_disponible = $inv['cantidad_disponible'] - $cant;
                    $bagModel->updateInventory($wo['bag_code_id'], $nueva_disponible, $inv['cantidad_reservada']);
                } else {
                    // Insuficiente — no modificar inventario
                }
            }
        }
    }


    /* ===============================
       3️⃣ Si estaba pendiente → activa
       =============================== */
    if ($op['status'] === 'PENDIENTE') {
        $this->conn->prepare("
            UPDATE operations
            SET status = 'ACTIVA',
                fecha_inicio = NOW()
            WHERE operation_id = ?
        ")->execute([$operation_id]);
    }


    /* ===============================
       4️⃣ Verificar si se completó
       =============================== */
    $objetivoExpr = 'wo.cantidad_planeada';
    if ($this->columnExists('work_orders', 'cantidad_objetivo') && $this->columnExists('work_orders', 'cantidad_planeada')) {
        $objetivoExpr = 'COALESCE(NULLIF(wo.cantidad_objetivo, 0), wo.cantidad_planeada)';
    } elseif ($this->columnExists('work_orders', 'cantidad_objetivo')) {
        $objetivoExpr = 'wo.cantidad_objetivo';
    }

    $sql = "
        SELECT 
            {$objetivoExpr} AS cantidad_objetivo,
            IFNULL(SUM(oo.cantidad_producida), 0) AS producido
        FROM operations o
        JOIN work_orders wo 
            ON wo.work_order_id = o.work_order_id
        LEFT JOIN operation_outputs oo 
            ON oo.operation_id = o.operation_id
        WHERE o.operation_id = ?
        GROUP BY {$objetivoExpr}
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$operation_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        return $operation_output_id;
    }


    /* ===============================
       5️⃣ Completar operación
       =============================== */
    if ($data['producido'] >= $data['cantidad_objetivo']) {

        // Marcar actual como COMPLETADA
        $this->conn->prepare("
            UPDATE operations
            SET status = 'COMPLETADA',
                fecha_fin = NOW()
            WHERE operation_id = ?
        ")->execute([$operation_id]);


        /* ===============================
           6️⃣ Activar siguiente operación
           =============================== */
        $sql = "
            SELECT operation_id
            FROM operations
            WHERE work_order_id = ?
              AND secuencia > ?
              AND status = 'BLOQUEADA'
            ORDER BY secuencia ASC
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $op['work_order_id'],
            $op['secuencia']
        ]);
        $next = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($next) {
            $this->conn->prepare("
                UPDATE operations
                SET status = 'ACTIVA'
                WHERE operation_id = ?
            ")->execute([$next['operation_id']]);
        }
    }

    return $operation_output_id;

    }

    private function resolveValidLotId($lot_id)
    {
        if ($lot_id === null || $lot_id === '') {
            return null;
        }

        if (!is_numeric($lot_id)) {
            return null;
        }

        $lot_id = (int) $lot_id;
        if ($lot_id <= 0) {
            return null;
        }

        try {
            $stmt = $this->conn->prepare("SELECT lot_id FROM lots WHERE lot_id = ? LIMIT 1");
            $stmt->execute([$lot_id]);
            $exists = $stmt->fetch(PDO::FETCH_ASSOC);
            return $exists ? $lot_id : null;
        } catch (Exception $e) {
            return null;
        }
    }

    public function getTrazabilidadList($codigo = null, $tipo_proceso = null, $activo = true)
    {
        $enviadoDirectoExpr = $this->columnExists('work_orders', 'enviado_directo')
            ? 'COALESCE(wo.enviado_directo, 0)'
            : '0';
        $unidadOrdenExpr = $this->columnExists('work_orders', 'unidad_medida')
            ? "NULLIF(wo.unidad_medida, '')"
            : "NULL";

        $sql = "
            SELECT
                wo.work_order_id,
                wo.codigo,
                wo.customer_id,
                wo.producto_id,
                wo.producto,
                wo.cantidad_objetivo,
                wo.cantidad_planeada,
                wo.tipo_proceso,
                wo.prioridad,
                wo.estado,
                wo.activo,
                {$enviadoDirectoExpr} AS enviado_directo,
                wo.fecha_creacion,
                wo.medida,
                c.nombre AS cliente_nombre,
                bc.descripcion AS bag_code_desc,
                COALESCE(
                    {$unidadOrdenExpr},
                    NULLIF(bc.unidad_medida, ''),
                    'KG'
                ) AS unidad_medida,

                COALESCE(NULLIF(wo.hora_creacion, ''), TIME(wo.fecha_creacion)) AS hora_creacion,
                MAX(CASE WHEN o.nombre_operacion LIKE '%Extrusi%' THEN m.nombre END) AS machine_extrusion_nombre,
                MAX(CASE WHEN o.nombre_operacion LIKE '%Sellad%' THEN m.nombre END) AS machine_sellado_nombre,
                IFNULL(SUM(oo.cantidad_producida), 0) AS producido,
                (wo.cantidad_objetivo - IFNULL(SUM(oo.cantidad_producida), 0)) AS pendiente
            FROM work_orders wo
            LEFT JOIN customers c ON c.customer_id = wo.customer_id
            LEFT JOIN bag_codes bc ON bc.bag_code_id = wo.bag_code_id
            LEFT JOIN operations o ON o.work_order_id = wo.work_order_id
            LEFT JOIN machines m ON m.machine_id = o.machine_id
            LEFT JOIN operation_outputs oo ON oo.operation_id = o.operation_id
        ";
        $params = [];
        
        $conditions = [];
        $conditions[] = "wo.activo = " . ($activo ? 1 : 0);
        
        if ($codigo && trim($codigo) !== '') {
            $conditions[] = "wo.codigo LIKE ?";
            $params[] = "%$codigo%";
        }
        if ($tipo_proceso && trim($tipo_proceso) !== '') {
            $conditions[] = "wo.tipo_proceso LIKE ?";
            $params[] = "%$tipo_proceso%";
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        // Ordenar por fecha de creación ascendente (más antiguas primero), luego por prioridad
        $sql .= " GROUP BY wo.work_order_id ORDER BY wo.fecha_creacion ASC, wo.prioridad ASC ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOperationsByWorkOrder($work_order_id)
    {
        $unidadOrdenExpr = $this->columnExists('work_orders', 'unidad_medida')
            ? "NULLIF(wo.unidad_medida, '')"
            : "NULL";

        $sql = "
            SELECT
                o.operation_id,
                o.nombre_operacion,
                o.secuencia,
                o.status,
                m.nombre AS machine_nombre,
                wo.tipo_proceso,
                COALESCE(
                    {$unidadOrdenExpr},
                    NULLIF(bc.unidad_medida, ''),
                    'KG'
                ) AS unidad_medida,
                IFNULL(SUM(oo.cantidad_producida), 0) AS producido
            FROM operations o
            INNER JOIN work_orders wo ON wo.work_order_id = o.work_order_id
            LEFT JOIN bag_codes bc ON bc.bag_code_id = wo.bag_code_id
            LEFT JOIN machines m ON m.machine_id = o.machine_id
            LEFT JOIN operation_outputs oo ON oo.operation_id = o.operation_id
            WHERE o.work_order_id = :wo
            GROUP BY o.operation_id
            ORDER BY o.secuencia ASC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':wo', $work_order_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardarPlaneacion($codigo, $customer_id, $bag_code_id, $cantidad_planeada, $medida, $aditivos, $tipo_proceso, $fecha_produccion, $fecha_entrega, $observaciones, $machine_extrusion_id = null, $machine_sellado_id = null, $unidad_medida = null) {
        // Si no se recibe código, generarlo automáticamente
        if (!$codigo || trim($codigo) === '') {
            $codigo = 'PED-' . date('Ymd-His');
        }
        // Validar que el código no exista ya
        $sqlCheck = "SELECT work_order_id FROM work_orders WHERE codigo = ? LIMIT 1";
        $stmtCheck = $this->conn->prepare($sqlCheck);
        $stmtCheck->execute([$codigo]);
        if ($stmtCheck->fetch(PDO::FETCH_ASSOC)) {
            throw new Exception("El código '$codigo' ya existe en el sistema");
        }

        $unidad_medida = strtoupper(trim((string)$unidad_medida));
        // 1️⃣ Obtener datos del bag_code si existe
        $producto = '';
        $cantidad_permitida = $cantidad_planeada;
        $merma_permitida = 0;

        if ($bag_code_id) {
            require_once __DIR__ . '/BagCodeModel.php';
            $bagModel = new BagCodeModel();
            $bagCode = $bagModel->getById($bag_code_id);
            if ($bagCode) {
                $producto = $bagCode['descripcion'];
                if (!$medida) $medida = $bagCode['medida'];
                if (!$aditivos) $aditivos = $bagCode['aditivos'];
                if (!$tipo_proceso) $tipo_proceso = $bagCode['tipo_proceso'];
                if ($unidad_medida === '' && !empty($bagCode['unidad_medida'])) {
                    $unidad_medida = strtoupper(trim((string)$bagCode['unidad_medida']));
                }
                // Calcular 5% de merma permitida
                $merma_permitida = ceil($cantidad_planeada * 0.05);
                $cantidad_permitida = $cantidad_planeada + $merma_permitida;
            }
        }

        if (!in_array($unidad_medida, ['KG', 'PIEZAS'], true)) {
            $unidad_medida = 'KG';
        }

        // Calcular prioridad por fecha y hora
        $dias_para_entrega = (strtotime($fecha_entrega ?? date('Y-m-d')) - time()) / 86400;
        $prioridad = $dias_para_entrega <= 7 ? 1 : ($dias_para_entrega <= 14 ? 2 : 3);

        // 2️⃣ Crear orden de trabajo usando hora del sistema PHP (evita desfase de timezone con BD)
        $hora_creacion = date('H:i:s');
        if ($this->columnExists('work_orders', 'unidad_medida')) {
            $sql = "INSERT INTO work_orders(codigo, customer_id, bag_code_id, producto, medida, cantidad_planeada, cantidad_permitida, merma_permitida, aditivos, tipo_proceso, fecha_produccion, fecha_entrega, hora_creacion, prioridad, observaciones, unidad_medida)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $codigo,
                $customer_id,
                $bag_code_id,
                $producto,
                $medida,
                $cantidad_planeada,
                $cantidad_permitida,
                $merma_permitida,
                $aditivos,
                $tipo_proceso,
                $fecha_produccion,
                $fecha_entrega,
                $hora_creacion,
                $prioridad,
                $observaciones,
                $unidad_medida,
            ]);
        } else {
            $sql = "INSERT INTO work_orders(codigo, customer_id, bag_code_id, producto, medida, cantidad_planeada, cantidad_permitida, merma_permitida, aditivos, tipo_proceso, fecha_produccion, fecha_entrega, hora_creacion, prioridad, observaciones)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $codigo,
                $customer_id,
                $bag_code_id,
                $producto,
                $medida,
                $cantidad_planeada,
                $cantidad_permitida,
                $merma_permitida,
                $aditivos,
                $tipo_proceso,
                $fecha_produccion,
                $fecha_entrega,
                $hora_creacion,
                $prioridad,
                $observaciones,
            ]);
        }

        $work_order_id = $this->conn->lastInsertId();

        // 3️⃣ Mapa de procesos según tipo (Solo Extrusión y Sellado)

        $mapa = [
            'EXTRUSION' => ['Extrusión', 10, 1],
            'SELLADO'   => ['Sellado', 20, 2]
        ];

        // Procesos a crear según tipo_proceso
        $procesos_a_crear = [];
        if ($tipo_proceso === 'EXTRUSION' || $tipo_proceso === 'AMBOS') {
            $procesos_a_crear[] = 'EXTRUSION';
        }
        if ($tipo_proceso === 'SELLADO' || $tipo_proceso === 'AMBOS') {
            $procesos_a_crear[] = 'SELLADO';
        }

        foreach ($procesos_a_crear as $p) {
            if (!isset($mapa[$p])) continue;

            $op = $mapa[$p];
                // Para flujo simultaneo (AMBOS), ninguna operacion debe quedar bloqueada.
                $status = 'ACTIVA';

            // Determinar máquina a asignar según el tipo de proceso
            $assign_machine_id = null;
            if ($p === 'EXTRUSION' && $machine_extrusion_id) {
                $assign_machine_id = (int)$machine_extrusion_id;
            } elseif ($p === 'SELLADO' && $machine_sellado_id) {
                $assign_machine_id = (int)$machine_sellado_id;
            }

            // Determinar centro de trabajo según la máquina o por defecto
            $assign_work_center = $op[2];
            if ($assign_machine_id) {
                $stmtM = $this->conn->prepare("SELECT work_center_id FROM machines WHERE machine_id = ? LIMIT 1");
                $stmtM->execute([$assign_machine_id]);
                $mrow = $stmtM->fetch(PDO::FETCH_ASSOC);
                if ($mrow) {
                    $assign_work_center = (int)$mrow['work_center_id'];
                }
            }

            $sqlOp = "INSERT INTO operations(work_order_id, work_center_id, machine_id, nombre_operacion, secuencia, status)
                      VALUES (?, ?, ?, ?, ?, ?)";

            $this->conn->prepare($sqlOp)->execute([
                $work_order_id,
                $assign_work_center,
                $assign_machine_id,
                $op[0],
                $op[1],
                $status
            ]);
        }

        return $work_order_id;
    }

    public function getQRByOperation($operation_id) {
        $sql = "SELECT * FROM operation_qr WHERE operation_id = :oid ORDER BY created_at DESC LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':oid', $operation_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrdenesOrdenadas() {
        $sql = "
            SELECT wo.*, c.nombre as cliente_nombre
            FROM work_orders wo
            LEFT JOIN customers c ON wo.customer_id = c.customer_id
            ORDER BY wo.fecha_creacion ASC, wo.prioridad ASC
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrdenById($work_order_id) {
        $sql = "
            SELECT wo.*, c.nombre as cliente_nombre, b.codigo as bag_codigo
            FROM work_orders wo
            LEFT JOIN customers c ON wo.customer_id = c.customer_id
            LEFT JOIN bag_codes b ON wo.bag_code_id = b.bag_code_id
            WHERE wo.work_order_id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $work_order_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getWorkOrderByOperation($operation_id) {
        $sql = "
            SELECT wo.work_order_id, wo.bag_code_id
            FROM operations o
            JOIN work_orders wo ON o.work_order_id = wo.work_order_id
            WHERE o.operation_id = :op
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':op', $operation_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function generarEtiquetaHTML($work_order_id) {
        $sql = "
            SELECT wo.*, 
                   c.nombre as cliente_nombre,
                   bc.codigo as bag_codigo,
                   bc.descripcion as bag_code_descripcion,
                   COALESCE(COUNT(DISTINCT o.operation_id), 0) as material_disponible
            FROM work_orders wo
            LEFT JOIN customers c ON wo.customer_id = c.customer_id
            LEFT JOIN bag_codes bc ON wo.bag_code_id = bc.bag_code_id
            LEFT JOIN operations o ON wo.work_order_id = o.work_order_id
            LEFT JOIN operation_outputs oo ON o.operation_id = oo.operation_id
            WHERE wo.work_order_id = :id
            GROUP BY wo.work_order_id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $work_order_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ===== HISTORIAL DE PRODUCCIÓN ===== */
    public function registrarEnHistorial($operation_id, $cantidad, $merma = 0, $observaciones = '', $machine_id = null, $usuario_simulado = 'SISTEMA') {
        // Normalizar machine_id: convertir cadena vacía a NULL
        if ($machine_id === '' || $machine_id === null) {
            $machine_id = null;
        }
        $sql = "
            SELECT work_order_id FROM operations WHERE operation_id = ? LIMIT 1
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$operation_id]);
        $op = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$op) {
            return false;
        }

        $work_order_id = $op['work_order_id'];

        $sql = "
            INSERT INTO production_history
            (operation_id, work_order_id, machine_id, usuario_simulado, cantidad_registrada, merma, observaciones, tipo_movimiento)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'REGISTRO')
        ";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$operation_id, $work_order_id, $machine_id, $usuario_simulado, $cantidad, $merma, $observaciones]);
    }

    public function getHistorialProduccion($work_order_id) {
        $sql = "
            SELECT 
                h.history_id,
                h.operation_id,
                h.work_order_id,
                h.machine_id,
                h.usuario_simulado,
                h.cantidad_registrada,
                h.merma,
                h.observaciones,
                h.tipo_movimiento,
                h.timestamp,
                o.nombre_operacion,
                m.nombre AS machine_nombre,
                m.modelo AS machine_modelo
            FROM production_history h
            INNER JOIN operations o ON h.operation_id = o.operation_id
            LEFT JOIN machines m ON h.machine_id = m.machine_id
            WHERE h.work_order_id = ?
            ORDER BY h.timestamp DESC
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$work_order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHistorialPorOperacion($operation_id) {
        $sql = "
            SELECT 
                h.history_id,
                h.operation_id,
                h.work_order_id,
                h.machine_id,
                h.usuario_simulado,
                h.cantidad_registrada,
                h.merma,
                h.observaciones,
                h.tipo_movimiento,
                h.timestamp,
                m.nombre AS machine_nombre,
                m.modelo AS machine_modelo
            FROM production_history h
            LEFT JOIN machines m ON h.machine_id = m.machine_id
            WHERE h.operation_id = ?
            ORDER BY h.timestamp DESC
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$operation_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ===== GESTIÓN DE PLANEACIONES (activar/desactivar/enviar directo) =====
    public function desactivarOrden($work_order_id) {
        try {
            $stmt = $this->conn->prepare("UPDATE work_orders SET activo = 0 WHERE work_order_id = ?");
            return $stmt->execute([$work_order_id]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Unknown column') !== false || $e->getCode() == '42S22') {
                $this->conn->exec("ALTER TABLE work_orders ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1");
                $stmt = $this->conn->prepare("UPDATE work_orders SET activo = 0 WHERE work_order_id = ?");
                return $stmt->execute([$work_order_id]);
            }
            throw $e;
        }
    }

    public function activarOrden($work_order_id) {
        try {
            $stmt = $this->conn->prepare("UPDATE work_orders SET activo = 1 WHERE work_order_id = ?");
            return $stmt->execute([$work_order_id]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Unknown column') !== false || $e->getCode() == '42S22') {
                $this->conn->exec("ALTER TABLE work_orders ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1");
                $stmt = $this->conn->prepare("UPDATE work_orders SET activo = 1 WHERE work_order_id = ?");
                return $stmt->execute([$work_order_id]);
            }
            throw $e;
        }
    }

    public function enviarDirectamente($work_order_id) {
        try {
            // Activar orden y marcarla como enviada directa para que se pinte como urgente en panel.
            $hora = date('H:i:s');

            // Las ALTER TABLE hacen commit implícito en MySQL, por eso se validan antes de abrir transacción.
            if (!$this->columnExists('work_orders', 'activo')) {
                $this->conn->exec("ALTER TABLE work_orders ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1");
            }

            if (!$this->columnExists('work_orders', 'enviado_directo')) {
                $this->conn->exec("ALTER TABLE work_orders ADD COLUMN enviado_directo TINYINT(1) NOT NULL DEFAULT 0");
            }

            $this->conn->beginTransaction();

            $updates = ['activo = 1', 'enviado_directo = 1'];
            $params = [];

            if ($this->columnExists('work_orders', 'hora_creacion')) {
                $updates[] = 'hora_creacion = ?';
                $params[] = $hora;
            }

            $params[] = $work_order_id;
            $sqlUpdate = "UPDATE work_orders SET " . implode(', ', $updates) . " WHERE work_order_id = ?";
            $this->conn->prepare($sqlUpdate)->execute($params);

            // Poner todas las operaciones en PENDIENTE
            $this->conn->prepare("UPDATE operations SET status = 'PENDIENTE' WHERE work_order_id = ?")->execute([$work_order_id]);

            // Activar la primera operación (secuencia mínima)
            $stmt2 = $this->conn->prepare("SELECT operation_id FROM operations WHERE work_order_id = ? ORDER BY secuencia ASC LIMIT 1");
            $stmt2->execute([$work_order_id]);
            $first = $stmt2->fetch(PDO::FETCH_ASSOC);
            if ($first) {
                $this->conn->prepare("UPDATE operations SET status = 'ACTIVA', fecha_inicio = NOW() WHERE operation_id = ?")->execute([$first['operation_id']]);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    public function quitarUrgente($work_order_id) {
        try {
            if (!$this->columnExists('work_orders', 'enviado_directo')) {
                return true;
            }

            $stmt = $this->conn->prepare("UPDATE work_orders SET enviado_directo = 0 WHERE work_order_id = ?");
            return $stmt->execute([$work_order_id]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getCostalesPorOrden($work_order_id) {
        // Obtiene todos los costales que se están usando en una orden de producción
        $sql = "
            SELECT DISTINCT
                rmb.bag_id,
                rmb.codigo_master,
                rmb.tipo_material,
                rmb.peso_inicial,
                rmb.peso_disponible,
                s.nombre as proveedor,
                SUM(bc.cantidad_consumida) as cantidad_usada_en_orden,
                COUNT(DISTINCT bc.bobina_id) as bobinas_generadas,
                GROUP_CONCAT(DISTINCT o.nombre_operacion) as operaciones,
                GROUP_CONCAT(DISTINCT m.nombre) as maquinas_utilizadas,
                MAX(bc.fecha_consumo) as ultimo_consumo
            FROM bag_consumption bc
            INNER JOIN raw_material_bags rmb ON bc.bag_id = rmb.bag_id
            LEFT JOIN suppliers s ON rmb.supplier_id = s.supplier_id
            LEFT JOIN operations o ON bc.operation_id = o.operation_id
            LEFT JOIN machines m ON o.machine_id = m.machine_id
            WHERE bc.work_order_id = ? OR EXISTS (
                SELECT 1 FROM bobinas bo
                INNER JOIN bobina_consumption boc ON bo.bobina_id = boc.bobina_id
                WHERE bc.bobina_id = bo.bobina_id AND boc.work_order_id = ?
            )
            GROUP BY rmb.bag_id
            ORDER BY rmb.codigo_master ASC
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$work_order_id, $work_order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetalleConsumoOrdenPorCostal($work_order_id) {
        // Detalle línea por línea: cada consumo de costal para esta orden
        $sql = "
            SELECT 
                bc.consumption_id,
                bc.bag_id,
                rmb.codigo_master,
                rmb.tipo_material,
                bc.cantidad_consumida,
                bc.fecha_consumo,
                bc.operador,
                o.nombre_operacion,
                m.nombre as maquina,
                bo.codigo_bobina,
                bc.observaciones
            FROM bag_consumption bc
            INNER JOIN raw_material_bags rmb ON bc.bag_id = rmb.bag_id
            LEFT JOIN operations o ON bc.operation_id = o.operation_id
            LEFT JOIN machines m ON o.machine_id = m.machine_id
            LEFT JOIN bobinas bo ON bc.bobina_id = bo.bobina_id
            WHERE bc.work_order_id = ?
            ORDER BY bc.fecha_consumo DESC
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$work_order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener información completa de una operación para QR
    public function getCompleteOperationInfoForQR($operation_id) {
        $sql = "
            SELECT 
                o.operation_id,
                o.operation_id as qr_id,
                o.secuencia,
                o.nombre_operacion,
                o.status,
                COALESCE(o.fecha_creacion, NOW()) as qr_created_at,
                o.prioridad,
                o.fecha_inicio,
                o.fecha_fin,
                wc.nombre as work_center_nombre,
                m.nombre as machine_nombre,
                CASE WHEN m.activo = 1 THEN 'FUNCIONANDO' ELSE 'PARADA' END as estado_maquina,
                wo.codigo as orden_codigo,
                wo.producto,
                wo.prioridad as orden_prioridad,
                wo.fecha_produccion,
                wo.fecha_entrega,
                wo.cantidad_planeada,
                COALESCE(bc.medida, 'piezas') as unidad_medida,
                c.nombre as customer_nombre,
                o.operation_id as qr_data,
                COALESCE(SUM(CASE WHEN oo.cantidad_producida IS NOT NULL THEN oo.cantidad_producida ELSE 0 END), 0) as total_producido,
                (wo.cantidad_planeada - COALESCE(SUM(CASE WHEN oo.cantidad_producida IS NOT NULL THEN oo.cantidad_producida ELSE 0 END), 0)) as pendiente
            FROM operations o
            LEFT JOIN work_centers wc ON o.work_center_id = wc.work_center_id
            LEFT JOIN machines m ON o.machine_id = m.machine_id
            LEFT JOIN work_orders wo ON o.work_order_id = wo.work_order_id
            LEFT JOIN bag_codes bc ON wo.bag_code_id = bc.bag_code_id
            LEFT JOIN customers c ON wo.customer_id = c.customer_id
            LEFT JOIN operation_outputs oo ON o.operation_id = oo.operation_id
            WHERE o.operation_id = ?
            GROUP BY o.operation_id, o.operation_id, o.secuencia, o.nombre_operacion, o.status, 
                     o.fecha_creacion, o.prioridad, o.fecha_inicio, o.fecha_fin, wc.nombre, 
                     m.nombre, m.activo, wo.codigo, wo.producto, wo.prioridad, wo.fecha_produccion, 
                     wo.fecha_entrega, wo.cantidad_planeada, bc.medida, c.nombre
            LIMIT 1
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$operation_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener información completa para la vista de trazabilidad de etiqueta de sellado
    public function getCompleteEtiquetaInfo($output_id)
    {
        $consumoColumna = 'cantidad_consumida';
        if ($this->columnExists('bobina_consumption', 'peso_consumido')) {
            $consumoColumna = 'peso_consumido';
        } elseif ($this->columnExists('bobina_consumption', 'metraje_consumido')) {
            $consumoColumna = 'metraje_consumido';
        }

        $woPrioridad = $this->columnExists('work_orders', 'prioridad') ? 'wo.prioridad' : "'NORMAL'";
        $woObservaciones = $this->columnExists('work_orders', 'observaciones') ? 'wo.observaciones' : 'NULL';
        $woAditivos = $this->columnExists('work_orders', 'aditivos') ? 'wo.aditivos' : 'NULL';
        $woFechaProduccion = $this->columnExists('work_orders', 'fecha_produccion') ? 'wo.fecha_produccion' : 'NULL';
        $woFechaEntrega = $this->columnExists('work_orders', 'fecha_entrega') ? 'wo.fecha_entrega' : 'NULL';
        $woMedida = $this->columnExists('work_orders', 'medida') ? 'wo.medida' : 'NULL';

        $sql = "
            SELECT
                oo.operation_output_id AS output_id,
                oo.operation_output_id,
                COALESCE(oo.cantidad_producida, 0) AS cantidad_generada,
                COALESCE(bc.unidad_medida, 'PIEZAS') AS unidad_medida,
                COALESCE(o.fecha_fin, o.fecha_creacion, NOW()) AS fecha_produccion,
                0 AS merma,

                wo.codigo AS orden_codigo,
                wo.producto,
                c.nombre AS customer_nombre,
                {$woMedida} AS medida,
                {$woPrioridad} AS prioridad,

                o.nombre_operacion,
                o.secuencia,
                o.status,
                wc.nombre AS work_center_nombre,
                m.nombre AS machine_nombre,

                bc.codigo AS codigo_bolsa,
                bc.descripcion AS bag_descripcion,
                bc.tipo_bolsa,
                bc.tipo_material,
                bc.tipo_uso,
                bc.medida AS bag_medida,
                bc.ancho,
                bc.largo,
                bc.calibre,
                bc.espesor,
                bc.cantidad AS piezas_por_paquete,
                bc.peso_kg,
                bc.peso_unitario_g,
                bc.aditivos AS bag_aditivos,
                bc.porcentaje_aditivo,
                bc.color,
                bc.porcentaje_color,

                COALESCE((
                    SELECT SUM(bcons.{$consumoColumna})
                    FROM bobina_consumption bcons
                                        WHERE (bcons.operation_id = o.operation_id OR bcons.work_order_id = wo.work_order_id)
                ), 0) AS peso_consumido,

                (
                    SELECT COALESCE(
                        (
                            SELECT GROUP_CONCAT(DISTINCT bo1.codigo_bobina ORDER BY bo1.codigo_bobina SEPARATOR ' | ')
                            FROM bobina_consumption bcons1
                            LEFT JOIN bobinas bo1 ON bcons1.bobina_id = bo1.bobina_id
                            WHERE (bcons1.operation_id = o.operation_id OR bcons1.work_order_id = wo.work_order_id)
                        ),
                        (
                            SELECT GROUP_CONCAT(DISTINCT bo2.codigo_bobina ORDER BY bo2.codigo_bobina SEPARATOR ' | ')
                            FROM bag_consumption bagc2
                            LEFT JOIN bobinas bo2 ON bagc2.bobina_id = bo2.bobina_id
                            WHERE (bagc2.operation_id = o.operation_id OR bagc2.work_order_id = wo.work_order_id)
                        )
                    )
                ) AS bobinas_usadas,

                (
                    SELECT GROUP_CONCAT(
                        DISTINCT CONCAT(
                            COALESCE(rmb.codigo_master, 'SIN-CODIGO'),
                            ' (',
                            COALESCE(rmb.tipo_material, 'SIN-TIPO'),
                            ')'
                        )
                        ORDER BY rmb.codigo_master
                        SEPARATOR ' | '
                    )
                    FROM bag_consumption bagc
                    LEFT JOIN raw_material_bags rmb ON bagc.bag_id = rmb.bag_id
                    WHERE
                        (bagc.operation_id = o.operation_id OR bagc.work_order_id = wo.work_order_id)
                        OR bagc.bobina_id IN (
                            SELECT DISTINCT bcons2.bobina_id
                            FROM bobina_consumption bcons2
                            WHERE (bcons2.operation_id = o.operation_id OR bcons2.work_order_id = wo.work_order_id)
                              AND bcons2.bobina_id IS NOT NULL
                        )
                ) AS costales_origen,

                wo.cantidad_planeada,
                COALESCE((
                    SELECT SUM(oo2.cantidad_producida)
                    FROM operation_outputs oo2
                    WHERE oo2.operation_id = o.operation_id
                ), 0) AS total_producido_operacion,
                (
                    COALESCE(wo.cantidad_planeada, 0) - COALESCE((
                        SELECT SUM(oo2.cantidad_producida)
                        FROM operation_outputs oo2
                        WHERE oo2.operation_id = o.operation_id
                    ), 0)
                ) AS pendiente_operacion,

                {$woFechaProduccion} AS fecha_programada,
                {$woFechaEntrega} AS fecha_entrega,
                o.fecha_inicio,
                o.fecha_fin,

                NULL AS output_observaciones,
                {$woObservaciones} AS orden_observaciones,
                {$woAditivos} AS aditivos

            FROM operation_outputs oo
            INNER JOIN operations o ON oo.operation_id = o.operation_id
            INNER JOIN work_orders wo ON o.work_order_id = wo.work_order_id
            LEFT JOIN work_centers wc ON o.work_center_id = wc.work_center_id
            LEFT JOIN machines m ON o.machine_id = m.machine_id
            LEFT JOIN customers c ON wo.customer_id = c.customer_id
            LEFT JOIN bag_codes bc ON wo.bag_code_id = bc.bag_code_id
            WHERE oo.operation_output_id = ?
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$output_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
