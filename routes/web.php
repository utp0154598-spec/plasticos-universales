<?php
/**
 * ROUTER - Sistema de ruteo
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

/**
 * Detectar carpeta base automáticamente
 */
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
$basePath = $scriptPath === '/' ? '' : $scriptPath;

/**
 * Remover basePath de la URI
 */
if ($basePath && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Normalizar
$uri = '/' . trim($uri, '/');

// Manejar query string de forma segura
$queryString = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
$queryParams = [];

if ($queryString !== null) {
    parse_str($queryString, $queryParams);
}

$action = $queryParams['action'] ?? null;

// --- Autenticación global: proteger rutas no públicas ---
// Rutas públicas exactas y prefijos que no requieren sesión
$publicExact = [
    '/',
    '/index.php',
    '/index.php/',
    '/usuarios/create',
    '/usuarios/store',
    '/usuarios/view',
    '/usuarios',
    '/logout'
];
$publicPrefixes = [
    '/assets/',
    '/uploads/',
    '/assets/'
];

// Si la ruta no es pública, exigir sesión
$isPublic = in_array($uri, $publicExact, true);
if ($isPublic && ($uri === '/index.php' || $uri === '/index.php/')) {
    if (isset($queryParams['action']) || isset($queryParams['controller'])) {
        $isPublic = false;
    }
}
if (!$isPublic) {
    foreach ($publicPrefixes as $p) {
        if (strpos($uri, $p) === 0) { $isPublic = true; break; }
    }
}

if (!$isPublic) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . $basePath . '/');
        exit;
    }
}

// Compatibility: legacy links using index.php?controller=X&action=Y
if ($uri === '/index.php' || $uri === '/index.php/') {
    $controllerName = $queryParams['controller'] ?? null;
    $actionName = $queryParams['action'] ?? null;
    if ($controllerName) {
        $controllerFile = BASE_PATH . '/app/controllers/' . $controllerName . 'Controller.php';
        if (file_exists($controllerFile)) {
            require $controllerFile;
            $class = $controllerName . 'Controller';
            if (class_exists($class)) {
                $controller = new $class();
                if ($actionName && method_exists($controller, $actionName)) {
                    $controller->{$actionName}();
                    exit;
                }
                if (method_exists($controller, 'index')) {
                    $controller->index();
                    exit;
                }
            }
        }
    }

    // Compatibility: links using only index.php?action=Y (sin controller)
    if (!$controllerName && $actionName) {
        $bagActions = [
            'listarBagCodes',
            'listarBolsas',
            'crearBagCode',
            'crearBolsa',
            'guardarBagCode',
            'editarBagCode',
            'editarBolsa',
            'actualizarBagCode',
            'actualizarBolsa',
            'eliminarBagCode',
            'eliminarBolsa',
        ];

        if (in_array($actionName, $bagActions, true)) {
            $controllerFile = BASE_PATH . '/app/controllers/ProductionController.php';
            require_once $controllerFile;

            $controller = new ProductionController();
            if (method_exists($controller, $actionName)) {
                $controller->{$actionName}();
                exit;
            }
        }

        $controllerMap = [
            'Production',
            'Quotation',
            'Mantenimiento',
            'User'
        ];

        foreach ($controllerMap as $candidate) {
            $controllerFile = BASE_PATH . '/app/controllers/' . $candidate . 'Controller.php';
            if (!file_exists($controllerFile)) {
                continue;
            }

            require_once $controllerFile;
            $class = $candidate . 'Controller';
            if (!class_exists($class)) {
                continue;
            }

            $controller = new $class();
            if (method_exists($controller, $actionName)) {
                $controller->{$actionName}();
                exit;
            }
        }

        http_response_code(404);
        require BASE_PATH . '/views/errors/404.php';
        exit;
    }
}

