<?php

require_once __DIR__ . '/../config/database.php';

class WhatsAppNotifier
{
    private $config;
    private $cachePath;

    public function __construct(array $config = [])
    {
        $defaults = [
            'enabled' => false,
            'provider' => 'meta_cloud',
            'phone_number_id' => '',
            'access_token' => '',
            'template_name' => '',
            'template_language' => 'es_MX',
            'recipients_from_users' => true,
            'recipients' => [],
            'cooldown_minutes' => 120,
            'inventory_url' => 'index.php?action=listarCostales',
        ];

        $this->config = array_merge($defaults, $config);
        $this->cachePath = __DIR__ . '/../../storage/cache/whatsapp_stock_alerts.json';
    }

    public function sendLowStockAlerts(array $stockSemaforo)
    {
        if (empty($this->config['enabled'])) {
            return ['sent' => 0, 'skipped' => count($stockSemaforo), 'disabled' => true];
        }

        $recipients = $this->normalizeRecipients($this->config['recipients'] ?? []);
        if (!empty($this->config['recipients_from_users'])) {
            $dbRecipients = $this->getRecipientsFromActiveUsers();
            $recipients = $this->normalizeRecipients(array_merge($recipients, $dbRecipients));
        }
        if (empty($recipients)) {
            return ['sent' => 0, 'skipped' => count($stockSemaforo), 'error' => 'No hay destinatarios WhatsApp configurados.'];
        }

        $cache = $this->loadCache();
        $now = time();
        $cooldownSeconds = max(60, ((int)$this->config['cooldown_minutes']) * 60);

        $sent = 0;
        $skipped = 0;

        foreach ($stockSemaforo as $item) {
            $estado = strtolower((string)($item['estado'] ?? 'verde'));
            if ($estado !== 'amarillo' && $estado !== 'rojo') {
                continue;
            }

            $tipo = strtoupper(trim((string)($item['tipo_material'] ?? $item['tipo'] ?? 'MATERIAL')));
            $cacheKey = 'stock_' . $tipo;

            $last = $cache[$cacheKey] ?? null;
            $estadoCambio = !$last || ($last['estado'] ?? '') !== $estado;
            $cooldownCumplido = !$last || ($now - (int)($last['sent_at'] ?? 0)) >= $cooldownSeconds;

            if (!$estadoCambio && !$cooldownCumplido) {
                $skipped++;
                continue;
            }

            $message = $this->buildLowStockMessage($item);
            $sentAnyRecipient = false;

            foreach ($recipients as $phone) {
                if ($this->sendTextMessage($phone, $message, $item)) {
                    $sentAnyRecipient = true;
                }
            }

            if ($sentAnyRecipient) {
                $sent++;
                $cache[$cacheKey] = [
                    'estado' => $estado,
                    'sent_at' => $now,
                    'kg_disponibles' => (float)($item['kg_disponibles'] ?? 0),
                ];
            }
        }

        $this->saveCache($cache);

        return ['sent' => $sent, 'skipped' => $skipped];
    }

    private function buildLowStockMessage(array $item)
    {
        $tipo = strtoupper(trim((string)($item['tipo_material'] ?? $item['tipo'] ?? 'MATERIAL')));
        $kg = number_format((float)($item['kg_disponibles'] ?? 0), 2);
        $umbral = number_format((float)($item['umbral_kg'] ?? 0), 2);
        $estado = strtoupper((string)($item['estado'] ?? 'AMARILLO'));
        $url = trim((string)($this->config['inventory_url'] ?? ''));

        $body = "ALERTA INVENTARIO {$estado}\n";
        $body .= "Tipo: {$tipo}\n";
        $body .= "Disponible: {$kg} kg\n";
        $body .= "Umbral: {$umbral} kg";

        if ($url !== '') {
            $body .= "\nRevisar: {$url}";
        }

        return $body;
    }

