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
    if (empty($_SESSION['user_id'])) {
        ob_clean();
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'No autenticado']);
        ob_end_flush();
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        ob_clean();
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Metodo no permitido']);
        ob_end_flush();
        exit;
    }

    $baseDir = realpath(__DIR__ . '/../../');
    if (!$baseDir) {
        throw new Exception('No se pudo resolver directorio base');
    }

    require_once $baseDir . '/config/app.php';
    require_once $baseDir . '/config/database.php';
    require_once __DIR__ . '/../OrdenCompraModel.php';

    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true);
    $id = (int)($input['id'] ?? 0);

    if ($id <= 0) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'ID invalido']);
        ob_end_flush();
        exit;
    }

    $model = new OrdenCompraModel();
    $ok = $model->delete($id);

    ob_clean();
    echo json_encode([
        'ok' => (bool)$ok,
        'message' => $ok ? 'Orden eliminada correctamente' : 'No se pudo eliminar la orden'
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    error_log('Error en orden-compra-delete.php: ' . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor']);
}

ob_end_flush();