switch ($uri) {

    /* ================= LOGIN ================= */

    case '/':
        require BASE_PATH . '/views/auth/login.php';
        break;

    // Legacy direct PHP file URLs (rewritten by .htaccess to index.php)
    case '/editar_bolsa.php':
        require_once BASE_PATH . '/app/controllers/ProductionController.php';
        $controller = new ProductionController();
        $controller->editarBagCode();
        exit;

    case '/crear_bolsa.php':
        require_once BASE_PATH . '/app/controllers/ProductionController.php';
        $controller = new ProductionController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->guardarBagCode();
        } else {
            $controller->crearBagCode();
        }
        exit;

    case '/listar_bolsas.php':
        require_once BASE_PATH . '/app/controllers/ProductionController.php';
        $controller = new ProductionController();
        $controller->listarBagCodes();
        exit;

    case '/index.php':
    case '/index.php/':
        if ($action) {
            $bagActions = [
                'listarBagCodes',
                'listarBolsas',
                'crearBagCode',
                'crearBolsa',
                'guardarBagCode',
                'editarBagCode',
                'editarBolsa',
                'actualizarBagCode',
                'actualizarBolsa',
                'eliminarBagCode',
                'eliminarBolsa',
            ];

            if (in_array($action, $bagActions, true)) {
                require_once BASE_PATH . '/app/controllers/ProductionController.php';
                $controller = new ProductionController();
                $controller->{$action}();
                exit;
            }
        }

        http_response_code(404);
        require BASE_PATH . '/intranet/views/errors/404.php';
        break;

    case '/dashboard':
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . $basePath . '/');
            exit;
        }
        require BASE_PATH . '/views/dashboard/index.php';
        break;

    case '/logout':

        // Asegurar que la sesión está iniciada antes de destruirla
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Limpiar todas las variables de sesión
        $_SESSION = array();
        
        // Destruir la cookie de sesión
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        // Destruir la sesión
        session_destroy();
        
        // Redirigir al login
        header('Location: ' . $basePath . '/');
        exit;

    /* ================= USUARIOS ================= */

    case '/usuarios':
        require BASE_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        
        // Si hay parámetro action=view, manejar como API
        if ($action === 'view' && isset($queryParams['id'])) {
            $controller->view($queryParams['id']);
        } else {
            $controller->index();
        }
        break;

    case '/usuarios/view':
        // **RUTA: Para la API JSON de detalles de usuario**
        require BASE_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        
        if (isset($queryParams['id'])) {
            $controller->view($queryParams['id']);
        } else {
            header('HTTP/1.1 400 Bad Request');
            header('Content-Type: application/json');
            echo json_encode(['error' => 'ID de usuario requerido']);
        }
        break;

    case '/usuarios/create':
        require BASE_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->create();
        break;

    case '/usuarios/store':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $basePath . '/usuarios');
            exit;
        }
        require BASE_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->store();
        break;

    case '/usuarios/toggle':
        if (!isset($queryParams['id']) || !isset($queryParams['accion'])) {
            header('Location: ' . $basePath . '/usuarios?error=parametros_faltantes');
            exit;
        }
        require BASE_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->toggle();
        break;

    case '/usuarios/delete':
        if (!isset($queryParams['id'])) {
            header('Location: ' . $basePath . '/usuarios?error=id_requerido');
            exit;
        }
        require BASE_PATH . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->delete();
        break;


        // En tu web.php, agrega estas rutas:

case '/usuarios/edit':
    if (!isset($queryParams['id'])) {
        header('Location: ' . $basePath . '/usuarios?error=id_requerido');
        exit;
    }
    require BASE_PATH . '/app/controllers/UserController.php';
    $controller = new UserController();
    $controller->edit($queryParams['id']);
    break;

case '/usuarios/update':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $basePath . '/usuarios');
        exit;
    }
    require BASE_PATH . '/app/controllers/UserController.php';
    $controller = new UserController();
    $controller->update($_POST['user_id'] ?? 0);
    break;

case '/usuarios/deleteDocument':
    if (!isset($queryParams['id'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'ID requerido']);
        exit;
    }
    require BASE_PATH . '/app/controllers/UserController.php';
    $controller = new UserController();
    $controller->deleteDocument();
    break;

case '/usuarios/deleteContact':
    if (!isset($queryParams['id'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'ID requerido']);
        exit;
    }
    require BASE_PATH . '/app/controllers/UserController.php';
    $controller = new UserController();
    $controller->deleteContact();
    break;
    
    /* ================= ALMACÉN ================= */
case '/almacen':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->index();
    break;

case '/intranet/almacen/agregar':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->agregar();
    break;

case '/intranet/almacen/movimientos':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->movimientos();
    break;

case '/almacen/historial':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->historial();
    break;

// API: Almacén
case '/almacen/api/obtener_productos':
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->apiObtenerProductos();
    break;