    private function sendTextMessage($to, $message, array $item = [])
    {
        $provider = strtolower((string)($this->config['provider'] ?? 'meta_cloud'));
        if ($provider !== 'meta_cloud') {
            return false;
        }

        if (!function_exists('curl_init')) {
            error_log('WhatsAppNotifier: cURL no disponible en PHP.');
            return false;
        }

        $phoneNumberId = trim((string)($this->config['phone_number_id'] ?? ''));
        $token = trim((string)($this->config['access_token'] ?? ''));
        if ($phoneNumberId === '' || $token === '') {
            error_log('WhatsAppNotifier: phone_number_id o access_token vacio.');
            return false;
        }

        $endpoint = 'https://graph.facebook.com/v21.0/' . rawurlencode($phoneNumberId) . '/messages';
        $templateName = trim((string)($this->config['template_name'] ?? ''));
        $templateLanguage = trim((string)($this->config['template_language'] ?? 'es_MX'));

        if ($templateName !== '') {
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => $templateLanguage,
                    ],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => $this->buildTemplateParameters($item),
                        ],
                    ],
                ],
            ];
        } else {
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => [
                    'preview_url' => false,
                    'body' => $message,
                ],
            ];
        }

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false || $httpCode < 200 || $httpCode >= 300) {
            $errorMsg = curl_error($ch);
            error_log('WhatsAppNotifier: fallo envio a ' . $to . ' HTTP ' . $httpCode . ' ' . $errorMsg . ' resp=' . (string)$response);
            curl_close($ch);
            return false;
        }

        curl_close($ch);
        return true;
    }

    private function buildTemplateParameters(array $item)
    {
        $tipo = strtoupper(trim((string)($item['tipo_material'] ?? $item['tipo'] ?? 'MATERIAL')));
        $estado = strtoupper((string)($item['estado'] ?? 'AMARILLO'));
        $kg = number_format((float)($item['kg_disponibles'] ?? 0), 2);
        $umbral = number_format((float)($item['umbral_kg'] ?? 0), 2);
        $url = trim((string)($this->config['inventory_url'] ?? ''));

        return [
            ['type' => 'text', 'text' => $estado],
            ['type' => 'text', 'text' => $tipo],
            ['type' => 'text', 'text' => $kg],
            ['type' => 'text', 'text' => $umbral],
            ['type' => 'text', 'text' => $url !== '' ? $url : '-'],
        ];
    }

    private function normalizeRecipients(array $recipients)
    {
        $out = [];
        foreach ($recipients as $phone) {
            $clean = preg_replace('/\D+/', '', (string)$phone);
            if ($clean !== '') {
                $out[] = $clean;
            }
        }
        return array_values(array_unique($out));
    }

    private function getRecipientsFromActiveUsers()
    {
        try {
            $db = new Database();
            $conn = $db->connect();
            if (!$conn) {
                return [];
            }

            if (!$this->columnExists($conn, 'user', 'whatsapp_stock_alerts')) {
                return [];
            }

            $stmt = $conn->prepare("SELECT telefono FROM user WHERE COALESCE(estado, 'activo') = 'activo' AND COALESCE(whatsapp_stock_alerts, 0) = 1 AND telefono IS NOT NULL AND TRIM(telefono) <> ''");
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $phones = [];
            foreach ($rows as $row) {
                $phones[] = (string)($row['telefono'] ?? '');
            }

            return $phones;
        } catch (Exception $e) {
            error_log('WhatsAppNotifier: no se pudieron cargar telefonos de usuarios: ' . $e->getMessage());
            return [];
        }
    }

    private function columnExists($conn, $table, $column)
    {
        try {
            $stmt = $conn->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
            $stmt->execute([$column]);
            return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return false;
        }
    }

    private function loadCache()
    {
        if (!is_file($this->cachePath)) {
            return [];
        }

        $raw = @file_get_contents($this->cachePath);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    private function saveCache(array $cache)
    {
        $dir = dirname($this->cachePath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        @file_put_contents($this->cachePath, json_encode($cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}