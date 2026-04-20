<?php
/**
 * API: Guardar cotización
 */
// Evitar que PHP imprima warnings/notices que rompan JSON
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Iniciar buffer para evitar salidas antes del header
ob_start();

session_start();

header('Content-Type: application/json; charset=utf-8');

try {
    $baseDir = realpath(__DIR__ . '/../../');
    
    if (!$baseDir) {
        throw new Exception('No se pudo resolver directorio base');
    }
    
    require_once $baseDir . '/config/app.php';
    require_once $baseDir . '/config/database.php';
    require_once $baseDir . '/models/QuotationModel.php';
    require_once $baseDir . '/models/CustomerModel.php';
    require_once $baseDir . '/controllers/QuotationController.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
        ob_end_flush();
        exit;
    }

    ob_clean();
    $controller = new QuotationController();
    $controller->saveQuotation();
    
} catch (Exception $e) {
    error_log("Error en quotation-save.php: " . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error: ' . $e->getMessage()]);
}

ob_end_flush();
?>
