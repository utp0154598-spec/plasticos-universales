<?php
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('html_errors', '0');

ob_start();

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
    require_once $baseDir . '/models/SampleModel.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Metodo no permitido']);
        ob_end_flush();
        exit;
    }

    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true);

    if (!is_array($input)) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'JSON invalido']);
        ob_end_flush();
        exit;
    }

    $rawCustomerId = $input['customerId'] ?? null;
    $customerId = is_numeric($rawCustomerId) ? (int)$rawCustomerId : null;
    $width = (float)($input['width'] ?? 0);
    $length = (float)($input['length'] ?? 0);
    $fuelle = (float)($input['fuelle'] ?? 0);
    $gauge = (float)($input['gauge'] ?? 0);

    if ($width <= 0 || $length <= 0 || $gauge <= 0) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Ancho, largo y calibre son requeridos']);
        ob_end_flush();
        exit;
    }

    $payload = [
        'customer_id' => ($customerId !== null && $customerId > 0) ? $customerId : null,
        'width' => $width,
        'length' => $length,
        'fuelle' => $fuelle,
        'gauge' => $gauge,
        'aditivo' => trim((string)($input['aditivo'] ?? '')),
        'color' => trim((string)($input['color'] ?? '')),
        'paqueteria' => trim((string)($input['paqueteria'] ?? '')),
        'direccion_envio' => trim((string)($input['direccionEnvio'] ?? '')),
        'nombre_envio' => trim((string)($input['nombreEnvio'] ?? '')),
        'telefono_envio' => trim((string)($input['telefonoEnvio'] ?? '')),
        'status' => trim((string)($input['status'] ?? 'pendiente'))
    ];

    $model = new SampleModel();
    $newId = $model->create($payload);

    if (!$newId) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'No se pudo guardar la muestra']);
        ob_end_flush();
        exit;
    }

    ob_clean();
    echo json_encode([
        'ok' => true,
        'id' => $newId,
        'message' => 'Muestra creada exitosamente'
    ]);
} catch (Exception $e) {
    error_log('Error en sample-save.php: ' . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}

ob_end_flush();
