<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/OrdenModel.php';
require_once __DIR__ . '/../models/PreventivoModel.php';
require_once __DIR__ . '/../models/ChecklistModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/MovimientoModel.php';

class MantenimientoController
{
    private $ordenModel;
    private $preventivoModel;
    private $checklistModel;
    private $productoModel;
    private $movimientoModel;
    private $db;

    public function __construct()
    {
        // Forzamos el horario local para que date() siempre coincida con el servidor de México
        date_default_timezone_set('America/Mexico_City');
        $database = new Database();
        $this->db = $database->connect();
        $this->ordenModel = new OrdenModel($this->db);
        $this->preventivoModel = new PreventivoModel($this->db);
        $this->checklistModel = new ChecklistModel($this->db);
        $this->productoModel = new ProductoModel($this->db);
        $this->movimientoModel = new MovimientoModel($this->db);
    }

    public function index()
    {
        include __DIR__ . '/../../views/mantenimiento/index.php';
    }

    public function nueva_orden()
    {
        // Generar siguiente folio visualmente
        $ultimoId = $this->ordenModel->obtenerUltimoFolio();
        $siguienteFolio = str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);

        // Obtener historial de órdenes
        $ordenes = $this->ordenModel->obtenerTodas();

        include __DIR__ . '/../../views/mantenimiento/nueva_orden.php';
    }

    public function preventivo()
    {
        // Obtener historial y pendientes
        $historial = $this->preventivoModel->obtenerTodos();
        $pendientes = $this->preventivoModel->obtenerPendientes();

        // Obtener catálogo de tareas para la nueva pestaña
        $tareasChecklist = $this->checklistModel->obtenerTodas();

        $esAdmin = true;

        include __DIR__ . '/../../views/mantenimiento/preventivo.php';
    }

    // --- NUEVAS APIs CHECKLIST ---

    public function apiGuardarTarea()
    {
        header("Content-Type: application/json");

        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $area = $_POST['area'] ?? 'General';

        $frecuencia_dias = 0; // Se asignará al programar el mantenimiento

        $fecha_inicio = $_POST['fecha_inicio'] ?? date('Y-m-d'); // Default hoy

        $id = isset($_POST['id']) && !empty($_POST['id']) ? (int) $_POST['id'] : null;

        if (empty($titulo)) {
            echo json_encode(['success' => false, 'error' => 'El título es obligatorio']);
            return;
        }

        if ($id) {
            // Actualizar
            if ($this->checklistModel->actualizar($id, $titulo, $descripcion, $area, $frecuencia_dias, $fecha_inicio)) {
                echo json_encode(['success' => true, 'msg' => 'Tarea actualizada']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Error al actualizar']);
            }
        } else {
            // Crear
            if ($this->checklistModel->crear($titulo, $descripcion, $area, $frecuencia_dias, $fecha_inicio)) {
                echo json_encode(['success' => true, 'msg' => 'Tarea creada']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Error al crear']);
            }
        }
    }

    public function apiEliminarTarea()
    {
        header("Content-Type: application/json");
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && $this->checklistModel->eliminar($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'ID inválido o error al eliminar']);
        }
    }

    // ----------------------------

    public function apiGuardarOrden()
    {
        header("Content-Type: application/json");

        $datos = [
            'equipo' => $_POST['equipo'] ?? '',
            'tipo_mantenimiento' => $_POST['tipo_mantenimiento'] ?? '',
            'solicitante' => $_POST['solicitante'] ?? '',
            'fecha' => $_POST['fecha'] ?? '',
            'hora' => $_POST['hora'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? '',
            'prioridad' => $_POST['prioridad'] ?? 'Media'
        ];

        foreach ($datos as $key => $value) {
            if (empty($value)) {
                echo json_encode(['success' => false, 'error' => "El campo $key es requerido"]);
                return;
            }
        }

        $ultimoId = $this->ordenModel->obtenerUltimoFolio();
        $datos['folio'] = str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);

        if ($this->ordenModel->crear($datos)) {
            echo json_encode(['success' => true, 'folio' => $datos['folio']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al guardar en la base de datos']);
        }
    }

    // API: Programar (Crear pendiente)
    public function apiProgramarPreventivo()
    {
        header("Content-Type: application/json");
        $equipo = $_POST['equipo'] ?? '';
        $fecha = $_POST['fecha_programada'] ?? '';
        $frecuencia_dias = !empty($_POST['frecuencia_dias']) ? (int) $_POST['frecuencia_dias'] : null;
        $tareas_asignadas = $_POST['tareas_asignadas'] ?? [];

        if (empty($equipo) || empty($fecha)) {
            echo json_encode(['success' => false, 'error' => 'Equipo y Fecha son requeridos']);
            return;
        }

        $tareas_json = !empty($tareas_asignadas) ? json_encode($tareas_asignadas) : null;

        if ($this->preventivoModel->programar($equipo, $fecha, $frecuencia_dias, $tareas_json)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al programar']);
        }
    }

    // API: Obtener tareas sugeridas para un mantenimiento programado
    public function apiObtenerTareasMantenimiento()
    {
        if (ob_get_length())
            ob_clean();
        header("Content-Type: application/json");
        $id = $_GET['id'] ?? null;

        if ($id) {
            $mantenimiento = $this->preventivoModel->obtenerPorId($id);
            if ($mantenimiento && !empty($mantenimiento['tareas_planificadas'])) {
                $tareas_ids = json_decode($mantenimiento['tareas_planificadas'], true);
                if (is_array($tareas_ids) && count($tareas_ids) > 0) {
                    $tareas = $this->checklistModel->obtenerPorIds($tareas_ids);
                    if (!empty($tareas)) {
                        echo json_encode($tareas);
                        exit;
                    }
                }
            }
        }

        // Fallback
        $equipo = $_GET['equipo'] ?? '';
        $equipoL = mb_strtolower($equipo, 'UTF-8');
        $area = 'General';
        if (strpos($equipoL, 'extrusora') !== false)
            $area = 'Extrusión';
        elseif (strpos($equipoL, 'molino') !== false)
            $area = 'Molinos';
        elseif (strpos($equipoL, 'inyectora') !== false)
            $area = 'Inyección';

        $tareas = $this->checklistModel->obtenerPorAreaYGeneral($area);
        echo json_encode($tareas ?: []);
        exit;
    }

    // API: Completar (Llenar checklist)
    // Reemplaza a la antigua "apiGuardarPreventivo" que creaba directamente


    public function editar_preventivo()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "ID no proporcionado";
            return;
        }

        $registro = $this->preventivoModel->obtenerPorId($id);
        if (!$registro) {
            echo "Registro no encontrado";
            return;
        }

        // Decodificar tareas para usarlas en la vista
        $tareas = json_decode($registro['tareas_json'], true);

        include __DIR__ . '/../../views/mantenimiento/editar_preventivo.php';
    }

    public function apiActualizarPreventivo()
    {
        header("Content-Type: application/json");

        $id = $_POST['id'] ?? null;
        $equipo = $_POST['equipo'] ?? '';

        $tareas = [
            'tarea1' => $_POST['tarea1'] ?? 'no',
            'tarea2' => $_POST['tarea2'] ?? 'no',
            'tarea3' => $_POST['tarea3'] ?? 'no'
        ];

        if (empty($id) || empty($equipo)) {
            echo json_encode(['success' => false, 'error' => 'ID y Equipo son requeridos']);
            return;
        }

        $datos = [
            'equipo' => $equipo,
            'tareas' => json_encode($tareas)
        ];

        if ($this->preventivoModel->actualizar($id, $datos)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al actualizar']);
        }
    }

    // --- HOJA DE VIDA MAQUINAS ---
    public function equipos()
    {
        // Obtener únicos de ambas tablas y limpiar espacios
        $equiposPrev = array_filter(array_map('trim', $this->preventivoModel->obtenerEquiposUnicos()));
        $equiposMant = array_filter(array_map('trim', $this->ordenModel->obtenerEquiposUnicos()));

        // Unir, únicos y ordenar
        $equipos = array_unique(array_merge($equiposPrev, $equiposMant));
        sort($equipos);

        include __DIR__ . '/../../views/mantenimiento/equipos.php';
    }

    public function detalle_equipo()
    {
        // Obtener el equipo de cualquier parámetro posible
        $equipo = trim($_REQUEST['equipo'] ?? $_REQUEST['nombre'] ?? '');

        if (!$equipo) {
            echo "Error: Equipo no especificado. (Debug: GET=" . json_encode($_GET) . ")";
            return;
        }

        $historialPrev = $this->preventivoModel->obtenerHistorialEquipo($equipo);
        $historialMant = $this->ordenModel->obtenerHistorialEquipo($equipo);

        include __DIR__ . '/../../views/mantenimiento/detalle_equipo.php';
    }

    // --- APIs EJECUCIÓN PREVENTIVO ---

    public function apiObtenerTareasPorEquipo()
    {
        if (ob_get_length())
            ob_clean();
        header("Content-Type: application/json");

        $equipo = isset($_GET['equipo']) ? $_GET['equipo'] : '';
        $equipoL = mb_strtolower($equipo, 'UTF-8');

        $area = 'General';
        if (strpos($equipoL, 'extrusora') !== false)
            $area = 'Extrusión';
        elseif (strpos($equipoL, 'molino') !== false)
            $area = 'Molinos';
        elseif (strpos($equipoL, 'inyectora') !== false)
            $area = 'Inyección';

        $tareas = $this->checklistModel->obtenerPorAreaYGeneral($area);
        echo json_encode($tareas ?: []);
        exit;
    }

    public function apiCompletarPreventivo()
    {
        if (ob_get_length())
            ob_clean();
        header("Content-Type: application/json");
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $tareas = isset($_POST['tareas']) ? $_POST['tareas'] : [];
        $notas = isset($_POST['notas']) ? $_POST['notas'] : '';

        if (!$id) {
            echo json_encode(['success' => false, 'error' => 'ID requerido']);
            return;
        }

        // Manejo de archivo de evidencia
        $fotoPath = '';
        if (isset($_FILES['foto_evidencia']) && $_FILES['foto_evidencia']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'public/uploads/mantenimiento/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Validar extensión
            $ext = strtolower(pathinfo($_FILES['foto_evidencia']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $filename = 'evidencia_' . $id . '_' . time() . '.' . $ext;
                $targetPath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['foto_evidencia']['tmp_name'], $targetPath)) {
                    $fotoPath = $targetPath;
                }
            }
        }

        // 1. Manejo de Materiales
        $materialesJson = $_POST['materiales_json'] ?? '[]';
        $materialesArr = json_decode($materialesJson, true);

        // Estructurar JSON del mantenimiento (Snapshot histórico)
        $resultado = [
            'fecha_real' => date('Y-m-d H:i:s'),
            'notas' => $notas,
            'checklist' => $tareas,
            'foto_evidencia' => $fotoPath,
            'materiales' => $materialesArr // Guardamos refacciones usadas
        ];

        $json = json_encode($resultado);

        // Esta aplicación usa PDO: iniciamos transacción con su API nativa.
        $this->db->beginTransaction();

        try {
            // A. Completar el preventivo en BD
            if (!$this->preventivoModel->completar($id, $json)) {
                throw new Exception('Error al actualizar registro de mantenimiento');
            }

            // B. Procesar cada material (Descontar stock)
            if ($materialesArr && is_array($materialesArr)) {
                $preventivoActual = $this->preventivoModel->obtenerPorId($id);
                $equipoNombre = $preventivoActual['equipo'] ?? 'Equipo Desconocido';

                foreach ($materialesArr as $item) {
                    $prodId = $item['id'] ?? $item['id_producto'] ?? 0;
                    $cantUsada = (int) ($item['cantidad'] ?? 0);

                    if ($prodId <= 0 || $cantUsada <= 0)
                        continue;

                    $producto = $this->productoModel->obtenerPorId($prodId);
                    if (!$producto)
                        throw new Exception("Producto ID $prodId no encontrado");

                    $stockActual = (int) $producto['stock_actual'];
                    if ($cantUsada > $stockActual) {
                        throw new Exception("Stock insuficiente para: " . $producto['nombre']);
                    }

                    // Actualizar Stock
                    if (!$this->productoModel->actualizarStock($prodId, $stockActual - $cantUsada)) {
                        throw new Exception("Error al descontar stock de " . $producto['nombre']);
                    }

                    // Registrar Movimiento
                    $obs = "Mantenimiento Preventivo - $equipoNombre (ID: $id)";
                    $this->movimientoModel->registrar($prodId, 'salida', $cantUsada, $obs);
                }
            }

            // C. Re-programar automáticamente si tiene frecuencia
            // Obtenemos los datos frescos para el auto-agendamiento
            $preventivoActual = $this->preventivoModel->obtenerPorId($id);
            if ($preventivoActual && !empty($preventivoActual['frecuencia_dias'])) {
                $dias = (int) $preventivoActual['frecuencia_dias'];
                // La base es la fecha programada original para mantener el ciclo constante
                $fechaBase = !empty($preventivoActual['fecha_programada']) ? $preventivoActual['fecha_programada'] : date('Y-m-d');
                $nuevaFecha = date('Y-m-d', strtotime("$fechaBase + $dias days"));

                // Clonamos las tareas planificadas para el nuevo registro
                $tareasPlanificadas = $preventivoActual['tareas_planificadas'] ?? '[]';

                $this->preventivoModel->programar(
                    $preventivoActual['equipo'],
                    $nuevaFecha,
                    $dias,
                    $tareasPlanificadas
                );
            }

            $this->db->commit();
            echo json_encode(['success' => true]);

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function apiCerrarOrden()
    {
        ob_clean();
        header("Content-Type: application/json");
        try {
            $id = $_POST['id'] ?? null;
            if (!$id)
                throw new Exception('ID requerido');

            $datos = [
                'diagnostico' => $_POST['diagnostico'] ?? '',
                'solucion' => $_POST['solucion'] ?? '',
                'tecnico' => $_POST['tecnico'] ?? '',
                'materiales' => $_POST['materiales'] ?? '',
                'foto_path' => ''
            ];

            // 1. Manejo de materiales y almacén
            $materialesJson = $_POST['materiales_json'] ?? '[]';
            $materialesArr = json_decode($materialesJson, true);

            // 2. Manejo de imagen de cierre
            if (isset($_FILES['foto_cierre']) && $_FILES['foto_cierre']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'public/uploads/mantenimiento_cierre/';
                if (!file_exists($uploadDir))
                    mkdir($uploadDir, 0777, true);

                $ext = strtolower(pathinfo($_FILES['foto_cierre']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $filename = 'cierre_' . $id . '_' . time() . '.' . $ext;
                    $targetPath = $uploadDir . $filename;
                    if (move_uploaded_file($_FILES['foto_cierre']['tmp_name'], $targetPath)) {
                        $datos['foto_path'] = $targetPath;
                    }
                }
            }

            // Iniciar transacción PDO
            $this->db->beginTransaction();

            // A. Actualizar la orden
            if (!$this->ordenModel->cerrarOrden($id, $datos)) {
                throw new Exception("Error al actualizar la orden en BD");
            }

            // B. Procesar materiales (Descontar Stock)
            if ($materialesArr && is_array($materialesArr)) {
                foreach ($materialesArr as $item) {
                    $prodId = $item['id'] ?? $item['id_producto'] ?? 0;
                    $cantUsada = (int) ($item['cantidad'] ?? 0);

                    if ($prodId <= 0 || $cantUsada <= 0)
                        continue;

                    $producto = $this->productoModel->obtenerPorId($prodId);
                    if (!$producto)
                        throw new Exception("Material ID $prodId no encontrado");

                    $stockActual = (int) $producto['stock_actual'];
                    if ($cantUsada > $stockActual) {
                        throw new Exception("Stock insuficiente para " . $producto['nombre'] . " (Disponible: $stockActual)");
                    }

                    // Actualizar Stock
                    if (!$this->productoModel->actualizarStock($prodId, $stockActual - $cantUsada)) {
                        throw new Exception("Error al actualizar inventario de " . $producto['nombre']);
                    }

                    // Registrar Movimiento
                    $obs = "Salida por Cierre de Orden Correctiva #" . ($_POST['folio'] ?? $id);
                    $this->movimientoModel->registrar($prodId, 'salida', $cantUsada, $obs);
                }
            }

            $this->db->commit();

            echo json_encode(['success' => true]);
            exit;

        } catch (Exception $e) {
            if ($this->db && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            ob_clean();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }
    public function apiVaciarPreventivos()
    {
        header("Content-Type: application/json");
        if ($this->preventivoModel->vaciarTodo()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al vaciar la base de datos']);
        }
    }

    public function apiObtenerEquipos()
    {
        if (ob_get_length()) {
            ob_clean();
        }

        header("Content-Type: application/json");

        $equiposPrev = array_filter(array_map('trim', $this->preventivoModel->obtenerEquiposUnicos()));
        $equiposMant = array_filter(array_map('trim', $this->ordenModel->obtenerEquiposUnicos()));
        $equipos = array_values(array_unique(array_merge($equiposPrev, $equiposMant)));
        sort($equipos);

        echo json_encode($equipos);
        exit;
    }

    public function apiObtenerOrdenes()
    {
        if (ob_get_length()) {
            ob_clean();
        }

        header("Content-Type: application/json");
        $ordenes = $this->ordenModel->obtenerTodas();
        echo json_encode($ordenes ?: []);
        exit;
    }
}


