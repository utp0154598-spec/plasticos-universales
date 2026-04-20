<?php
/**
 * API: Obtener una cotización por ID
 */
// Evitar que PHP imprima warnings/notices que rompan JSON
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('html_errors', '0');

// Iniciar buffer para evitar salidas antes del header
ob_start();

// Convertir warnings/notices en excepciones para responder JSON
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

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

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
        ob_end_flush();
        exit;
    }

    if (!isset($_GET['id'])) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'ID requerido']);
        ob_end_flush();
        exit;
    }

    ob_clean();

    $quotationId = (int)$_GET['id'];
    $quotationModel = new QuotationModel();
    $customerModel = new CustomerModel();
    
    $quotation = $quotationModel->getById($quotationId);
    
    if (!$quotation) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Cotización no encontrada']);
        ob_end_flush();
        exit;
    }
    
    // Obtener datos del cliente
    $client = $customerModel->getById($quotation['client_id']);
    
    // Construir respuesta con información completa
    $response = [
        'ok' => true,
        'quotation' => [
            'id' => $quotation['id'],
            'quote_number' => $quotation['quote_number'],
            'client_id' => $quotation['client_id'],
            'client_name' => $client['nombre'] ?? 'N/A',
            'client_email' => $client['email'] ?? '',
            'client_phone' => $client['telefono'] ?? '',
            'client_company' => $client['company'] ?? '',
            'quote_notes' => $quotation['quote_notes'] ?? '',
            'products' => $quotation['products'] ?? [],
            'created_at' => $quotation['created_at']
        ]
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Error en quotation-get.php: " . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}

ob_end_flush();
?>
