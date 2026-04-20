<?php
/**
 * API: Listar todas las cotizaciones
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

    // GET method - listar cotizaciones
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
        ob_end_flush();
        exit;
    }

    ob_clean();

    $status = isset($_GET['status']) ? strtolower(trim((string)$_GET['status'])) : 'active';
    if (!in_array($status, ['active', 'inactive', 'all'], true)) {
        $status = 'active';
    }

    $model = new QuotationModel();
    $quotations = $model->getAll($status);

    // Convertir a formato esperado
    $quotations = array_map(function($q) {
        return [
            'id' => $q['id'],
            'quote_number' => $q['quote_number'],
            'client_id' => $q['client_id'] ?? null,
            'client_name' => $q['client_name'] ?? '',
            'quote_notes' => $q['quote_notes'] ?? '',
            'created_at' => $q['created_at'] ?? date('Y-m-d H:i:s'),
            'activo' => isset($q['activo']) ? (int)$q['activo'] : 1,
            'products' => $q['products'] ?? [],
            'pdf_file' => $q['pdf_file'] ?? null,
            'pdf_path' => $q['pdf_path'] ?? null,
            'results' => $q['results'] ?? [
                'totalWeightKg' => 0,
                'costPerTotalBags' => 0
            ]
        ];
    }, $quotations);

    http_response_code(200);
    echo json_encode([
        'ok' => true,
        'quotations' => $quotations
    ]);
    
} catch (Exception $e) {
    error_log("Error en quotation-list.php: " . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error: ' . $e->getMessage()]);
}

ob_end_flush();
?>