case '/almacen/api/guardar_producto':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->apiGuardarProducto();
    break;

case '/almacen/api/actualizar_producto':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->apiActualizarProducto();
    break;

case '/almacen/api/por_qr':
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->apiObtenerPorQR();
    break;

case '/almacen/api/procesar_movimiento':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->apiProcesarMovimiento();
    break;

case '/almacen/api/historial':
    require BASE_PATH . '/app/controllers/AlmacenController.php';
    $controller = new AlmacenController();
    $controller->apiHistorialMovimiento();
    break;

    /* ================= MANTENIMIENTO ================= */
case '/mantenimiento':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->index();
    break;

case '/mantenimiento/nueva':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->nueva_orden();
    break;

case '/mantenimiento/preventivo':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->preventivo();
    break;

case '/mantenimiento/equipos':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->equipos();
    break;

case '/mantenimiento/equipo':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->detalle_equipo();
    break;

case '/mantenimiento/api/obtener_equipos':
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiObtenerEquipos();
    break;

// API: Mantenimiento
case '/mantenimiento/api/guardar_orden':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiGuardarOrden();
    break;

case '/mantenimiento/api/programar_preventivo':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiProgramarPreventivo();
    break;

case '/mantenimiento/api/completar_preventivo':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiCompletarPreventivo();
    break;

case '/mantenimiento/editar_preventivo':
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->editar_preventivo();
    break;

case '/mantenimiento/api/actualizar_preventivo':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiActualizarPreventivo();
    break;

case '/mantenimiento/api/guardar_tarea':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiGuardarTarea();
    break;

case '/mantenimiento/api/eliminar_tarea':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiEliminarTarea();
    break;

case '/mantenimiento/api/obtener_tareas':
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiObtenerTareasMantenimiento();
    break;

case '/mantenimiento/api/obtener_tareas_equipo':
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiObtenerTareasPorEquipo();
    break;

case '/mantenimiento/api/obtener_ordenes':
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiObtenerOrdenes();
    break;

case '/mantenimiento/api/cerrar_orden':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiCerrarOrden();
    break;

case '/mantenimiento/api/vaciar_preventivos':
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('HTTP/1.1 405 Method Not Allowed'); exit; }
    require BASE_PATH . '/app/controllers/MantenimientoController.php';
    $controller = new MantenimientoController();
    $controller->apiVaciarPreventivos();
    break;

    /* ================= PERFIL ================= */
case '/perfil/actividad':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/PerfilController.php';
    $controller = new PerfilController();
    $controller->mi_actividad();
    break;

    /* ================= PRODUCCIÓN ================= */
case '/produccion':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/ProductionController.php';
    $controller = new ProductionController();
    if ($action) {
        if (method_exists($controller, $action)) {
            $controller->{$action}();
        } else {
            http_response_code(404);
            require BASE_PATH . '/views/errors/404.php';
        }
    } else {
        $controller->index();
    }
    break;

    /* ================= VENTAS ================= */
case '/ventas':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/ventas/index.php';
    break;

case '/ventas/historial':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/ventas/historial.php';
    break;

case '/ventas/historial-desactivadas':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/ventas/historial_desactivadas.php';
    break;
		
case '/ventas/muestras':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/ventas/muestras.php';
    break;

case '/ventas/ordenes-compra':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/ventas/ordenes_compra.php';
    break;

case '/ventas/concentrado-nb':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/ventas/concentrado_nb.php';
    break;

    /* ================= PLANEACIÓN ================= */
case '/planeacion':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/planeacion/index.php';
    break;

case '/planeacion/produccion':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/planeacion/produccion.php';
    break;

case '/planeacion/trazabilidad':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/planeacion/trazabilidad.php';
    break;

case '/planeacion/seguimiento':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/planeacion/seguimiento.php';
    break;

    /* ================= COTIZACIONES ================= */
case '/cotizaciones':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/app/controllers/QuotationController.php';
    $controller = new QuotationController();
    $controller->index();
    break;
 /* ================= LOGÍSTICA ================= */
case '/logistica':
    if (!isset($_SESSION['user_id'])) { header('Location: ' . $basePath . '/'); exit; }
    require BASE_PATH . '/views/logistica/index.php';
    break;

    /* ================= 404 ================= */

    default:
        http_response_code(404);
        require BASE_PATH . '/views/errors/404.php';
        break;
}