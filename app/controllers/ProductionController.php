<?php
require_once __DIR__ . '/../models/ProductionModel.php';
require_once __DIR__ . '/../models/WorkCenterModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../models/MachineModel.php';

class ProductionController {

    /**
     * Página principal de Producción - Menú de opciones
     */
    public function index() {
        require BASE_PATH . '/views/produccion/index.php';
    }

    /* ===== BÚSQUEDA GLOBAL ===== */
    public function buscarGlobal() {
        $query = trim($_GET['q'] ?? '');
        $isAjax = isset($_GET['ajax']) && (string)$_GET['ajax'] === '1';
        $resultados = [];

        if ($query === '' || strlen($query) < 2) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['resultados' => []]);
                exit;
            }
            header('Location: index.php?action=trazabilidad');
            exit;
        }

        require_once __DIR__ . '/../models/ProductionModel.php';
        require_once __DIR__ . '/../models/CustomerModel.php';
        require_once __DIR__ . '/../models/MachineModel.php';

        $model = new ProductionModel();

        // Buscar órdenes (máximo 3)
        $ordenes = $model->searchGlobalOrders($query, 3);
        foreach ($ordenes as $orden) {
            $resultados[] = [
                'tipo' => 'Orden',
                'titulo' => $orden['codigo'],
                'detalles' => trim(($orden['producto'] ?? '') . ' - ' . ($orden['medida'] ?? '')),
                'url' => 'index.php?action=trazabilidad&wo=' . $orden['work_order_id']
            ];
        }

        // Buscar clientes con sus órdenes
        $customerModel = new CustomerModel();
        try {
        $clientes = $customerModel->searchWithOrders($query);
        } catch (Exception $e) {
            error_log('buscarGlobal searchWithOrders error: ' . $e->getMessage());
            $clientes = [];
        }
        foreach ($clientes as $cliente) {
            $info_ordenes = [];
            if ($cliente['total_ordenes'] > 0) {
                $info_ordenes[] = $cliente['total_ordenes'] . ' orden(es)';
                if ($cliente['ordenes_activas'] > 0) {
                    $info_ordenes[] = $cliente['ordenes_activas'] . ' activa(s)';
                }
            } else {
                $info_ordenes[] = 'Sin órdenes';
            }
            
            $resultados[] = [
                'tipo' => '👤 Cliente',
                'titulo' => $cliente['nombre'] ?? 'Cliente',
                'detalles' => implode(' • ', $info_ordenes) . ($cliente['email'] ? ' • ' . $cliente['email'] : ''),
                'url' => 'index.php?action=verOrdenesCliente&customer_id=' . $cliente['customer_id'] . '&nombre=' . urlencode($cliente['nombre'])
            ];

            // Agregar últimas órdenes del cliente a los resultados
            if ($cliente['total_ordenes'] > 0) {
                try {
                    $ordenesCliente = $customerModel->getOrdersByCustomer($cliente['customer_id'], 2);
                } catch (Exception $e) {
                    error_log('buscarGlobal getOrdersByCustomer error: ' . $e->getMessage());
                    $ordenesCliente = [];
                }
                foreach ($ordenesCliente as $orden) {
                    $resultados[] = [
                        'tipo' => 'Orden de ' . $cliente['nombre'],
                        'titulo' => $orden['codigo'],
                        'detalles' => trim(($orden['producto'] ?? '') . ' - ' . ($orden['medida'] ?? '')) . ' • ' . ($orden['activo'] ? '✓ Activa' : '✗ Inactiva'),
                        'url' => 'index.php?action=trazabilidad&wo=' . $orden['work_order_id']
                    ];
                }
            }
        }

        // Buscar máquinas (máximo 2)
        $machineModel = new MachineModel();
        $maquinas = $machineModel->getAll();
        $maquinaCount = 0;
        foreach ($maquinas as $maquina) {
            if (
                stripos($maquina['nombre'] ?? '', $query) !== false ||
                stripos($maquina['modelo'] ?? '', $query) !== false ||
                stripos($maquina['serie'] ?? '', $query) !== false
            ) {
                $resultados[] = [
                    'tipo' => 'Máquina',
                    'titulo' => $maquina['nombre'],
                    'detalles' => trim(($maquina['modelo'] ?? '') . ' ' . ($maquina['serie'] ?? '')),
                    'url' => 'index.php?action=dashboardMaquina&id=' . $maquina['machine_id']
                ];
                $maquinaCount++;
                if ($maquinaCount >= 2) break;
            }
        }

        $resultados = array_values(array_filter($resultados, function($r) {
            return !empty($r['titulo']);
        }));

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['resultados' => array_slice($resultados, 0, 10)]);
            exit;
        }

        // Si se envió el formulario manual, redirigir al listado con filtro por código
        header('Location: index.php?action=trazabilidad&codigo=' . urlencode($query));
        exit;
    }

    /* ===== VER ÓRDENES DE CLIENTE ===== */
    public function verOrdenesCliente() {
        $customer_id = (int)($_GET['customer_id'] ?? 0);
        $nombre_cliente = $_GET['nombre'] ?? 'Cliente';

        if (!$customer_id) {
            header('Location: index.php?action=listarClientes');
            exit;
        }

        require_once __DIR__ . '/../models/CustomerModel.php';
        $customerModel = new CustomerModel();
        
        // Obtener todas las órdenes del cliente
        $ordenes = $customerModel->getOrdersByCustomer($customer_id, 100);
        $cliente = $customerModel->getById($customer_id);

        require __DIR__ . '/../../views/clientes/ordenes.php';
    }

    /* ===== PLANEACIÓN ===== */
    public function planeacion() {
        $codigo_sugerido = 'ORD-' . date('YmdHis') . '-' . strtoupper(substr(uniqid(), -4));
        require __DIR__ . '/../../views/planeacion/crear.php';
    }

    /* ===== CÓDIGOS DE BOLSA ===== */
    public function listarBagCodes() {
        require_once __DIR__ . '/../models/BagCodeModel.php';
        $model = new BagCodeModel();
        $bag_codes = $model->getAll();
        require __DIR__ . '/../../views/planeacion/listar_bolsas.php';
    }

    public function crearBagCode() {
        require __DIR__ . '/../../views/planeacion/crear_bolsa.php';
    }

    // Alias legacy para compatibilidad de rutas antiguas
    public function crearBolsa() {
        $this->crearBagCode();
    }

    public function guardarBagCode() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarBagCodes");
            exit;
        }

        // Protección de flujo: si llega bag_code_id desde el formulario,
        // esta solicitud viene de edición y debe actualizar, no crear.
        if (!empty($_POST['bag_code_id'])) {
            $this->actualizarBagCode();
            return;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/BagCodeModel.php';

        $toNullableFloat = function ($value) {
            return ($value === '' || $value === null) ? null : (float)$value;
        };

        $codigo = trim((string)($_POST['codigo'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        $tipo_bolsa = trim((string)($_POST['tipo_bolsa'] ?? ''));
        $nuevo_tipo_bolsa = trim((string)($_POST['nuevo_tipo_bolsa'] ?? ''));
        if ($tipo_bolsa === '__NUEVO__') {
            $tipo_bolsa = $nuevo_tipo_bolsa;
        }
        $tipo_bolsa = strtoupper((string)$tipo_bolsa);
        $tipo_bolsa = preg_replace('/[^A-Z0-9]+/', '_', $tipo_bolsa);
        $tipo_bolsa = trim((string)$tipo_bolsa, '_');
        $tipo_material = trim((string)($_POST['tipo_material'] ?? ''));
        $tipo_material = $tipo_material !== '' ? $tipo_material : null;
        $medida = trim((string)($_POST['medida'] ?? ''));
        $medida = $medida !== '' ? $medida : null;
        $ancho = $toNullableFloat($_POST['ancho'] ?? null);
        $largo = $toNullableFloat($_POST['largo'] ?? null);
        $calibre = $toNullableFloat($_POST['calibre'] ?? null);
        $espesor = $toNullableFloat($_POST['espesor'] ?? null);
        $fuelle = trim((string)($_POST['fuelle'] ?? ''));
        $fuelle = $fuelle !== '' ? $fuelle : null;
        $cantidad = !empty($_POST['cantidad']) ? (int)$_POST['cantidad'] : 100;
        $peso_kg = !empty($_POST['peso_kg']) ? (float)$_POST['peso_kg'] : null;
        $peso_unitario_g = !empty($_POST['peso_unitario_g']) ? (float)$_POST['peso_unitario_g'] : null;
        $aditivos = trim((string)($_POST['aditivos'] ?? ''));
        $aditivos = $aditivos !== '' ? $aditivos : null;
        $porcentaje_aditivo = !empty($_POST['porcentaje_aditivo']) ? (float)$_POST['porcentaje_aditivo'] : null;
        $color = trim((string)($_POST['color'] ?? ''));
        $color = $color !== '' ? $color : null;
        $porcentaje_color = !empty($_POST['porcentaje_color']) ? (float)$_POST['porcentaje_color'] : null;
        $tipo_proceso = $_POST['tipo_proceso'] ?? 'EXTRUSION';
        $tipo_uso = trim((string)($_POST['tipo_uso'] ?? ''));
        $tipo_uso = $tipo_uso !== '' ? $tipo_uso : null;
        $unidad_medida = $_POST['unidad_medida'] ?? 'PIEZAS';

        if ($codigo === '' || $descripcion === '') {
            $_SESSION['flash_error'] = 'Código y descripción son obligatorios.';
            header("Location: index.php?action=crearBagCode");
            exit;
        }

        if (($tipo_bolsa === '' || $tipo_bolsa === null) && !empty($_POST['tipo_bolsa'])) {
            $_SESSION['flash_error'] = 'Ingresa un nombre válido para el nuevo tipo de bolsa.';
            header("Location: index.php?action=crearBagCode");
            exit;
        }

        $model = new BagCodeModel();
        try {
            if ($model->getByCodigo($codigo)) {
                $_SESSION['flash_error'] = "Ya existe el código de bolsa '{$codigo}'.";
                header("Location: index.php?action=crearBagCode");
                exit;
            }

            $createdId = $model->create(
                $codigo, $descripcion, $tipo_bolsa !== '' ? $tipo_bolsa : null, $medida, $ancho, $calibre, $espesor,
                $cantidad, $aditivos, $tipo_proceso, $unidad_medida, $tipo_material, $largo,
                $peso_kg, $peso_unitario_g, $porcentaje_aditivo, $color, $porcentaje_color,
                $tipo_uso, $fuelle
            );

            if (!$createdId) {
                throw new RuntimeException('No se pudo crear el código de bolsa.');
            }

            $_SESSION['flash_success'] = "✓ Código de bolsa '{$codigo}' creado exitosamente";
            header("Location: index.php?action=listarBagCodes");
            exit;
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Error al guardar la bolsa: ' . $e->getMessage();
            header("Location: index.php?action=crearBagCode");
            exit;
        }
    }

    public function editarBagCode() {
        require_once __DIR__ . '/../models/BagCodeModel.php';
        $id = $_GET['id'] ?? null;
        if (!$id) die('ID requerido');

        $model = new BagCodeModel();
        $bag_code = $model->getById($id);
        $inventory = $model->getInventory($id);

        require __DIR__ . '/../../views/planeacion/editar_bolsa.php';
    }

    // Alias legacy para compatibilidad de rutas antiguas
    public function editarBolsa() {
        $this->editarBagCode();
    }

    public function actualizarBagCode() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarBagCodes");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/BagCodeModel.php';

        $toNullableFloat = function ($value) {
            return ($value === '' || $value === null) ? null : (float)$value;
        };

        $id = $_POST['bag_code_id'] ?? null;
        $codigo = trim((string)($_POST['codigo'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        $tipo_bolsa = trim((string)($_POST['tipo_bolsa'] ?? ''));
        $nuevo_tipo_bolsa = trim((string)($_POST['nuevo_tipo_bolsa'] ?? ''));
        if ($tipo_bolsa === '__NUEVO__') {
            $tipo_bolsa = $nuevo_tipo_bolsa;
        }
        $tipo_bolsa = strtoupper((string)$tipo_bolsa);
        $tipo_bolsa = preg_replace('/[^A-Z0-9]+/', '_', $tipo_bolsa);
        $tipo_bolsa = trim((string)$tipo_bolsa, '_');
        $medida = trim((string)($_POST['medida'] ?? ''));
        $medida = $medida !== '' ? $medida : null;
        $ancho = $toNullableFloat($_POST['ancho'] ?? null);
        $calibre = $toNullableFloat($_POST['calibre'] ?? null);
        $espesor = $toNullableFloat($_POST['espesor'] ?? null);
        $fuelle = trim((string)($_POST['fuelle'] ?? ''));
        $fuelle = $fuelle !== '' ? $fuelle : null;
        $cantidad = !empty($_POST['cantidad']) ? (int)$_POST['cantidad'] : 100;
        $aditivos = trim((string)($_POST['aditivos'] ?? ''));
        $aditivos = $aditivos !== '' ? $aditivos : null;
        $tipo_proceso = $_POST['tipo_proceso'] ?? 'EXTRUSION';
        $unidad_medida = $_POST['unidad_medida'] ?? 'PIEZAS';
        
        // Nuevos campos de especificaciones
        $tipo_material = trim((string)($_POST['tipo_material'] ?? ''));
        $tipo_material = $tipo_material !== '' ? $tipo_material : null;
        $largo = $toNullableFloat($_POST['largo'] ?? null);
        $peso_kg = !empty($_POST['peso_kg']) ? (float)$_POST['peso_kg'] : null;
        $peso_unitario_g = !empty($_POST['peso_unitario_g']) ? (float)$_POST['peso_unitario_g'] : null;
        $porcentaje_aditivo = !empty($_POST['porcentaje_aditivo']) ? (float)$_POST['porcentaje_aditivo'] : null;
        $color = trim((string)($_POST['color'] ?? ''));
        $color = $color !== '' ? $color : null;
        $porcentaje_color = !empty($_POST['porcentaje_color']) ? (float)$_POST['porcentaje_color'] : null;
        $tipo_uso = trim((string)($_POST['tipo_uso'] ?? ''));
        $tipo_uso = $tipo_uso !== '' ? $tipo_uso : null;

        if (!$id || $codigo === '' || $descripcion === '') {
            $_SESSION['flash_error'] = 'Datos incompletos para actualizar la bolsa.';
            header("Location: index.php?action=editarBagCode&id=" . urlencode((string)$id));
            exit;
        }

        if (($tipo_bolsa === '' || $tipo_bolsa === null) && !empty($_POST['tipo_bolsa'])) {
            $_SESSION['flash_error'] = 'Ingresa un nombre válido para el nuevo tipo de bolsa.';
            header("Location: index.php?action=editarBagCode&id=" . urlencode((string)$id));
            exit;
        }

        $model = new BagCodeModel();
        try {
            $updated = $model->update(
                $id,
                $codigo,
                $descripcion,
                $tipo_bolsa !== '' ? $tipo_bolsa : null,
                $medida,
                $ancho,
                $calibre,
                $espesor,
                $cantidad,
                $aditivos,
                $tipo_proceso,
                $unidad_medida,
                $tipo_material,
                $largo,
                $peso_kg,
                $peso_unitario_g,
                $porcentaje_aditivo,
                $color,
                $porcentaje_color,
                $tipo_uso,
                $fuelle
            );

            if (!$updated) {
                throw new RuntimeException('No se pudo actualizar el código de bolsa.');
            }

            $_SESSION['flash_success'] = "✓ Bolsa '{$codigo}' actualizada correctamente";
            header("Location: index.php?action=listarBagCodes");
            exit;
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Error al actualizar la bolsa: ' . $e->getMessage();
            header("Location: index.php?action=editarBagCode&id=" . urlencode((string)$id));
            exit;
        }
    }

    // Alias legacy para compatibilidad de rutas antiguas
    public function actualizarBolsa() {
        $this->actualizarBagCode();
    }

    public function eliminarBagCode() {
        require_once __DIR__ . '/../models/BagCodeModel.php';
        $id = $_GET['id'] ?? null;
        if (!$id) die('ID requerido');

        $model = new BagCodeModel();
        $model->delete($id);

        header("Location: index.php?action=listarBagCodes");
        exit;
    }

    // Alias legacy para compatibilidad de rutas antiguas
    public function eliminarBolsa() {
        $this->eliminarBagCode();
    }

    // Alias legacy para compatibilidad de rutas antiguas
    public function listarBolsas() {
        $this->listarBagCodes();
    }

    public function guardarPlaneacion() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=planeacion");
            exit;
        }

        $customer_id = $_POST['customer_id'] ?? null;
        $bag_code_id = $_POST['bag_code_id'] ?? null;
        $codigo = $_POST['codigo'] ?? null;
        $cantidad_planeada = !empty($_POST['cantidad_planeada']) ? (float)$_POST['cantidad_planeada'] : null;
        $unidad_medida = strtoupper(trim((string)($_POST['unidad_medida'] ?? $_POST['unidadSelect'] ?? '')));
        $medida = $_POST['medida'] ?? '';
        $aditivos = $_POST['aditivos'] ?? '';
        $tipo_proceso = $_POST['tipo_proceso'] ?? 'EXTRUSION';
        $fecha_produccion = $_POST['fecha_produccion'] ?? date('Y-m-d');
        $fecha_entrega = $_POST['fecha_entrega'] ?? null;
        $observaciones = $_POST['observaciones'] ?? '';

        if (!$cantidad_planeada || !$fecha_entrega || !$customer_id) {
            die('Faltan datos requeridos');
        }

        $machine_extrusion_id = !empty($_POST['machine_extrusion_id']) ? $_POST['machine_extrusion_id'] : null;
        $machine_sellado_id = !empty($_POST['machine_sellado_id']) ? $_POST['machine_sellado_id'] : null;

        $model = new ProductionModel();
        try {
            $work_order_id = $model->guardarPlaneacion($codigo, $customer_id, $bag_code_id, $cantidad_planeada, $medida, 
                        $aditivos, $tipo_proceso, $fecha_produccion, $fecha_entrega, $observaciones,
                        $machine_extrusion_id, $machine_sellado_id, $unidad_medida);
            
            // Registrar en auditoría
            require_once __DIR__ . '/../models/AuditLogModel.php';
            $auditModel = new AuditLogModel();
            $auditModel->registrarCambio('work_orders', $work_order_id, 'CREATE', 
                "Nueva orden de producción creada: {$codigo}");
            
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['flash_success'] = "Orden de producción '{$codigo}' creada exitosamente";
            header("Location: index.php?action=trazabilidad");
        } catch (Exception $e) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['flash_error'] = 'Error al crear orden: ' . htmlspecialchars($e->getMessage());
            header("Location: index.php?action=planeacion");
        }
        exit;
    }
    
    public function editarPlaneacion()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=trazabilidad');
            exit;
        }
        $model = new ProductionModel();
        $orden = $model->getOrdenById($id);
        require_once __DIR__ . '/../models/BagCodeModel.php';
        $bagModel = new BagCodeModel();
        $bags = $bagModel->getAll();
        $customerModel = new CustomerModel();
        $customers = $customerModel->getAll();
        $machineModel = new MachineModel();
        $machines = $machineModel->getAll();
        // Cargar operaciones para extraer asignaciones de máquinas (Extrusión / Sellado)
        $ops = $model->getOperationsByWorkOrder($id);
        $orden['machine_extrusion_id'] = $orden['machine_extrusion_id'] ?? null;
        $orden['machine_sellado_id'] = $orden['machine_sellado_id'] ?? null;
        $orden['machine_extrusion_nombre'] = $orden['machine_extrusion_nombre'] ?? null;
        $orden['machine_sellado_nombre'] = $orden['machine_sellado_nombre'] ?? null;
        foreach ($ops as $op) {
            $name = strtolower($op['nombre_operacion'] ?? '');
            $opMachineId = $op['machine_id'] ?? null;
            if (strpos($name, 'extrusi') !== false) {
                $orden['machine_extrusion_id'] = $opMachineId;
                if (!empty($opMachineId)) {
                    $m = $machineModel->getById($opMachineId);
                    $orden['machine_extrusion_nombre'] = $m ? ($m['nombre'] ?? null) : null;
                }
            }
            if (strpos($name, 'sellad') !== false) {
                $orden['machine_sellado_id'] = $opMachineId;
                if (!empty($opMachineId)) {
                    $m2 = $machineModel->getById($opMachineId);
                    $orden['machine_sellado_nombre'] = $m2 ? ($m2['nombre'] ?? null) : null;
                }
            }
        }
        require __DIR__ . '/../../views/planeacion/editar.php';
    }
    
    public function actualizarPlaneacion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=trazabilidad');
            exit;
        }
        $id = $_POST['work_order_id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=trazabilidad');
            exit;
        }
        $data = [
            'customer_id' => $_POST['customer_id'] ?? null,
            'bag_code_id' => $_POST['bag_code_id'] ?? null,
            'producto' => $_POST['producto'] ?? '',
            'medida' => $_POST['medida'] ?? '',
            'cantidad_planeada' => !empty($_POST['cantidad_planeada']) ? (float)$_POST['cantidad_planeada'] : 0,
            'unidad_medida' => strtoupper(trim((string)($_POST['unidad_medida'] ?? ''))),
            'fecha_produccion' => $_POST['fecha_produccion'] ?? null,
            'fecha_entrega' => $_POST['fecha_entrega'] ?? null,
            'observaciones' => $_POST['observaciones'] ?? '',
            'prioridad' => !empty($_POST['prioridad']) ? (int)$_POST['prioridad'] : 3,
            'tipo_proceso' => $_POST['tipo_proceso'] ?? 'EXTRUSION_SELLADO',
            'machine_extrusion_id' => !empty($_POST['machine_extrusion_id']) ? $_POST['machine_extrusion_id'] : null,
            'machine_sellado_id' => !empty($_POST['machine_sellado_id']) ? $_POST['machine_sellado_id'] : null,
        ];
        $model = new ProductionModel();
        $model->actualizarPlaneacion($id, $data);

        require_once __DIR__ . '/../models/AuditLogModel.php';
        $auditModel = new AuditLogModel();
        $auditModel->registrarCambio(
            'work_orders',
            $id,
            'UPDATE',
            'Orden de producción actualizada',
            [
                'tipo_proceso' => $data['tipo_proceso'] ?? null,
                'cantidad_planeada' => $data['cantidad_planeada'] ?? null,
                'fecha_entrega' => $data['fecha_entrega'] ?? null,
                'prioridad' => $data['prioridad'] ?? null,
            ]
        );

        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash_success'] = "Orden actualizada correctamente";
        header('Location: index.php?action=trazabilidad');
        exit;
    }

    public function desactivarPlaneacion()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=trazabilidad');
            exit;
        }
        $model = new ProductionModel();
        $orden = $model->getOrdenById($id);
        $model->desactivarOrden($id);
        
        // Registrar en auditoría
        require_once __DIR__ . '/../models/AuditLogModel.php';
        $auditModel = new AuditLogModel();
        $auditModel->registrarCambio('work_orders', $id, 'DEACTIVATE', 
            'Orden ' . ($orden['codigo'] ?? 'ID:' . $id) . ' desactivada');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash_warning'] = "Orden desactivada";
        header('Location: index.php?action=trazabilidad');
        exit;
    }

    public function activarPlaneacion()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=trazabilidad');
            exit;
        }
        $model = new ProductionModel();
        $orden = $model->getOrdenById($id);
        $model->activarOrden($id);
        
        // Registrar en auditoría
        require_once __DIR__ . '/../models/AuditLogModel.php';
        $auditModel = new AuditLogModel();
        $auditModel->registrarCambio('work_orders', $id, 'ACTIVATE', 
            'Orden ' . ($orden['codigo'] ?? 'ID:' . $id) . ' reactivada');
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash_success'] = "Orden reactivada";
        header('Location: index.php?action=trazabilidad');
        exit;
    }

    public function enviarDirectamentePlaneacion()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=trazabilidad');
            exit;
        }

        $model = new ProductionModel();
        $ok = $model->enviarDirectamente($id);

        if (session_status() === PHP_SESSION_NONE) session_start();
        if ($ok) {
            $_SESSION['flash_success'] = "Orden marcada como urgente y enviada a producción.";
        } else {
            $_SESSION['flash_error'] = "No se pudo enviar directo la orden.";
        }

        header('Location: index.php?action=trazabilidad');
        exit;
    }

    public function quitarUrgentePlaneacion()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?action=trazabilidad');
            exit;
        }

        $model = new ProductionModel();
        $ok = $model->quitarUrgente($id);

        if (session_status() === PHP_SESSION_NONE) session_start();
        if ($ok) {
            $_SESSION['flash_success'] = "Se revirtió el estado urgente de la orden.";
        } else {
            $_SESSION['flash_error'] = "No se pudo revertir el estado urgente.";
        }

        header('Location: index.php?action=trazabilidad');
        exit;
    }

    /* ===== CLIENTES ===== */
    public function listarClientes() {
        $model = new CustomerModel();
        $clientes = $model->getAll();
        require __DIR__ . '/../../views/clientes/listar.php';
    }

    public function crearCliente() {
        require __DIR__ . '/../../views/clientes/crear.php';
    }

    public function guardarCliente() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?controller=Production&action=listarClientes");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        $nombre = $_POST['nombre'] ?? null;
        $email = $_POST['email'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        $direccion = $_POST['direccion'] ?? null;
        $contacto = $_POST['contacto'] ?? null;
        $notes = $_POST['notes'] ?? null;
        $shippingAddresses = $this->extractShippingAddressesFromPost($_POST);

        if (!$nombre) die('El nombre es requerido');

        $model = new CustomerModel();

        try {
            $result = $model->create($nombre, $email, $telefono, $direccion, $contacto, $notes, $shippingAddresses);

            if (!$result) {
                throw new RuntimeException('No se pudo guardar el cliente.');
            }

            $_SESSION['flash_success'] = 'Cliente guardado correctamente.';
            header("Location: index.php?controller=Production&action=listarClientes");
            exit;
        } catch (Throwable $e) {
            error_log('guardarCliente error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Error al guardar cliente: ' . $e->getMessage();
            header("Location: index.php?controller=Production&action=crearCliente");
            exit;
        }
    }

    public function editarCliente() {
        $cust_id = $_GET['id'] ?? null;
        if (!$cust_id) die('ID requerido');

        $model = new CustomerModel();
        $cliente = $model->getById($cust_id);
        require __DIR__ . '/../../views/clientes/editar.php';
    }

    public function actualizarCliente() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /intranet/index.php?controller=Production&action=listarClientes");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        $cust_id = $_POST['customer_id'] ?? null;
        $nombre = $_POST['nombre'] ?? null;
        $email = $_POST['email'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        $direccion = $_POST['direccion'] ?? null;
        $contacto = $_POST['contacto'] ?? null;
        $notes = $_POST['notes'] ?? null;
        $shippingAddresses = $this->extractShippingAddressesFromPost($_POST);

        if (!$cust_id || !$nombre) die('Datos incompletos');

        $model = new CustomerModel();

        try {
            $ok = $model->update($cust_id, $nombre, $email, $telefono, $direccion, $contacto, $notes, $shippingAddresses);
            if (!$ok) {
                throw new RuntimeException('No se pudo actualizar el cliente.');
            }

            $_SESSION['flash_success'] = 'Cliente actualizado correctamente.';
            header("Location: /intranet/index.php?controller=Production&action=listarClientes");
            exit;
        } catch (Throwable $e) {
            error_log('actualizarCliente error: ' . $e->getMessage());
            $_SESSION['flash_error'] = 'Error al actualizar cliente: ' . $e->getMessage();
            header("Location: /intranet/index.php?controller=Production&action=editarCliente&id=" . urlencode((string)$cust_id));
            exit;
        }
    }

    public function eliminarCliente() {
        $cust_id = $_GET['id'] ?? null;
        if (!$cust_id) die('ID requerido');

        $model = new CustomerModel();
        $model->delete($cust_id);

        header("Location: /intranet/index.php?controller=Production&action=listarClientes");
        exit;
    }

    private function extractShippingAddressesFromPost(array $post): array {
        $contactos = isset($post['shipping_contacto']) && is_array($post['shipping_contacto']) ? $post['shipping_contacto'] : [];
        $telefonos = isset($post['shipping_telefono']) && is_array($post['shipping_telefono']) ? $post['shipping_telefono'] : [];
        $emails = isset($post['shipping_email']) && is_array($post['shipping_email']) ? $post['shipping_email'] : [];
        $direcciones = isset($post['shipping_direccion']) && is_array($post['shipping_direccion']) ? $post['shipping_direccion'] : [];

        $total = max(count($contactos), count($telefonos), count($emails), count($direcciones));
        $addresses = [];

        for ($i = 0; $i < $total; $i++) {
            $contacto = trim((string)($contactos[$i] ?? ''));
            $telefono = trim((string)($telefonos[$i] ?? ''));
            $email = trim((string)($emails[$i] ?? ''));
            $direccion = trim((string)($direcciones[$i] ?? ''));

            if ($contacto === '' && $telefono === '' && $email === '' && $direccion === '') {
                continue;
            }

            $addresses[] = [
                'contacto' => $contacto,
                'telefono' => $telefono,
                'email' => $email,
                'direccion' => $direccion,
            ];
        }

        return $addresses;
    }

    /* ===== MÁQUINAS ===== */
    public function listarMaquinas() {
        $machineModel = new MachineModel();
        $wcModel = new WorkCenterModel();
        $centros = $wcModel->getActivos();
        
        $filtro_centro = $_GET['centro'] ?? null;
        
        if ($filtro_centro) {
            $maquinas = $machineModel->getByWorkCenter($filtro_centro);
        } else {
            $maquinas = $machineModel->getAll();
        }
        
        require __DIR__ . '/../../views/maquinas/listar.php';
    }

    public function crearMaquina() {
        $wcModel = new WorkCenterModel();
        $centros = $wcModel->getActivos();
        require __DIR__ . '/../../views/maquinas/crear.php';
    }

    public function guardarMaquina() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarMaquinas");
            exit;
        }

        $work_center_id = $_POST['work_center_id'] ?? null;
        $nombre = $_POST['nombre'] ?? null;
        $modelo = $_POST['modelo'] ?? null;
        $serie = $_POST['serie'] ?? null;

        if (!$work_center_id || !$nombre) die('Datos incompletos');

        $model = new MachineModel();
        $machine_id = $model->create($work_center_id, $nombre, $modelo, $serie);

        if ($machine_id) {
            $this->conn = new Database();
            $pdo = $this->conn->connect();
            $pdo->prepare("INSERT INTO machine_indicators(machine_id) VALUES (?)")->execute([$machine_id]);
        }

        header("Location: index.php?action=listarMaquinas");
        exit;
    }

    public function editarMaquina() {
        $maq_id = $_GET['id'] ?? null;
        if (!$maq_id) die('ID requerido');

        $model = new MachineModel();
        $maquina = $model->getById($maq_id);
        require __DIR__ . '/../../views/maquinas/editar.php';
    }

    public function actualizarMaquina() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarMaquinas");
            exit;
        }

        $maq_id = $_POST['machine_id'] ?? null;
        $nombre = $_POST['nombre'] ?? null;
        $modelo = $_POST['modelo'] ?? null;
        $serie = $_POST['serie'] ?? null;

        if (!$maq_id || !$nombre) die('Datos incompletos');

        $model = new MachineModel();
        $model->update($maq_id, $nombre, $modelo, $serie);

        header("Location: index.php?action=listarMaquinas");
        exit;
    }

    public function eliminarMaquina() {
        $maq_id = $_GET['id'] ?? null;
        if (!$maq_id) die('ID requerido');

        $model = new MachineModel();
        $model->delete($maq_id);

        header("Location: index.php?action=listarMaquinas");
        exit;
    }

    public function dashboardMaquina() {
        $maq_id = $_GET['id'] ?? null;
        if (!$maq_id) die('ID requerido');

        $model = new MachineModel();
        $maquina = $model->getById($maq_id);
        $indicadores = $model->getIndicators($maq_id);
        $ordenActiva = $model->getActiveOrderInMachine($maq_id);

        require __DIR__ . '/../../views/maquinas/dashboard.php';
    }

    public function editarIndicadores() {
        $maq_id = $_GET['id'] ?? null;
        if (!$maq_id) die('ID requerido');

        $model = new MachineModel();
        $maquina = $model->getById($maq_id);
        $indicadores = $model->getIndicators($maq_id);

        require __DIR__ . '/../../views/maquinas/editar_indicadores.php';
    }

    public function guardarIndicadores() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarMaquinas");
            exit;
        }

        $maq_id = $_POST['machine_id'] ?? null;
        $horas_trabajadas = $_POST['horas_trabajadas'] ?? 0;
        $horas_mantenimiento = $_POST['horas_mantenimiento'] ?? 0;
        $velocidad_promedio = $_POST['velocidad_promedio'] ?? 0;
        $producion_total = $_POST['producion_total'] ?? 0;
        $defectos_totales = $_POST['defectos_totales'] ?? 0;

        if (!$maq_id) die('ID de máquina requerido');

        $model = new MachineModel();
        $model->actualizarIndicadores($maq_id, $horas_trabajadas, $horas_mantenimiento, $velocidad_promedio, $producion_total, $defectos_totales);

        header("Location: index.php?action=dashboardMaquina&id=" . $maq_id);
        exit;
    }

    public function subirFoto() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarMaquinas");
            exit;
        }

        $maq_id = $_POST['machine_id'] ?? null;
        if (!$maq_id) die('ID de máquina requerido');

        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            die('Error al subir la foto');
        }

        $file = $_FILES['foto'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'maquina_' . $maq_id . '_' . time() . '.' . $ext;
        $upload_dir = '../public/uploads/';
        $upload_path = $upload_dir . $filename;

        // Crear directorio si no existe
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Validar extensión
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            die('Formato de archivo no permitido');
        }

        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            $model = new MachineModel();
            $model->actualizarFoto($maq_id, 'uploads/' . $filename);

            header("Location: index.php?action=dashboardMaquina&id=" . $maq_id);
            exit;
        } else {
            die('Error al guardar la foto');
        }
    }

    /* ===== PRODUCCIÓN ===== */
    public function seleccionarCentro() {
        // Redirigir al Panel de Operadores (interfaz moderna)
        header("Location: index.php?action=panelOperadores");
        exit;
    }

    public function pendientes() {
        // Redirigir al Panel de Operadores (interfaz moderna)
        header("Location: index.php?action=panelOperadores");
        exit;
    }

    public function panelOperadores() {
        $model = new ProductionModel();
        $workCenterModel = new WorkCenterModel();
        $machineModel = new MachineModel();
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/BobinaModel.php';
        require_once __DIR__ . '/../models/CustomerModel.php';

        $centros = $workCenterModel->getActivos();
        
        // Build panelData with machines grouped by work center
        $panelData = [];
        if (is_array($centros)) {
            foreach ($centros as $c) {
                $center_id = $c['work_center_id'] ?? $c['center_id'] ?? null;
                $center_nombre = $c['nombre'] ?? $c['center_nombre'] ?? 'Centro';

                // Excluir centros que no forman parte de los procesos activos del panel.
                $centerNombreUpper = strtoupper(trim((string)$center_nombre));
                if (in_array($centerNombreUpper, ['CORTE', 'EMPAQUE', 'CORTE Y EMPAQUE'], true)) {
                    continue;
                }
                
                // Get machines for this work center
                $maquinas = [];
                if ($center_id) {
                    $pendientesCentro = $model->getPendientesPorCentro($center_id);
                    $maquinas_raw = $machineModel->getByWorkCenter($center_id);
                    if (is_array($maquinas_raw)) {
                        foreach ($maquinas_raw as $maq) {
                            $machine_id = $maq['machine_id'] ?? null;

                            $ordenesDisponibles = [];
                            if (is_array($pendientesCentro)) {
                                foreach ($pendientesCentro as $ordenPendiente) {
                                    $ordenMachineId = $ordenPendiente['machine_id'] ?? null;
                                    // Si la orden no tiene máquina asignada, mostrarla en cualquier máquina del centro.
                                    if ($ordenMachineId === null || $ordenMachineId === '' || (int)$ordenMachineId === (int)$machine_id) {
                                        $ordenesDisponibles[] = $ordenPendiente;
                                    }
                                }
                            }

                            $maquinas[] = [
                                'machine_id' => $machine_id,
                                'nombre' => $maq['nombre'] ?? 'Máquina desconocida',
                                'modelo' => $maq['modelo'] ?? null,
                                'serie' => $maq['serie'] ?? null,
                                'estado_maquina' => $machine_id ? $machineModel->getCurrentStatus($machine_id) : 'NO PROGRAMADO',
                                'ordenes_disponibles' => $ordenesDisponibles
                            ];
                        }
                    }
                }
                
                $panelData[] = [
                    'center_id' => $center_id,
                    'center_nombre' => $center_nombre,
                    'maquinas' => $maquinas
                ];
            }
        }

        $rawMaterialModel = new RawMaterialModel();
        $bobinaModel = new BobinaModel();

        $costalesDisponibles = $rawMaterialModel->getAllActivos();
        $bobinasDisponibles = $bobinaModel->getBobinasDisponibles();

        require BASE_PATH . '/views/produccion/panel_operadores.php';
    }

    public function guardarProduccion() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) session_start();

            $operation_id = $_POST['operation_id'] ?? null;
            $lot_id = $_POST['lot_id'] ?? null;
            $cantidadInput = $_POST['cantidad'] ?? null;
            $cantidadBruta = is_numeric($cantidadInput) ? (float)$cantidadInput : 0.0;
            $mermaInput = $_POST['merma'] ?? 0;
            $merma = is_numeric($mermaInput) ? (float)$mermaInput : 0.0;
            $observaciones = $_POST['observaciones'] ?? '';
            $tipo_proceso = strtoupper(trim((string)($_POST['tipo_proceso'] ?? '')));

            if ($merma < 0) {
                $merma = 0;
            }

            // La merma se interpreta en unidades absolutas (kg o piezas), nunca en porcentaje.
            // Cantidad registrada se guarda tal cual.
            // Para consumo de serial, la merma siempre se incluye de forma automatica.
            $cantidad = round($cantidadBruta, 3);
            $cantidadParaSerial = round($cantidad + $merma, 3);

            // lot_id es opcional; el modelo valida si existe y usa NULL cuando no aplica.
            if (!$operation_id || $cantidadBruta <= 0) {
                die('Datos incompletos');
            }

            // Tomar siempre el usuario autenticado de la sesion para trazabilidad real.
            $sessionUserId = $_SESSION['user_id'] ?? null;
            $sessionUserName = trim((string)($_SESSION['user_name'] ?? ''));
            if ($sessionUserName === '') {
                $nombre = trim((string)($_SESSION['user_nombre'] ?? ''));
                $apellido = trim((string)($_SESSION['user_apellido'] ?? ''));
                $sessionUserName = trim($nombre . ' ' . $apellido);
            }
            if ($sessionUserName === '') {
                $sessionUserName = trim((string)($_SESSION['user_email'] ?? ''));
            }
            if ($sessionUserName === '') {
                $sessionUserName = 'USUARIO_' . (string)($sessionUserId ?? 'SISTEMA');
            }
            $usuario_registro = $sessionUserId ? ($sessionUserName . ' (ID:' . $sessionUserId . ')') : $sessionUserName;

            // Si se indicó una máquina en el formulario, asignarla a la operación e incrementar horas automáticamente
            $selected_machine_id = $_POST['machine_id'] ?? null;
            if ($selected_machine_id) {
                 require_once __DIR__ . '/../config/database.php';
                require_once __DIR__ . '/../models/MachineModel.php';
                $db = new Database();
                $conn = $db->connect();
                $stmt = $conn->prepare("UPDATE operations SET machine_id = ? WHERE operation_id = ?");
                $stmt->execute([(int)$selected_machine_id, (int)$operation_id]);

                // Calcular horas a incrementar: cantidad / velocidad_promedio (si existe) o cantidad / 100 como default
                $machineModel = new MachineModel();
                $indicators = $machineModel->getIndicators($selected_machine_id);
                $horas_a_sumar = (float)$cantidadBruta / 100; // default: 1 hora por 100 unidades
                if ($indicators && $indicators['velocidad_promedio'] > 0) {
                    $horas_a_sumar = (float)$cantidadBruta / $indicators['velocidad_promedio'];
                }
                // Incrementar horas_trabajadas
                $machineModel->incrementarHoras($selected_machine_id, $horas_a_sumar);
            }

            $model = new ProductionModel();
            $work_order_id = !empty($_POST['work_order_id']) ? $_POST['work_order_id'] : null;

            $mezclaItems = [];
            $consumoPorBag = [];
            if ($tipo_proceso === 'EXTRUSION') {
                require_once __DIR__ . '/../models/RawMaterialModel.php';
                $rawMaterialModel = new RawMaterialModel();

                $mezclaBags = $_POST['mezcla_bag'] ?? [];
                $mezclaPcts = $_POST['mezcla_pct'] ?? [];
                $mezclaKgs = $_POST['mezcla_kg'] ?? [];
                $mezclaTipos = $_POST['mezcla_tipo'] ?? [];

                // Compatibilidad con formularios antiguos
                if (!is_array($mezclaBags) || !is_array($mezclaPcts) || count($mezclaBags) === 0) {
                    $mezclaBags = [];
                    $mezclaPcts = [];
                    $mezclaKgs = [];
                    $mezclaTipos = [];
                    $tiposLegacy = ['baja', 'lineal', 'alta', 'aditivo'];
                    foreach ($tiposLegacy as $tipoLegacy) {
                        $mezclaBags[] = $_POST['mezcla_bag_' . $tipoLegacy] ?? null;
                        $mezclaPcts[] = $_POST['mezcla_pct_' . $tipoLegacy] ?? null;
                        $mezclaKgs[] = null;
                        $mezclaTipos[] = strtoupper($tipoLegacy);
                    }
                }

                if (is_array($mezclaBags) && is_array($mezclaPcts)) {
                    $totalRows = min(count($mezclaBags), count($mezclaPcts));
                    for ($i = 0; $i < $totalRows; $i++) {
                        $bag_id = (int)($mezclaBags[$i] ?? 0);
                        $pct = (float)($mezclaPcts[$i] ?? 0);
                        $kgCapturado = (float)($mezclaKgs[$i] ?? 0);
                        $tipoFila = strtoupper(trim((string)($mezclaTipos[$i] ?? 'MATERIAL')));

                        if ($pct <= 0 && $kgCapturado > 0 && $cantidad > 0) {
                            $pct = round(($kgCapturado / (float)$cantidad) * 100, 4);
                        }

                        if ($bag_id > 0 && $pct > 0) {
                            $kgBase = round(((float)$cantidad * $pct) / 100, 3);
                            $kgMerma = 0.0;
                            $kg = round($kgBase, 3);
                            if ($kg <= 0) {
                                continue;
                            }

                            $costal = $rawMaterialModel->getById($bag_id);
                            if (!$costal) {
                                $_SESSION['flash_error'] = 'Costal seleccionado no encontrado para ' . ($tipoFila !== '' ? $tipoFila : 'MATERIAL') . '.';
                                header("Location: index.php?action=panelOperadores");
                                exit;
                            }

                            if (!isset($consumoPorBag[$bag_id])) {
                                $consumoPorBag[$bag_id] = [
                                    'kg' => 0.0,
                                    'kg_base' => 0.0,
                                    'kg_merma' => 0.0,
                                    'serial' => $costal['serial'] ?? ('ID ' . $bag_id),
                                    'tipo_material' => strtoupper(trim((string)($costal['tipo_material'] ?? $tipoFila))),
                                    'disponible' => (float)($costal['peso_disponible'] ?? 0),
                                ];
                            }
                            $consumoPorBag[$bag_id]['kg'] += $kg;
                            $consumoPorBag[$bag_id]['kg_base'] += $kgBase;
                            $consumoPorBag[$bag_id]['kg_merma'] += $kgMerma;

                            $mezclaItems[] = [
                                'bag_id' => $bag_id,
                                'porcentaje' => $pct,
                                'peso_kg' => $kg,
                            ];
                        }
                    }
                }

                // Repartir la merma de forma pareja entre los materiales/seriales usados.
                if ($merma > 0 && !empty($consumoPorBag)) {
                    $bagIds = array_keys($consumoPorBag);
                    $totalBags = count($bagIds);
                    $baseShare = floor(((float)$merma / $totalBags) * 1000) / 1000;
                    $acumulada = 0.0;

                    foreach ($bagIds as $idx => $bagIdMerma) {
                        $esUltimo = ($idx === $totalBags - 1);
                        $share = $esUltimo
                            ? round((float)$merma - $acumulada, 3)
                            : round($baseShare, 3);

                        $acumulada += $share;
                        $consumoPorBag[$bagIdMerma]['kg_merma'] += $share;
                        $consumoPorBag[$bagIdMerma]['kg'] += $share;
                    }
                }

                if (empty($mezclaItems)) {
                    $_SESSION['flash_error'] = 'Selecciona al menos un serial con kg mayor a 0 para EXTRUSION.';
                    header("Location: index.php?action=panelOperadores");
                    exit;
                }

                foreach ($consumoPorBag as $bagId => $info) {
                    if ($info['kg'] > $info['disponible']) {
                        $_SESSION['flash_error'] = sprintf(
                            'Material insuficiente en %s: requiere %.2f kg y solo hay %.2f kg.',
                            $info['serial'],
                            $info['kg'],
                            $info['disponible']
                        );
                        header("Location: index.php?action=panelOperadores");
                        exit;
                    }
                }
            }

            // Determinar disponibilidad automáticamente según reserva/inventario
            $material_disponible = 1;
            $bagPesoUnitarioG = null;
            if ($tipo_proceso !== 'EXTRUSION') {
                $material_disponible = 0;
                $wo = $model->getWorkOrderByOperation($operation_id);
                if ($wo && !empty($wo['bag_code_id'])) {
                require_once __DIR__ . '/../models/BagCodeModel.php';
                $bagModel = new BagCodeModel();
                $bagInfo = $bagModel->getById($wo['bag_code_id']);
                if (!empty($bagInfo['peso_unitario_g']) && (float)$bagInfo['peso_unitario_g'] > 0) {
                    $bagPesoUnitarioG = (float)$bagInfo['peso_unitario_g'];
                }
                $inv = $bagModel->getInventory($wo['bag_code_id']);
                if ($inv && $inv['cantidad_reservada'] >= (int)$cantidadBruta) {
                    $material_disponible = 1;
                } elseif ($inv && $inv['cantidad_disponible'] >= (int)$cantidadBruta) {
                    $material_disponible = 1;
                    $_SESSION['flash_error'] = 'No había reserva para esta orden; se usará material disponible. Revise inventario.';
                } else {
                    $material_disponible = 0;
                    $_SESSION['flash_error'] = 'Material insuficiente para registrar producción.';
                }
            }
            }

            $operation_output_id = $model->registrarProduccion($operation_id, $lot_id, $cantidad, $merma, $observaciones, $material_disponible, $selected_machine_id, $usuario_registro, $cantidadParaSerial);

            if ($tipo_proceso === 'EXTRUSION') {
                require_once __DIR__ . '/../models/RawMaterialModel.php';
                require_once __DIR__ . '/../models/BobinaModel.php';
                require_once __DIR__ . '/../config/database.php';
                $rawMaterialModel = new RawMaterialModel();
                $bobinaModel = new BobinaModel();

                $codigoBobina = $bobinaModel->generarCodigoBobina($selected_machine_id ?: null);
                $bobina_id = $bobinaModel->create(
                    $codigoBobina,
                    $work_order_id,
                    $operation_id,
                    $selected_machine_id ?: null,
                    (float)$cantidad,
                    null,
                    null,
                    null,
                    date('Y-m-d'),
                    date('H:i:s'),
                    null,
                    $usuario_registro,
                    'A',
                    null,
                    'Generada automaticamente desde panel de operadores (EXTRUSION)'
                );

                // Reintento con un nuevo consecutivo en caso de colision puntual.
                if (!$bobina_id) {
                    $codigoBobinaAlt = $bobinaModel->generarCodigoBobina($selected_machine_id ?: null);
                    $bobina_id = $bobinaModel->create(
                        $codigoBobinaAlt,
                        $work_order_id,
                        $operation_id,
                        $selected_machine_id ?: null,
                        (float)$cantidad,
                        null,
                        null,
                        null,
                        date('Y-m-d'),
                        date('H:i:s'),
                        null,
                        $usuario_registro,
                        'A',
                        null,
                        'Generada automaticamente desde panel de operadores (EXTRUSION) [REINTENTO]'
                    );
                }

                foreach ($consumoPorBag as $bagId => $info) {
                    $obsConsumo = sprintf(
                        'Consumo mezcla EXTRUSION [%s] (%s): base %.2f kg + merma %.2f kg = total %.2f kg',
                        $info['tipo_material'] !== '' ? $info['tipo_material'] : 'MATERIAL',
                        $info['serial'],
                        (float)$info['kg_base'],
                        (float)$info['kg_merma'],
                        (float)$info['kg']
                    );

                    $rawMaterialModel->consumir(
                        $bagId,
                        $info['kg'],
                        $bobina_id ?: null,
                        $work_order_id,
                        $operation_id,
                        $usuario_registro,
                        $obsConsumo
                    );
                }

                $db = new Database();
                $conn = $db->connect();
                try {
                    $check = $conn->prepare("SHOW TABLES LIKE 'production_mix'");
                    $check->execute();
                    if ($check->fetch(PDO::FETCH_NUM)) {
                        $stmtMix = $conn->prepare("INSERT INTO production_mix (operation_output_id, bag_id, porcentaje, peso_kg) VALUES (?, ?, ?, ?)");
                        foreach ($mezclaItems as $item) {
                            $stmtMix->execute([
                                $operation_output_id,
                                $item['bag_id'],
                                $item['porcentaje'],
                                $item['peso_kg']
                            ]);
                        }
                    }
                } catch (Exception $e) {
                    // Si no se puede registrar la mezcla, no bloquear el flujo principal.
                }

                if ($bobina_id) {
                    $_SESSION['imprimir_etiqueta_bobina_id'] = (int)$bobina_id;
                    $_SESSION['ultima_bobina_creada_id'] = (int)$bobina_id;
                } else {
                    $_SESSION['imprimir_etiqueta_output_id'] = $operation_output_id;
                }
            } else {
                require_once __DIR__ . '/../models/SerialSequenceModel.php';
                $serialModel = new SerialSequenceModel();
                $serialModel->getOrCreateFor('sellado', (int)$operation_output_id);
            }

            // Registrar consumo de costal si se proporcionó (cálculo automático)
            $bag_id = !empty($_POST['bag_id']) ? $_POST['bag_id'] : null;
            $unidadOperacion = strtoupper(trim((string)($_POST['unidad_medida'] ?? 'KG')));
            $factor_conversion = 1.0;
            if ($unidadOperacion === 'PIEZAS') {
                $factor_conversion = ($bagPesoUnitarioG !== null && $bagPesoUnitarioG > 0)
                    ? ((float)$bagPesoUnitarioG / 1000)
                    : 0.05;
            }
            $work_order_id = !empty($_POST['work_order_id']) ? $_POST['work_order_id'] : null;
            
            if ($tipo_proceso !== 'EXTRUSION' && $bag_id && $cantidad > 0) {
                // CÁLCULO AUTOMÁTICO: cantidad_consumida = cantidad_producida × factor_conversión
                $cantidad_consumida = floatval($cantidadParaSerial) * $factor_conversion;
                
                if ($cantidad_consumida > 0) {
                    require_once __DIR__ . '/../models/RawMaterialModel.php';
                    $rawMaterialModel = new RawMaterialModel();
                    
                    // Verificar que hay suficiente material disponible
                    $costal = $rawMaterialModel->getById($bag_id);
                    if ($costal && $costal['peso_disponible'] >= $cantidad_consumida) {
                        $unidad = ($unidadOperacion === 'PIEZAS') ? 'piezas' : 'kg';
                        
                        // Registrar el consumo del costal
                        $rawMaterialModel->consumir(
                            $bag_id,
                            $cantidad_consumida,
                            null, // bobina_id (no aplica en este contexto)
                            $work_order_id,
                            $operation_id,
                            $usuario_registro,
                            sprintf('Consumo automático: %.2f %s × %.3f kg/%s = %.2f kg', 
                                $cantidadParaSerial, $unidad, $factor_conversion, $unidad, $cantidad_consumida)
                        );
                    } else {
                        // Material insuficiente - registrar warning
                        if (session_status() === PHP_SESSION_NONE) session_start();
                        $_SESSION['flash_warning'] = sprintf(
                            'Advertencia: Se requieren %.2f kg pero solo hay %.2f kg disponibles en el costal %s', 
                            $cantidad_consumida, 
                            $costal['peso_disponible'] ?? 0,
                            $costal['codigo_master'] ?? 'desconocido'
                        );
                    }
                }
            }

            // Generar QR
            $qr_data = $this->generarQR($operation_id);

            // Notificar por WhatsApp si el inventario de materia prima queda en bajo/critico.
            $this->notificarStockBajoPorWhatsApp();

            header("Location: index.php?action=panelOperadores");
            exit;
        }
    }

    /* ===== ETIQUETAS ===== */
    public function etiquetasSellado() {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../config/qr_config.php';
        require_once __DIR__ . '/../models/SerialSequenceModel.php';

        $db = new Database();
        $conn = $db->connect();

        $tieneProductionMix = false;
        try {
            $check = $conn->prepare("SHOW TABLES LIKE 'production_mix'");
            $check->execute();
            $tieneProductionMix = (bool) $check->fetch(PDO::FETCH_NUM);
        } catch (Exception $e) {
            $tieneProductionMix = false;
        }

        if ($tieneProductionMix) {
            $sql = "
                SELECT
                    oo.operation_output_id AS output_id,
                    oo.cantidad_producida AS cantidad_generada,
                    o.fecha_creacion AS created_at,
                    wo.codigo AS orden_codigo,
                    wo.producto,
                    wo.cantidad_planeada,
                    wo.tipo_proceso,
                    COALESCE(bc.unidad_medida, 'PIEZAS') AS unidad_medida,
                    c.nombre AS cliente,
                    GROUP_CONCAT(DISTINCT rmb.codigo_master ORDER BY rmb.codigo_master SEPARATOR ' | ') AS costales_origen
                FROM operation_outputs oo
                INNER JOIN operations o ON oo.operation_id = o.operation_id
                INNER JOIN work_orders wo ON o.work_order_id = wo.work_order_id
                LEFT JOIN customers c ON wo.customer_id = c.customer_id
                LEFT JOIN bag_codes bc ON wo.bag_code_id = bc.bag_code_id
                LEFT JOIN production_mix pm ON pm.operation_output_id = oo.operation_output_id
                LEFT JOIN raw_material_bags rmb ON pm.bag_id = rmb.bag_id
                WHERE o.nombre_operacion LIKE '%Sellad%'
                GROUP BY oo.operation_output_id, oo.cantidad_producida, o.fecha_creacion, wo.codigo, wo.producto, wo.cantidad_planeada, wo.tipo_proceso, c.nombre, bc.unidad_medida
                ORDER BY o.fecha_creacion DESC
            ";
        } else {
            $sql = "
                SELECT
                    oo.operation_output_id AS output_id,
                    oo.cantidad_producida AS cantidad_generada,
                    o.fecha_creacion AS created_at,
                    wo.codigo AS orden_codigo,
                    wo.producto,
                    wo.cantidad_planeada,
                    wo.tipo_proceso,
                    COALESCE(bc.unidad_medida, 'PIEZAS') AS unidad_medida,
                    c.nombre AS cliente,
                    NULL AS costales_origen
                FROM operation_outputs oo
                INNER JOIN operations o ON oo.operation_id = o.operation_id
                INNER JOIN work_orders wo ON o.work_order_id = wo.work_order_id
                LEFT JOIN customers c ON wo.customer_id = c.customer_id
                LEFT JOIN bag_codes bc ON wo.bag_code_id = bc.bag_code_id
                WHERE o.nombre_operacion LIKE '%Sellad%'
                ORDER BY o.fecha_creacion DESC
            ";
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $etiquetas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $serialModel = new SerialSequenceModel();
        foreach ($etiquetas as &$et) {
            $et['etiqueta_serial'] = $serialModel->getOrCreateFor('sellado', (int)($et['output_id'] ?? 0));
        }
        unset($et);

        require __DIR__ . '/../../views/produccion/etiquetas_sellado.php';
    }

    public function eliminarEtiquetaSellado() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $output_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($output_id <= 0) {
            $_SESSION['flash_error'] = 'ID de etiqueta invalido.';
            header('Location: index.php?action=etiquetasSellado');
            exit;
        }

        require_once __DIR__ . '/../config/database.php';
        $db = new Database();
        $conn = $db->connect();

        try {
            $conn->beginTransaction();

            $stmtCheck = $conn->prepare("SELECT operation_output_id FROM operation_outputs WHERE operation_output_id = ? LIMIT 1");
            $stmtCheck->execute([$output_id]);
            $exists = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if (!$exists) {
                $conn->rollBack();
                $_SESSION['flash_warning'] = 'La etiqueta seleccionada ya no existe.';
                header('Location: index.php?action=etiquetasSellado');
                exit;
            }

            // Eliminar dependencias de mezcla si existen.
            try {
                $stmtMix = $conn->prepare("DELETE FROM production_mix WHERE operation_output_id = ?");
                $stmtMix->execute([$output_id]);
            } catch (Exception $e) {
                // Si la tabla no existe en algun entorno, continuar con el borrado principal.
            }

            $stmtDelete = $conn->prepare("DELETE FROM operation_outputs WHERE operation_output_id = ?");
            $stmtDelete->execute([$output_id]);

            $conn->commit();
            $_SESSION['flash_success'] = 'Etiqueta de sellado eliminada correctamente.';
        } catch (Exception $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            $_SESSION['flash_error'] = 'No se pudo eliminar la etiqueta de sellado.';
        }

        header('Location: index.php?action=etiquetasSellado');
        exit;
    }

    public function generarEtiqueta() {
        $work_order_id = $_GET['wo'] ?? null;
        if (!$work_order_id) die('ID de orden requerido');

        $model = new ProductionModel();
        $etiqueta = $model->generarEtiquetaHTML($work_order_id);

        require __DIR__ . '/../../views/produccion/etiqueta.php';
    }

    public function generarEtiquetaMateriaPrima() {
        $bag_id = $_GET['id'] ?? null;
        if (!$bag_id) die('ID de costal requerido');

        require_once __DIR__ . '/../models/RawMaterialModel.php';
        $model = new RawMaterialModel();
        $costal = $model->getById($bag_id);

        if (!$costal) die('Costal no encontrado');

        require __DIR__ . '/../../views/materiaprima/etiqueta_produccion.php';
    }

    public function generarEtiquetaMezcla() {
        $output_id = $_GET['id'] ?? null;
        if (!$output_id) die('ID de producción requerido');

        require_once __DIR__ . '/../config/database.php';
        $db = new Database();
        $conn = $db->connect();
        
        // Obtener información del output
        $stmt = $conn->prepare("
            SELECT oo.*, o.nombre_operacion, wo.codigo as orden_codigo, wo.producto
            FROM operation_outputs oo
            LEFT JOIN operations o ON oo.operation_id = o.operation_id
            LEFT JOIN work_orders wo ON o.work_order_id = wo.work_order_id
            WHERE oo.operation_output_id = ?
        ");
        $stmt->execute([$output_id]);
        $output = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$output) die('Registro de producción no encontrado');
        
        // Obtener la mezcla
        $stmt = $conn->prepare("
            SELECT pm.*, rmb.serial, rmb.tipo_material as material_tipo, rmb.descripcion
            FROM production_mix pm
            INNER JOIN raw_material_bags rmb ON pm.bag_id = rmb.bag_id
            WHERE pm.operation_output_id = ?
            ORDER BY pm.porcentaje DESC
        ");
        $stmt->execute([$output_id]);
        $mezcla = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($mezcla)) die('No se encontró información de mezcla');
        
        require __DIR__ . '/../../views/produccion/etiqueta_mezcla.php';
    }

    public function generarEtiquetaSellado() {
        $output_id = $_GET['id'] ?? null;
        if (!$output_id) die('ID de producción requerido');

        $output_id = $_GET['id'] ?? null;
        if (!$output_id) die('ID de producción requerido');

        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/SerialSequenceModel.php';
        $db = new Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("
            SELECT 
                oo.*,
                o.nombre_operacion,
                wo.codigo as orden_codigo,
                wo.producto,
                wo.medida,
                wo.aditivos,
                c.nombre as cliente_nombre,
                bc.cantidad as piezas_por_paquete,
                bc.unidad_medida,
                bc.ancho,
                bc.calibre,
                bc.espesor,
                (SELECT SUM(bc2.cantidad_consumida) FROM bobina_consumption bc2
                 WHERE bc2.operation_id = oo.operation_id AND bc2.work_order_id = wo.work_order_id
                 LIMIT 1) as peso_consumido,
                (SELECT b.codigo_bobina FROM bobina_consumption bcons
                 INNER JOIN bobinas b ON bcons.bobina_id = b.bobina_id
                 WHERE bcons.operation_id = oo.operation_id 
                   AND bcons.work_order_id = wo.work_order_id
                 ORDER BY bcons.fecha_consumo DESC
                 LIMIT 1) as bobina_codigo
            FROM operation_outputs oo
            LEFT JOIN operations o ON oo.operation_id = o.operation_id
            LEFT JOIN work_orders wo ON o.work_order_id = wo.work_order_id
            LEFT JOIN customers c ON wo.customer_id = c.customer_id
            LEFT JOIN bag_codes bc ON wo.bag_code_id = bc.bag_code_id
            WHERE oo.operation_output_id = ?
        ");
        $stmt->execute([$output_id]);
        $output = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$output) die('Registro de producción no encontrado');

        $serialModel = new SerialSequenceModel();
        $output['etiqueta_serial'] = $serialModel->getOrCreateFor('sellado', (int)$output_id);
        
        require __DIR__ . '/../../views/produccion/etiqueta_sellado.php';
    }

    /* ===== TRAZABILIDAD ===== */
    public function cambiarStatusMaquina() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=seleccionarCentro");
            exit;
        }

        $machine_id = $_POST['machine_id'] ?? null;
        $nuevo_status = $_POST['nuevo_status'] ?? null;

        if (!$machine_id || !$nuevo_status) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
            } else {
                $_SESSION['flash_error'] = 'Datos incompletos';
                header("Location: index.php?action=panelOperadores");
            }
            exit;
        }

        require_once __DIR__ . '/../models/MachineModel.php';
        $machineModel = new MachineModel();
        
        $success = $machineModel->updateStatus($machine_id, $nuevo_status);
        
        $mensaje = $success ? 'Estado de máquina actualizado a: ' . $nuevo_status : 'Error al actualizar el estado de la máquina';
        
        // Si es AJAX, devolver JSON
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => $success, 'message' => $mensaje]);
        } else {
            // Si no es AJAX, hacer redirect (compatibilidad)
            if ($success) {
                $_SESSION['flash_success'] = $mensaje;
            } else {
                $_SESSION['flash_error'] = $mensaje;
            }
            header("Location: index.php?action=panelOperadores");
        }
        exit;
    }

    public function trazabilidad() {
        $work_order_id = $_GET['wo'] ?? null;
        $codigo = $_GET['codigo'] ?? null;
        $tipo_proceso = $_GET['tipo_proceso'] ?? null;
        
        $model = new ProductionModel();
        if ($work_order_id) {
            $operations = $model->getOperationsByWorkOrder($work_order_id);
            require __DIR__ . '/../../views/produccion/trazabilidad.php';
        } else {
            // Obtener órdenes activas e inactivas por separado
            $orders = $model->getTrazabilidadList($codigo, $tipo_proceso, true);
            $orders_inactivas = $model->getTrazabilidadList($codigo, $tipo_proceso, false);
            require __DIR__ . '/../../views/produccion/trazabilidad.php';
        }
    }

    /* ===== VERIFICACIÓN DE QR ===== */
    public function verificarIntegridadQR() {
        require_once __DIR__ . '/../utils/QRCode.php';
        
        $isAjax = isset($_GET['ajax']);
        $resultados = [
            'total' => 0,
            'validos' => 0,
            'invalidos' => 0,
            'detalles' => []
        ];

        require_once __DIR__ . '/../models/ProductionModel.php';
        $model = new ProductionModel();

        // Obtener todas las órdenes activas
        $ordenes = $model->getTrazabilidadList(null, null, true);
        
        foreach ($ordenes as $orden) {
            $resultados['total']++;
            
            // Generar datos for QR
            $qrData = 'WO-' . $orden['work_order_id'] . '|' . $orden['codigo'];
            
            $validacion = SimpleQRCode::validarIntegridad($qrData);
            
            if ($validacion['valido']) {
                $resultados['validos']++;
            } else {
                $resultados['invalidos']++;
                $resultados['detalles'][] = [
                    'orden' => $orden['codigo'],
                    'error' => $validacion['error']
                ];
            }
        }

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode($resultados);
            exit;
        }

        // Si no es AJAX, mostrar resumen simple
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash_info'] = "Verificación QR: {$resultados['validos']}/{$resultados['total']} órdenes con QR válido";
        header("Location: index.php?action=trazabilidad");
    }

    /* ===== HISTORIAL DE PRODUCCIÓN ===== */
    public function historialProduccion() {
        $work_order_id = $_GET['wo'] ?? null;

        if (!$work_order_id) {
            header("Location: index.php?action=trazabilidad");
            exit;
        }

        $model = new ProductionModel();
        $historial = $model->getHistorialProduccion($work_order_id);
        
        // Obtener costales usados en esta orden
        $costalesUsados = $model->getCostalesPorOrden($work_order_id);
        $detalleConsumos = $model->getDetalleConsumoOrdenPorCostal($work_order_id);

        require_once __DIR__ . '/../models/AuditLogModel.php';
        $auditModel = new AuditLogModel();
        $bitacoraCritica = $auditModel->obtenerBitacoraCriticaPorOrden($work_order_id, 120);

        // Hacer disponible la variable en la vista
        extract(compact('work_order_id', 'historial', 'costalesUsados', 'detalleConsumos', 'bitacoraCritica'));

        require __DIR__ . '/../../views/produccion/historial.php';
    }

    public function verQR() {
        $operation_id = $_GET['op'] ?? null;
        if (!$operation_id) die('Operation ID requerido');

        $model = new ProductionModel();
        $operationInfo = $model->getCompleteOperationInfoForQR($operation_id);

        require __DIR__ . '/../../views/produccion/ver_qr.php';
    }

    public function verEtiquetaSellado() {
        $output_id = $_GET['id'] ?? null;
        if (!$output_id) die('ID de etiqueta requerido');

        $model = new ProductionModel();
        $etiquetaInfo = $model->getCompleteEtiquetaInfo($output_id);
        require_once __DIR__ . '/../models/SerialSequenceModel.php';
        $serialModel = new SerialSequenceModel();
        $etiquetaInfo['etiqueta_serial'] = $serialModel->getOrCreateFor('sellado', (int)$output_id);

        require __DIR__ . '/../../views/produccion/ver_etiqueta_sellado.php';
    }

    /* ===== UTILIDADES ===== */
    private function generarQR($operation_id) {
        $db = new Database();
        $conn = $db->connect();

        // Use global full_url instead of hardcoded localhost
        $url = ($GLOBALS['full_url'] ?? 'http://localhost/plasticos') . '/public/index.php?action=verQR&op=' . $operation_id;

        // Compatibilidad de esquema: algunas instalaciones no usan qr_data.
        try {
            $stmtCols = $conn->query("SHOW COLUMNS FROM operation_qr");
            $columns = $stmtCols ? $stmtCols->fetchAll(PDO::FETCH_COLUMN, 0) : [];

            $qrColumn = null;
            foreach (['qr_data', 'qr_url', 'url', 'qr_code', 'codigo_qr'] as $candidate) {
                if (in_array($candidate, $columns, true)) {
                    $qrColumn = $candidate;
                    break;
                }
            }

            if ($qrColumn !== null) {
                $sql = "INSERT INTO operation_qr(operation_id, {$qrColumn}) VALUES (?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$operation_id, $url]);
            }
        } catch (Exception $e) {
            // Si no se puede persistir el QR por diferencias de esquema, no bloqueamos producción.
        }

        return $url;
    }

    /* ===== GESTIÓN DE ESTADOS DE MÁQUINAS ===== */
    public function cambiarEstadoMaquina() {
        $machine_id = $_POST['machine_id'] ?? null;
        $nuevo_estado = $_POST['nuevo_estado'] ?? null;

        if (!$machine_id || !$nuevo_estado) {
            die('Datos incompletos');
        }

        $model = new MachineModel();
        $model->cambiarEstado($machine_id, $nuevo_estado);

        header("Location: index.php?action=listarMaquinas");
        exit;
    }

    public function analisisEstados() {
        $machine_id = $_GET['id'] ?? null;
        if (!$machine_id) die('ID de máquina requerido');

        $machineModel = new MachineModel();
        $machine = $machineModel->getById($machine_id);
        $todas_maquinas = $machineModel->getAll();
        
        $fecha_inicio = $_GET['fecha_inicio'] ?? null;
        $fecha_fin = $_GET['fecha_fin'] ?? null;

        $analisis = $machineModel->getAnalisisEstados($machine_id, $fecha_inicio, $fecha_fin);
        $totales = $machineModel->getTotalTiemposPorMaquina($machine_id);
        $historial = $machineModel->getHistorialEstados($machine_id, null);

        require __DIR__ . '/../../views/maquinas/analisis.php';
    }

    public function resetHorasMaquina() {
        $machine_id = $_GET['id'] ?? null;
        if (!$machine_id) {
            die('ID de máquina requerido');
        }

        $model = new MachineModel();
        $model->resetearHorasTrabajadas($machine_id);

        header("Location: index.php?action=listarMaquinas");
        exit;
    }

    /* ===== MATERIA PRIMA (COSTALES) ===== */
    public function listarCostales() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/SupplierModel.php';
        
        $model = new RawMaterialModel();
        $supplierModel = new SupplierModel();
        
        // Get filter parameters
        $estado_filtro = isset($_GET['estado']) ? trim((string)$_GET['estado']) : '';
        $busqueda = $_GET['busqueda'] ?? null;
        $tipo_material = $_GET['tipo_material'] ?? null;
        $proveedor_id = $_GET['proveedor_id'] ?? null;

        $hayFiltros = ($estado_filtro !== '')
            || (trim((string)$busqueda) !== '')
            || (trim((string)$tipo_material) !== '')
            || (trim((string)$proveedor_id) !== '');

        // Mostrar datos solo cuando el usuario aplica al menos un filtro.
        $costales = $hayFiltros
            ? $model->getAllConFiltros($estado_filtro === '' ? 'todos' : $estado_filtro, $busqueda, $tipo_material, $proveedor_id)
            : [];
        
        // Load suppliers for filter dropdown
        $proveedores = $supplierModel->getAll();
        
        // Tipos dinámicos + base (evita perder opciones históricas como LINEAL)
        $tiposBase = ['BAJA', 'LINEAL', 'ALTA', 'ADITIVO'];
        $tiposDb = $model->getTiposMaterialDisponibles(false);
        $tiposDb = is_array($tiposDb) ? $tiposDb : [];
        $tiposMateriales = array_values(array_unique(array_filter(array_merge($tiposBase, array_map(function($t) {
            return strtoupper(trim((string)$t));
        }, $tiposDb)))));

        // Calculate semaforo using dynamic types
        $resumenStock = $model->getStockResumenPorTipo($tiposMateriales);
        $umbralesPorTipo = $model->getUmbralesPorTipo($tiposMateriales, 100.0);
        
        $stockSemaforo = [];
        foreach ($tiposMateriales as $tipoKey) {
            $resumen = array_filter($resumenStock, function($r) use ($tipoKey) {
                return $r['tipo_material'] === $tipoKey;
            });
            $resumen = reset($resumen) ?: ['tipo_material' => $tipoKey, 'kg_disponibles' => 0, 'costales_con_stock' => 0, 'total_costales' => 0];
            
            $kg = floatval($resumen['kg_disponibles'] ?? 0);
            $umbral = (float)($umbralesPorTipo[$tipoKey] ?? 100);
            $umbralCritico = max(1.0, $umbral * 0.5);
            $estado = 'verde';
            if ($kg <= $umbralCritico) {
                $estado = 'rojo';
            } elseif ($kg <= $umbral) {
                $estado = 'amarillo';
            }
            
            $stockSemaforo[] = [
                'tipo' => str_replace('_', ' ', $tipoKey),
                'tipo_material' => $tipoKey,
                'kg_disponibles' => $kg,
                'costales_con_stock' => (int)($resumen['costales_con_stock'] ?? 0),
                'total_costales' => (int)($resumen['total_costales'] ?? 0),
                'umbral_kg' => $umbral,
                'estado' => $estado
            ];
        }

        $this->notificarStockBajoPorWhatsApp($stockSemaforo);
        
        require __DIR__ . '/../../views/materiaprima/listar_costales.php';
    }

    public function guardarUmbralMateriaPrima() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarCostales");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../models/RawMaterialModel.php';

        $tipo_material = strtoupper(trim($_POST['tipo_material'] ?? ''));
        $umbral_kg = $_POST['umbral_kg'] ?? null;

        if ($tipo_material === '' || $umbral_kg === null || $umbral_kg === '') {
            $_SESSION['flash_error'] = 'Debes indicar tipo de material y umbral.';
            header("Location: index.php?action=listarCostales&showUmbrales=1");
            exit;
        }

        $umbral = max(0, (float)$umbral_kg);
        $model = new RawMaterialModel();
        $guardado = $model->guardarUmbralTipo($tipo_material, $umbral);

        if ($guardado) {
            $_SESSION['flash_success'] = 'Umbral actualizado para ' . $tipo_material . ': ' . number_format($umbral, 2) . ' kg.';
        } else {
            $_SESSION['flash_error'] = 'No se pudo actualizar el umbral de materia prima.';
        }

        header("Location: index.php?action=listarCostales&showUmbrales=1");
        exit;
    }

    public function guardarUmbralesMateriaPrima() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarCostales");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require_once __DIR__ . '/../models/RawMaterialModel.php';

        $umbrales = $_POST['umbrales'] ?? [];
        if (!is_array($umbrales) || empty($umbrales)) {
            $_SESSION['flash_error'] = 'No se recibieron umbrales para actualizar.';
            header("Location: index.php?action=listarCostales&showUmbrales=1");
            exit;
        }

        $model = new RawMaterialModel();
        $guardados = 0;
        $errores = 0;

        foreach ($umbrales as $tipoMaterial => $umbralKg) {
            $tipo = strtoupper(trim((string)$tipoMaterial));
            if ($tipo === '' || $umbralKg === '' || $umbralKg === null) {
                continue;
            }

            $umbral = max(0, (float)$umbralKg);
            $ok = $model->guardarUmbralTipo($tipo, $umbral);
            if ($ok) {
                $guardados++;
            } else {
                $errores++;
            }
        }

        if ($guardados > 0 && $errores === 0) {
            $_SESSION['flash_success'] = 'Se actualizaron ' . $guardados . ' umbrales correctamente.';
        } elseif ($guardados > 0 && $errores > 0) {
            $_SESSION['flash_warning'] = 'Se actualizaron ' . $guardados . ' umbrales, pero ' . $errores . ' no se pudieron guardar.';
        } else {
            $_SESSION['flash_error'] = 'No se pudieron actualizar los umbrales.';
        }

        header("Location: index.php?action=listarCostales&showUmbrales=1");
        exit;
    }

    public function crearCostal() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/SupplierModel.php';
        $rawMaterialModel = new RawMaterialModel();
        $supplierModel = new SupplierModel();
        $proveedores = $supplierModel->getAll();
        $tiposBase = ['BAJA', 'LINEAL', 'ALTA', 'ADITIVO'];
        $tiposDb = $rawMaterialModel->getTiposMaterialDisponibles(false);
        $tiposDb = is_array($tiposDb) ? $tiposDb : [];
        $tiposMateriales = array_values(array_unique(array_filter(array_merge($tiposBase, array_map(function($t) {
            return strtoupper(trim((string)$t));
        }, $tiposDb)))));
        require __DIR__ . '/../../views/materiaprima/crear_costal.php';
    }

    public function guardarCostal() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarCostales");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/AuditLogModel.php';
        
        $model = new RawMaterialModel();
        $auditModel = new AuditLogModel();

        // Si el código master está vacío, generar uno automáticamente
        $codigo_master = !empty($_POST['codigo_master']) ? trim($_POST['codigo_master']) : $model->generarCodigoMaster();
        $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null;
        $lote_proveedor = !empty($_POST['lote_proveedor']) ? trim($_POST['lote_proveedor']) : null;
        $tipo_material = strtoupper(trim($_POST['tipo_material'] ?? 'RESINA_HDPE'));
        $descripcion = !empty($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
        $peso_inicial = !empty($_POST['peso_inicial']) ? $_POST['peso_inicial'] : 0;
        $fecha_recepcion = !empty($_POST['fecha_recepcion']) ? $_POST['fecha_recepcion'] : date('Y-m-d');
        $fecha_vencimiento = !empty($_POST['fecha_vencimiento']) ? $_POST['fecha_vencimiento'] : null;
        $ubicacion = !empty($_POST['ubicacion']) ? trim($_POST['ubicacion']) : null;
        $observaciones = !empty($_POST['observaciones']) ? trim($_POST['observaciones']) : null;

        // Create new costal
        $costal_id = $model->create($codigo_master, $supplier_id, $lote_proveedor, $tipo_material, $descripcion, 
                                    $peso_inicial, $fecha_recepcion, $fecha_vencimiento, $ubicacion, $observaciones);
        
        // Register audit log
        $auditModel->registrarCambio('raw_materials', $costal_id, 'CREATE', 'Nuevo costal de materia prima creado', [
            'codigo_master' => $codigo_master,
            'supplier_id' => $supplier_id,
            'tipo_material' => $tipo_material,
            'peso_inicial' => $peso_inicial
        ]);
        
        $_SESSION['flash_success'] = 'Costal creado exitosamente.';
        header("Location: index.php?action=listarCostales");
        exit;
    }

    public function editarCostal() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/SupplierModel.php';
        require_once __DIR__ . '/../models/AuditLogModel.php';
        
        $bag_id = $_GET['id'] ?? null;
        if (!$bag_id) die('ID requerido');

        $model = new RawMaterialModel();
        $costal = $model->getById($bag_id);
        $tiposBase = ['BAJA', 'LINEAL', 'ALTA', 'ADITIVO'];
        $tiposDb = $model->getTiposMaterialDisponibles(false);
        $tiposDb = is_array($tiposDb) ? $tiposDb : [];
        $tiposMateriales = array_values(array_unique(array_filter(array_merge($tiposBase, array_map(function($t) {
            return strtoupper(trim((string)$t));
        }, $tiposDb)))));
        
        $supplierModel = new SupplierModel();
        $proveedores = $supplierModel->getAll();

        $auditModel = new AuditLogModel();
        $historialAuditoria = $auditModel->obtenerHistorial('raw_materials', $bag_id, null, 30);

        require __DIR__ . '/../../views/materiaprima/editar_costal.php';
    }

    public function actualizarCostal() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarCostales");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/AuditLogModel.php';
        
        $model = new RawMaterialModel();
        $auditModel = new AuditLogModel();

        $bag_id = (int)($_POST['bag_id'] ?? 0);
        if ($bag_id <= 0) {
            $_SESSION['flash_error'] = 'ID de costal no válido.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        $costalAnterior = $model->getById($bag_id);
        if (!$costalAnterior) {
            $_SESSION['flash_error'] = 'No se encontró el costal a actualizar.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null;
        $lote_proveedor = !empty($_POST['lote_proveedor']) ? $_POST['lote_proveedor'] : null;
        $tipo_material = strtoupper(trim($_POST['tipo_material'] ?? ''));
        $descripcion = array_key_exists('descripcion', $_POST)
            ? $_POST['descripcion']
            : ($costalAnterior['descripcion'] ?? '');
        $peso_inicial = $_POST['peso_inicial'] ?? null;
        $peso_disponible = $_POST['peso_disponible'] ?? null;
        $fecha_recepcion = $_POST['fecha_recepcion'] ?? null;
        $fecha_vencimiento = !empty($_POST['fecha_vencimiento']) ? $_POST['fecha_vencimiento'] : null;
        $ubicacion = !empty($_POST['ubicacion']) ? $_POST['ubicacion'] : null;
        $estado = $_POST['estado'] ?? 'DISPONIBLE';
        $observaciones = !empty($_POST['observaciones']) ? $_POST['observaciones'] : null;
        $motivoAjusteCantidad = trim((string)($_POST['motivo_ajuste_cantidad'] ?? ''));

        $pesoDisponibleAnterior = isset($costalAnterior['peso_disponible']) ? (float)$costalAnterior['peso_disponible'] : 0.0;
        $pesoDisponibleNuevo = ($peso_disponible === '' || $peso_disponible === null) ? null : (float)$peso_disponible;

        if ($pesoDisponibleNuevo !== null && $pesoDisponibleNuevo < 0) {
            $_SESSION['flash_error'] = 'La cantidad disponible no puede ser negativa.';
            header("Location: index.php?action=editarCostal&id=" . $bag_id);
            exit;
        }

        $huboAjusteCantidad = ($pesoDisponibleNuevo !== null)
            && (abs($pesoDisponibleNuevo - $pesoDisponibleAnterior) > 0.0001);

        if ($huboAjusteCantidad && $motivoAjusteCantidad === '') {
            $_SESSION['flash_error'] = 'Debes capturar el motivo del ajuste de cantidad disponible.';
            header("Location: index.php?action=editarCostal&id=" . $bag_id);
            exit;
        }

        if ($pesoDisponibleNuevo !== null && $pesoDisponibleNuevo <= 0) {
            $estado = 'AGOTADO';
        } elseif ($estado === 'AGOTADO') {
            $estado = 'DISPONIBLE';
        }

        // Update costal
        $model->update($bag_id, $supplier_id, $lote_proveedor, $tipo_material, $descripcion, 
                      $peso_inicial, $peso_disponible, $fecha_recepcion, $fecha_vencimiento, 
                      $ubicacion, $estado, $observaciones);

        if ($huboAjusteCantidad) {
            $auditModel->registrarCambio(
                'raw_materials',
                $bag_id,
                'STOCK_ADJUSTMENT',
                'Ajuste manual de cantidad disponible. Motivo: ' . $motivoAjusteCantidad,
                [
                    'peso_disponible_anterior' => $pesoDisponibleAnterior,
                    'peso_disponible_nuevo' => $pesoDisponibleNuevo,
                    'motivo_ajuste' => $motivoAjusteCantidad,
                ]
            );
        } else {
            // Register audit log for regular updates without stock adjustment
            $auditModel->registrarCambio('raw_materials', $bag_id, 'UPDATE', 'Costal actualizado', [
                'supplier_id' => $supplier_id,
                'tipo_material' => $tipo_material,
                'descripcion' => $descripcion,
                'peso_inicial' => $peso_inicial,
                'peso_disponible' => $peso_disponible,
                'estado' => $estado
            ]);
        }

        if ($huboAjusteCantidad) {
            $_SESSION['flash_success'] = 'Costal actualizado y ajuste de cantidad registrado en bitácora.';
        } else {
            $_SESSION['flash_success'] = 'Costal actualizado exitosamente.';
        }
        header("Location: index.php?action=listarCostales");
        exit;
    }

    public function eliminarCostal() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/RawMaterialModel.php';
        $model = new RawMaterialModel();

        $bag_id = $_GET['id'] ?? null;
        if (!$bag_id) {
            $_SESSION['flash_error'] = 'ID de costal requerido.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        $costal = $model->getById($bag_id);
        if (!$costal) {
            $_SESSION['flash_error'] = 'Costal no encontrado.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        $pesoDisponible = (float)($costal['peso_disponible'] ?? 0);
        $estado = strtoupper(trim((string)($costal['estado'] ?? '')));
        $esAgotado = ($pesoDisponible <= 0) || ($estado === 'AGOTADO');

        if (!$esAgotado) {
            $_SESSION['flash_warning'] = 'Solo se pueden eliminar costales agotados.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        if ($model->tieneConsumos($bag_id)) {
            $_SESSION['flash_warning'] = 'No se puede eliminar: el costal tiene historial de consumos (trazabilidad).';
            header("Location: index.php?action=listarCostales&estado=agotados");
            exit;
        }

        if ($model->deleteById($bag_id)) {
            $_SESSION['flash_success'] = 'Costal agotado eliminado correctamente.';
        } else {
            $_SESSION['flash_error'] = 'No se pudo eliminar el costal.';
        }

        header("Location: index.php?action=listarCostales&estado=agotados");
        exit;
    }

    public function verCostal() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        $model = new RawMaterialModel();
        
        // Aceptar tanto serial como id
        $serial = $_GET['serial'] ?? null;
        $bag_id = $_GET['id'] ?? null;
        
        if (!$serial && !$bag_id) {
            die('Serial o ID de costal requerido');
        }
        
        // Si viene serial, buscar por serial
        if ($serial) {
            $costal = $model->getBySerial($serial);
            if (!$costal) {
                die('Costal no encontrado');
            }
            $bag_id = $costal['bag_id'] ?? null;
            if (!$bag_id) {
                die('Costal no encontrado');
            }
        } else {
            // Si viene ID, obtenerlo
            $costal = $model->getById($bag_id);
            if (!$costal) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_warning'] = 'Costal no encontrado.';
                header("Location: index.php?action=listarCostales");
                exit;
            }
        }
        
        // Obtener trazabilidad forward/consumption
        $trazabilidad = $model->getTrazabilidadForward($bag_id);
        $origenesTransformacion = $model->getTransformacionesOrigen($bag_id);
        $derivadosTransformacion = $model->getTransformacionesDerivadas($bag_id);

        require __DIR__ . '/../../views/materiaprima/ver_costal.php';
    }

    public function etiquetaMasterCostal() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/LabelConfigModel.php';
        require_once __DIR__ . '/../config/qr_config.php';
        
        $bag_id = $_GET['id'] ?? null;
        if (!$bag_id) die('ID requerido');

        $model = new RawMaterialModel();
        $costal = $model->getById($bag_id);
        $labelConfigModel = new LabelConfigModel();
        $labelConfig = $labelConfigModel->getCostalConfig();

        require __DIR__ . '/../../views/materiaprima/etiqueta_master.php';
    }

    public function editorEtiquetaCostal() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/LabelConfigModel.php';
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        $labelConfigModel = new LabelConfigModel();
        $labelConfig = $labelConfigModel->getCostalConfig();
        $fieldDefinitions = $labelConfigModel->getCostalFieldDefinitions();
        $rawMaterialModel = new RawMaterialModel();
        $previewCostales = array_slice($rawMaterialModel->getCostalesDisponibles(), 0, 80);

        require __DIR__ . '/../../views/materiaprima/editor_etiqueta_costal.php';
    }

    public function guardarEditorEtiquetaCostal() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=editorEtiquetaCostal");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/LabelConfigModel.php';

        $data = [
            'width_cm' => $_POST['width_cm'] ?? null,
            'height_cm' => $_POST['height_cm'] ?? null,
            'title' => $_POST['title'] ?? null,
            'subtitle' => $_POST['subtitle'] ?? null,
            'fields' => is_array($_POST['fields'] ?? null) ? $_POST['fields'] : [],
            'use_supplier_acronym' => $_POST['use_supplier_acronym'] ?? null,
            'supplier_acronym' => $_POST['supplier_acronym'] ?? null,
        ];

        try {
            $labelConfigModel = new LabelConfigModel();
            $labelConfigModel->saveCostalConfig($data);
            $_SESSION['flash_success'] = 'Configuración de etiqueta guardada correctamente.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'No se pudo guardar la configuración de etiqueta: ' . $e->getMessage();
        }

        header("Location: index.php?action=editorEtiquetaCostal");
        exit;
    }

    public function trazabilidadCostal() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        $bag_id = $_GET['id'] ?? null;
        if (!$bag_id) die('ID requerido');

        $model = new RawMaterialModel();
        $costal = $model->getById($bag_id);
        $historialCompleto = $model->getTrazabilidadCompleta($bag_id);
        $bobinas = $model->getTrazabilidadBobinas($bag_id);
        $transformChain = $model->getCadenaTransformaciones($bag_id, 15);
        $detalleConsumos = $model->getDetalleConsumosCostal($bag_id);

        $parseConsumo = function ($obs, $cantidadFallback = 0.0) {
            $out = [
                'efectivo_kg' => null,
                'merma_kg' => null,
                'total_kg' => (float)$cantidadFallback,
                'tipo_material' => null,
            ];

            $texto = (string)$obs;
            if ($texto === '') {
                return $out;
            }

            if (preg_match('/\[(.*?)\]/', $texto, $mTipo)) {
                $out['tipo_material'] = trim((string)$mTipo[1]);
            }

            if (preg_match('/base\s+([0-9]+(?:\.[0-9]+)?)\s*kg/i', $texto, $mBase)) {
                $out['efectivo_kg'] = (float)$mBase[1];
            }
            if (preg_match('/merma\s+([0-9]+(?:\.[0-9]+)?)\s*kg/i', $texto, $mMerma)) {
                $out['merma_kg'] = (float)$mMerma[1];
            }
            if (preg_match('/total\s+([0-9]+(?:\.[0-9]+)?)\s*kg/i', $texto, $mTotal)) {
                $out['total_kg'] = (float)$mTotal[1];
            } else {
                if ($out['efectivo_kg'] !== null || $out['merma_kg'] !== null) {
                    $out['total_kg'] = (float)($out['efectivo_kg'] ?? 0) + (float)($out['merma_kg'] ?? 0);
                }
            }

            return $out;
        };

        $consumoResumen = [
            'efectivo_kg' => 0.0,
            'merma_kg' => 0.0,
            'total_kg' => 0.0,
            'movimientos' => 0,
        ];

        if (is_array($detalleConsumos)) {
            foreach ($detalleConsumos as &$mov) {
                $parsed = $parseConsumo($mov['observaciones'] ?? '', $mov['cantidad_consumida'] ?? 0);
                $mov['consumo_efectivo_kg'] = $parsed['efectivo_kg'];
                $mov['consumo_merma_kg'] = $parsed['merma_kg'];
                $mov['consumo_total_kg'] = $parsed['total_kg'];
                $mov['consumo_tipo_material'] = $parsed['tipo_material'];

                $consumoResumen['movimientos']++;
                $consumoResumen['total_kg'] += (float)$parsed['total_kg'];
                $consumoResumen['efectivo_kg'] += (float)($parsed['efectivo_kg'] ?? 0);
                $consumoResumen['merma_kg'] += (float)($parsed['merma_kg'] ?? 0);
            }
            unset($mov);
        }

        require __DIR__ . '/../../views/materiaprima/trazabilidad_costal.php';
    }

    public function particionarCostal() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/RawMaterialModel.php';

        $bag_id = (int)($_GET['id'] ?? 0);
        if ($bag_id <= 0) {
            $_SESSION['flash_error'] = 'ID de costal inválido para particionar.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        $model = new RawMaterialModel();
        $costal = $model->getById($bag_id);
        if (!$costal) {
            $_SESSION['flash_error'] = 'Costal no encontrado.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        require __DIR__ . '/../../views/materiaprima/particionar_costal.php';
    }

    public function ejecutarParticionCostal() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarCostales");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/AuditLogModel.php';

        $bag_id = (int)($_POST['bag_id'] ?? 0);
        $pesos = $_POST['pesos_hijos'] ?? [];
        $motivo = trim((string)($_POST['motivo_particion'] ?? ''));

        if ($bag_id <= 0) {
            $_SESSION['flash_error'] = 'ID de costal inválido.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        try {
            $model = new RawMaterialModel();
            $resultado = $model->particionarCostal($bag_id, is_array($pesos) ? $pesos : [], $motivo);

            $audit = new AuditLogModel();
            $audit->registrarCambio(
                'raw_materials',
                $bag_id,
                'SPLIT',
                'Partición de serial de materia prima',
                [
                    'event_id' => $resultado['event_id'] ?? null,
                    'parent_serial' => $resultado['parent_serial'] ?? null,
                    'total_particionado_kg' => $resultado['total_particionado'] ?? null,
                    'children' => $resultado['children'] ?? [],
                    'motivo' => $motivo,
                ]
            );

            $_SESSION['flash_success'] = 'Partición realizada correctamente. Se generaron ' . count($resultado['children'] ?? []) . ' serial(es) hijo.';
            header("Location: index.php?action=verCostal&id=" . $bag_id);
            exit;
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'No se pudo particionar el serial: ' . $e->getMessage();
            header("Location: index.php?action=particionarCostal&id=" . $bag_id);
            exit;
        }
    }

    public function unirCostales() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/RawMaterialModel.php';

        $model = new RawMaterialModel();
        $bag_id = (int)($_GET['id'] ?? 0);
        $tipo_material = strtoupper(trim((string)($_GET['tipo_material'] ?? '')));
        $costalBase = null;

        if ($bag_id > 0) {
            $costalBase = $model->getById($bag_id);
            if ($costalBase) {
                $tipo_material = strtoupper(trim((string)($costalBase['tipo_material'] ?? $tipo_material)));
            }
        }

        if ($tipo_material === '') {
            $_SESSION['flash_error'] = 'Debes seleccionar un costal base o tipo de material para unir.';
            header("Location: index.php?action=listarCostales");
            exit;
        }

        $costalesDisponibles = $model->getCostalesActivosPorTipo($tipo_material, null);
        require __DIR__ . '/../../views/materiaprima/unir_costales.php';
    }

    public function ejecutarUnionCostales() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarCostales");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/RawMaterialModel.php';
        require_once __DIR__ . '/../models/AuditLogModel.php';

        $sourceIds = $_POST['source_bag_ids'] ?? [];
        $motivo = trim((string)($_POST['motivo_union'] ?? ''));
        $targetBagId = (int)($_POST['target_bag_id'] ?? 0);

        try {
            $model = new RawMaterialModel();
            $resultado = $model->unirCostales(is_array($sourceIds) ? $sourceIds : [], $motivo, $targetBagId);

            $audit = new AuditLogModel();
            $audit->registrarCambio(
                'raw_materials',
                (int)($resultado['target_bag_id'] ?? 0),
                'MERGE',
                'Unión de seriales de materia prima',
                [
                    'event_id' => $resultado['event_id'] ?? null,
                    'target_serial' => $resultado['target_serial'] ?? null,
                    'target_bag_id' => $resultado['target_bag_id'] ?? null,
                    'total_unido_kg' => $resultado['total_unido'] ?? null,
                    'source_bag_ids' => array_values(array_map('intval', is_array($sourceIds) ? $sourceIds : [])),
                    'motivo' => $motivo,
                ]
            );

            $_SESSION['flash_success'] = 'Unión realizada correctamente sobre el serial: ' . ($resultado['target_serial'] ?? 'N/A');
            header("Location: index.php?action=verCostal&id=" . (int)($resultado['target_bag_id'] ?? 0));
            exit;
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'No se pudo completar la unión: ' . $e->getMessage();
            header("Location: index.php?action=listarCostales");
            exit;
        }
    }

    public function dashboardConsumoCostales() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';
        $model = new RawMaterialModel();
        
        // Obtener todos los costales con resumen de consumo
        $costales = $model->getConsumoPorCostal();
        
        // Obtener detalles de consumo de cada costal
        $detalles = [];
        if (!empty($costales)) {
            foreach ($costales as $costal) {
                $detalles_costal = $model->getDetalleConsumosCostal($costal['bag_id']);
                // Agregar información del costal a cada detalle
                foreach ($detalles_costal as $detalle) {
                    $detalle['bag_id'] = $costal['bag_id'];
                    $detalles[] = $detalle;
                }
            }
        }

        require __DIR__ . '/../../views/materiaprima/dashboard_consumo.php';
    }

    /* ===== BOBINAS ===== */
    public function listarBobinas() {
        require_once __DIR__ . '/../models/BobinaModel.php';
        require_once __DIR__ . '/../models/LabelConfigModel.php';
        $model = new BobinaModel();
        $bobinas = $model->getAll();
        $labelConfigModel = new LabelConfigModel();
        $labelBobinaConfig = $labelConfigModel->getBobinaConfig();
        require __DIR__ . '/../../views/bobinas/listar.php';
    }

    public function crearBobina() {
        $model = new ProductionModel();
        $ordenes = $model->getTrazabilidadList();
        require_once __DIR__ . '/../models/BobinaModel.php';
        $bobinaModel = new BobinaModel();
        $codigo_bobina_sugerido = $bobinaModel->generarCodigoBobina();
        
        $machineModel = new MachineModel();
        $maquinas = $machineModel->getByWorkCenter(1); // 1 = Extrusión

        require __DIR__ . '/../../views/bobinas/crear.php';
    }

    public function guardarBobina() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarBobinas");
            exit;
        }

        require_once __DIR__ . '/../models/BobinaModel.php';
        $model = new BobinaModel();

        $codigo_bobina = $_POST['codigo_bobina'] ?? $model->generarCodigoBobina($_POST['machine_id'] ?? null);
        $work_order_id = $_POST['work_order_id'] ?? null;
        $operation_id = $_POST['operation_id'] ?? null;
        $machine_id = $_POST['machine_id'] ?? null;
        $peso_kg = $_POST['peso_kg'] ?? null;
        $metraje = $_POST['metraje'] ?? null;
        $ancho_mm = $_POST['ancho_mm'] ?? null;
        $calibre_micras = $_POST['calibre_micras'] ?? null;
        $turno = $_POST['turno'] ?? null;
        $operador = $_POST['operador'] ?? null;
        $calidad = $_POST['calidad'] ?? 'A';
        $ubicacion = $_POST['ubicacion'] ?? null;
        $observaciones = $_POST['observaciones'] ?? null;

        $bobina_id = $model->create($codigo_bobina, $work_order_id, $operation_id, $machine_id, 
                                    $peso_kg, $metraje, $ancho_mm, $calibre_micras, null, null, 
                                    $turno, $operador, $calidad, $ubicacion, $observaciones);

        // Si se especificaron costales consumidos, registrarlos
        if ($bobina_id && isset($_POST['costales']) && is_array($_POST['costales'])) {
            require_once __DIR__ . '/../models/RawMaterialModel.php';
            $rmModel = new RawMaterialModel();
            
            foreach ($_POST['costales'] as $bag_id => $cantidad) {
                if ($cantidad > 0) {
                    $rmModel->consumir($bag_id, $cantidad, $bobina_id, $work_order_id, $operation_id, $operador);
                }
            }
        }

        header("Location: index.php?action=listarBobinas");
        exit;
    }

    public function editarBobina() {
        require_once __DIR__ . '/../models/BobinaModel.php';
        $bobina_id = $_GET['id'] ?? null;
        if (!$bobina_id) die('ID requerido');

        $model = new BobinaModel();
        $bobina = $model->getById($bobina_id);

        require __DIR__ . '/../../views/bobinas/editar.php';
    }

    public function actualizarBobina() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarBobinas");
            exit;
        }

        require_once __DIR__ . '/../models/BobinaModel.php';
        $model = new BobinaModel();

        $bobina_id = $_POST['bobina_id'];
        $peso_kg = $_POST['peso_kg'] ?? null;
        $metraje = $_POST['metraje'] ?? null;
        $ancho_mm = $_POST['ancho_mm'] ?? null;
        $calibre_micras = $_POST['calibre_micras'] ?? null;
        $calidad = $_POST['calidad'];
        $estado = $_POST['estado'];
        $ubicacion = $_POST['ubicacion'] ?? null;
        $observaciones = $_POST['observaciones'] ?? null;

        $model->update($bobina_id, $peso_kg, $metraje, $ancho_mm, $calibre_micras, 
                      $calidad, $estado, $ubicacion, $observaciones);

        header("Location: index.php?action=listarBobinas");
        exit;
    }

    public function verBobina() {
        require_once __DIR__ . '/../models/BobinaModel.php';
        $model = new BobinaModel();
        
        // Aceptar tanto codigo como id
        $codigo = $_GET['codigo'] ?? null;
        $bobina_id = $_GET['id'] ?? null;
        
        if (!$codigo && !$bobina_id) {
            die('Código o ID de bobina requerido');
        }
        
        // Si viene codigo, usar getTrazabilidadCompleta con codigo
        if ($codigo) {
            $bobina = $model->getTrazabilidadCompleta($codigo);
            if (!$bobina) {
                die('Bobina no encontrada');
            }
            $materialOrigen = $model->getMaterialOrigenConFallback(
                $bobina['bobina_id'] ?? null,
                $bobina['operation_id'] ?? null,
                $bobina['work_order_id'] ?? null
            );
            require __DIR__ . '/../../views/produccion/ver_bobina.php';
        } else {
            // Si viene ID, obtener el codigo primero
            $bobinaData = $model->getById($bobina_id);
            if (!$bobinaData) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_warning'] = 'Bobina no encontrada.';
                header("Location: index.php?action=listarBobinas");
                exit;
            }
            // Usar el codigo para obtener trazabilidad completa
            $bobina = $model->getTrazabilidadCompleta($bobinaData['codigo_bobina']);
            if (!$bobina) {
                die('Bobina no encontrada');
            }
            $materialOrigen = $model->getMaterialOrigenConFallback(
                $bobina['bobina_id'] ?? null,
                $bobina['operation_id'] ?? null,
                $bobina['work_order_id'] ?? null
            );
            require __DIR__ . '/../../views/produccion/ver_bobina.php';
        }
    }

    public function etiquetaBobina() {
        require_once __DIR__ . '/../models/BobinaModel.php';
        require_once __DIR__ . '/../models/LabelConfigModel.php';
        require_once __DIR__ . '/../config/qr_config.php';
        
        $bobina_id = $_GET['id'] ?? null;
        if (!$bobina_id) die('ID requerido');

        $model = new BobinaModel();
        $bobina = $model->getById($bobina_id);
        $labelConfigModel = new LabelConfigModel();
        $labelConfig = $labelConfigModel->getBobinaConfig();

        require __DIR__ . '/../../views/bobinas/etiqueta.php';
    }

    public function editorEtiquetaSellado() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/LabelConfigModel.php';
        require_once __DIR__ . '/../config/database.php';

        $labelConfigModel = new LabelConfigModel();
        $labelConfig = $labelConfigModel->getSelladoConfig();
        $fieldDefinitions = $labelConfigModel->getSelladoFieldDefinitions();

        $db = new Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT oo.operation_output_id AS output_id, wo.codigo AS orden_codigo, wo.producto
            FROM operation_outputs oo
            INNER JOIN operations o ON oo.operation_id = o.operation_id
            INNER JOIN work_orders wo ON o.work_order_id = wo.work_order_id
            WHERE o.nombre_operacion LIKE '%Sellad%'
            ORDER BY oo.operation_output_id DESC
            LIMIT 80");
        $stmt->execute();
        $previewItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../../views/produccion/editor_etiqueta_sellado.php';
    }

    public function guardarEditorEtiquetaSellado() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=editorEtiquetaSellado");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/LabelConfigModel.php';

        $data = [
            'width_cm' => $_POST['width_cm'] ?? null,
            'height_cm' => $_POST['height_cm'] ?? null,
            'title' => $_POST['title'] ?? null,
            'subtitle' => $_POST['subtitle'] ?? null,
            'fields' => is_array($_POST['fields'] ?? null) ? $_POST['fields'] : [],
        ];

        try {
            $labelConfigModel = new LabelConfigModel();
            $labelConfigModel->saveSelladoConfig($data);
            $_SESSION['flash_success'] = 'Configuración de etiqueta de sellado guardada correctamente.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'No se pudo guardar la configuración de sellado: ' . $e->getMessage();
        }

        header("Location: index.php?action=editorEtiquetaSellado");
        exit;
    }

    public function editorEtiquetaBobina() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/LabelConfigModel.php';
        require_once __DIR__ . '/../models/BobinaModel.php';

        $labelConfigModel = new LabelConfigModel();
        $labelConfig = $labelConfigModel->getBobinaConfig();
        $fieldDefinitions = $labelConfigModel->getBobinaFieldDefinitions();

        $bobinaModel = new BobinaModel();
        $previewItems = array_slice($bobinaModel->getAll(), 0, 80);

        require __DIR__ . '/../../views/bobinas/editor_etiqueta_bobina.php';
    }

    public function guardarEditorEtiquetaBobina() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=editorEtiquetaBobina");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/LabelConfigModel.php';

        $data = [
            'width_cm' => $_POST['width_cm'] ?? null,
            'height_cm' => $_POST['height_cm'] ?? null,
            'title' => $_POST['title'] ?? null,
            'subtitle' => $_POST['subtitle'] ?? null,
            'fields' => is_array($_POST['fields'] ?? null) ? $_POST['fields'] : [],
        ];

        try {
            $labelConfigModel = new LabelConfigModel();
            $labelConfigModel->saveBobinaConfig($data);
            $_SESSION['flash_success'] = 'Configuración de etiqueta de bobina guardada correctamente.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'No se pudo guardar la configuración de bobina: ' . $e->getMessage();
        }

        header("Location: index.php?action=editorEtiquetaBobina");
        exit;
    }

    /* ===== PROVEEDORES ===== */
    public function listarProveedores() {
        require_once __DIR__ . '/../models/SupplierModel.php';
        $model = new SupplierModel();
        $proveedores = $model->getAll();
        require __DIR__ . '/../../views/proveedores/listar.php';
    }

    public function crearProveedor() {
        require __DIR__ . '/../../views/proveedores/crear.php';
    }

    public function guardarProveedor() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarProveedores");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/SupplierModel.php';
        require_once __DIR__ . '/../models/AuditLogModel.php';
        
        $model = new SupplierModel();
        $auditModel = new AuditLogModel();

        $nombre = $_POST['nombre'];
        // Accept both legacy 'codigo' and current form field 'codigo_proveedor'
        $codigoInput = $_POST['codigo'] ?? ($_POST['codigo_proveedor'] ?? null);
        // If codigo is empty, auto-generate
        $codigo = !empty($codigoInput) ? $codigoInput : 'PROV-' . strtoupper(substr(md5(uniqid()), 0, 6));
        $contacto = $_POST['contacto'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        $email = $_POST['email'] ?? null;

        $supplier_id = $model->create($nombre, $codigo, $contacto, $telefono, $email);
        
        // Register audit log
        $auditModel->registrarCambio('suppliers', $supplier_id, 'CREATE', 'Nuevo proveedor creado', [
            'nombre' => $nombre,
            'codigo' => $codigo,
            'contacto' => $contacto,
            'email' => $email
        ]);

        $_SESSION['flash_success'] = 'Proveedor creado exitosamente.';
        header("Location: index.php?action=listarProveedores");
        exit;
    }

    public function editarProveedor() {
        require_once __DIR__ . '/../models/SupplierModel.php';
        $supplier_id = $_GET['id'] ?? null;
        if (!$supplier_id) die('ID requerido');

        $model = new SupplierModel();
        $proveedor = $model->getById($supplier_id);

        require __DIR__ . '/../../views/proveedores/editar.php';
    }

    public function actualizarProveedor() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=listarProveedores");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        require_once __DIR__ . '/../models/SupplierModel.php';
        require_once __DIR__ . '/../models/AuditLogModel.php';
        
        $model = new SupplierModel();
        $auditModel = new AuditLogModel();

        $supplier_id = $_POST['supplier_id'];
        $nombre = $_POST['nombre'];
        // Accept both legacy 'codigo' and current form field 'codigo_proveedor'
        $codigoInput = $_POST['codigo'] ?? ($_POST['codigo_proveedor'] ?? null);
        // If codigo is empty, auto-generate
        $codigo = !empty($codigoInput) ? $codigoInput : 'PROV-' . strtoupper(substr(md5(uniqid()), 0, 6));
        $contacto = $_POST['contacto'] ?? null;
        $telefono = $_POST['telefono'] ?? null;
        $email = $_POST['email'] ?? null;

        // Update supplier
        $model->update($supplier_id, $nombre, $codigo, $contacto, $telefono, $email);
        
        // Register audit log
        $auditModel->registrarCambio('suppliers', $supplier_id, 'UPDATE', 'Proveedor actualizado', [
            'nombre' => $nombre,
            'codigo' => $codigo,
            'contacto' => $contacto,
            'email' => $email
        ]);

        $_SESSION['flash_success'] = 'Proveedor actualizado exitosamente.';
        header("Location: index.php?action=listarProveedores");
        exit;
    }

    private function construirStockSemaforoMateriaPrima() {
        require_once __DIR__ . '/../models/RawMaterialModel.php';

        $model = new RawMaterialModel();

        $tiposBase = ['BAJA', 'LINEAL', 'ALTA', 'ADITIVO'];
        $tiposDb = $model->getTiposMaterialDisponibles(false);
        $tiposDb = is_array($tiposDb) ? $tiposDb : [];
        $tiposMateriales = array_values(array_unique(array_filter(array_merge($tiposBase, array_map(function($t) {
            return strtoupper(trim((string)$t));
        }, $tiposDb)))));

        $resumenStock = $model->getStockResumenPorTipo($tiposMateriales);
        $umbralesPorTipo = $model->getUmbralesPorTipo($tiposMateriales, 100.0);

        $stockSemaforo = [];
        foreach ($tiposMateriales as $tipoKey) {
            $resumen = array_filter($resumenStock, function($r) use ($tipoKey) {
                return $r['tipo_material'] === $tipoKey;
            });
            $resumen = reset($resumen) ?: ['tipo_material' => $tipoKey, 'kg_disponibles' => 0, 'costales_con_stock' => 0, 'total_costales' => 0];

            $kg = floatval($resumen['kg_disponibles'] ?? 0);
            $umbral = (float)($umbralesPorTipo[$tipoKey] ?? 100);
            $umbralCritico = max(1.0, $umbral * 0.5);

            $estado = 'verde';
            if ($kg <= $umbralCritico) {
                $estado = 'rojo';
            } elseif ($kg <= $umbral) {
                $estado = 'amarillo';
            }

            $stockSemaforo[] = [
                'tipo' => str_replace('_', ' ', $tipoKey),
                'tipo_material' => $tipoKey,
                'kg_disponibles' => $kg,
                'costales_con_stock' => (int)($resumen['costales_con_stock'] ?? 0),
                'total_costales' => (int)($resumen['total_costales'] ?? 0),
                'umbral_kg' => $umbral,
                'estado' => $estado
            ];
        }

        return $stockSemaforo;
    }

    private function notificarStockBajoPorWhatsApp($stockSemaforo = null) {
        try {
            if ($stockSemaforo === null) {
                $stockSemaforo = $this->construirStockSemaforoMateriaPrima();
            }

            require_once __DIR__ . '/../utils/WhatsAppNotifier.php';

            $configPath = __DIR__ . '/../config/stock_alerts.php';
            $alertsConfig = is_file($configPath) ? require $configPath : [];
            $whatsConfig = (is_array($alertsConfig) && isset($alertsConfig['whatsapp']) && is_array($alertsConfig['whatsapp']))
                ? $alertsConfig['whatsapp']
                : [];

            $notifier = new WhatsAppNotifier($whatsConfig);
            $resultado = $notifier->sendLowStockAlerts($stockSemaforo);

            if (!empty($resultado['error'])) {
                error_log('Notificacion WhatsApp inventario: ' . $resultado['error']);
            }
        } catch (Exception $e) {
            error_log('Notificacion WhatsApp inventario fallo: ' . $e->getMessage());
        }
    }
}