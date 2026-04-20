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

    if (!is_array($input)) {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'JSON invalido']);
        ob_end_flush();
        exit;
    }

    $items = $input['items'] ?? [];
    if (!is_array($items)) {
        $items = [];
    }

    $model = new OrdenCompraModel();
    $payload = [
        'folio' => trim((string)($input['folio'] ?? '')),
        'para_nombre' => trim((string)($input['para_nombre'] ?? '')),
        'para_referencia' => trim((string)($input['para_referencia'] ?? '')),
        'enviar_a' => trim((string)($input['enviar_a'] ?? '')),
        'fecha_pedido' => trim((string)($input['fecha_pedido'] ?? '')),
        'solicitante' => trim((string)($input['solicitante'] ?? ($_SESSION['user_name'] ?? ''))),
        'fecha_entrega' => trim((string)($input['fecha_entrega'] ?? '')),
        'envio' => trim((string)($input['envio'] ?? '')),
        'referencia' => trim((string)($input['referencia'] ?? '')),
        'departamento' => trim((string)($input['departamento'] ?? '')),
        'terminos' => trim((string)($input['terminos'] ?? '')),
        'items' => $items,
        'comentarios' => trim((string)($input['comentarios'] ?? '')),
        'iva' => is_numeric($input['iva'] ?? null) ? (float)$input['iva'] : 0,
        'total' => is_numeric($input['total'] ?? null) ? (float)$input['total'] : 0,
        'created_by_user_id' => (int)$_SESSION['user_id'],
        'created_by_name' => trim((string)($_SESSION['user_name'] ?? ''))
    ];

    if ($payload['para_nombre'] === '' || $payload['solicitante'] === '') {
        ob_clean();
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Faltan datos principales']);
        ob_end_flush();
        exit;
    }

    $id = (int)($input['id'] ?? 0);
    if ($id <= 0 && ($payload['folio'] === '' || $payload['folio'] === 'OC-0001')) {
        $payload['folio'] = '';
    }
    $savedId = $id > 0 ? $model->update($id, $payload) : $model->create($payload);

    if (!$savedId) {
        ob_clean();
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'No se pudo guardar la orden']);
        ob_end_flush();
        exit;
    }

    $order = $model->getById($id > 0 ? $id : $savedId);

    ob_clean();
    echo json_encode([
        'ok' => true,
        'message' => $id > 0 ? 'Orden actualizada correctamente' : 'Orden creada correctamente',
        'order' => $order
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    error_log('Error en orden-compra-save.php: ' . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error del servidor']);
}

ob_end_flush();