<?php
// Evitar que PHP imprima warnings/notices que rompan JSON
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Iniciar buffer para evitar salidas antes del header
ob_start();

session_start();

// Headers antes de cualquier salida
header('Content-Type: application/json; charset=utf-8');

try {
    // Cargar autoloader o requires
    $baseDir = realpath(__DIR__ . '/../../');
    
    if (!$baseDir) {
        throw new Exception('No se pudo resolver directorio base');
    }
    
    require_once $baseDir . '/config/database.php';
    require_once $baseDir . '/models/CustomerModel.php';
    
    // Validar método
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido', 'clients' => []]);
        ob_end_flush();
        exit;
    }

    // Obtener parámetros
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

    // Limitar límite a máximo 100
    $limit = min($limit, 100);

    // Crear modelo y buscar
    $customerModel = new CustomerModel();
    $clients = $customerModel->searchByQuery($query, $limit);

    // Limpiar buffer y enviar respuesta
    ob_clean();
    echo json_encode([
        'ok' => true,
        'clients' => $clients ?: []
    ]);
    
} catch (Exception $e) {
    // Capturar cualquier error y retornarlo como JSON
    error_log("Error en client-search.php: " . $e->getMessage());
    
    ob_clean();
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Error al buscar clientes: ' . $e->getMessage(),
        'clients' => []
    ]);
}

ob_end_flush();
?>
