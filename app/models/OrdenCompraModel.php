<?php
require_once __DIR__ . '/../config/database.php';

class OrdenCompraModel {
    private $conn;
    private $table = 'ordenes_compra';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        $this->ensureTableExists();
        $this->ensureSchema();
    }

    public function getConnection() {
        return $this->conn;
    }

    private function ensureTableExists() {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->table} (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            folio VARCHAR(30) NOT NULL UNIQUE,
            para_nombre VARCHAR(150) NOT NULL,
            para_referencia VARCHAR(120) DEFAULT NULL,
            enviar_a TEXT DEFAULT NULL,
            fecha_pedido DATE NOT NULL,
            solicitante VARCHAR(150) NOT NULL,
            fecha_entrega DATE DEFAULT NULL,
            envio VARCHAR(120) DEFAULT NULL,
            referencia VARCHAR(120) DEFAULT NULL,
            departamento VARCHAR(120) DEFAULT NULL,
            terminos VARCHAR(120) DEFAULT NULL,
            items_json LONGTEXT NOT NULL,
            comentarios TEXT DEFAULT NULL,
            subtotal DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            iva DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            created_by_user_id INT UNSIGNED NOT NULL,
            created_by_name VARCHAR(180) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_fecha_pedido (fecha_pedido),
            INDEX idx_created_by (created_by_user_id),
            INDEX idx_folio (folio)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        try {
            $this->conn->exec($sql);
        } catch (Exception $e) {
            error_log('OrdenCompraModel::ensureTableExists: ' . $e->getMessage());
        }
    }

    private function ensureSchema() {
        $columns = [
            'folio' => "VARCHAR(30) NOT NULL DEFAULT ''",
            'para_nombre' => "VARCHAR(150) NOT NULL DEFAULT ''",
            'para_referencia' => "VARCHAR(120) DEFAULT NULL",
            'enviar_a' => "TEXT DEFAULT NULL",
            'fecha_pedido' => "DATE NOT NULL DEFAULT '1970-01-01'",
            'solicitante' => "VARCHAR(150) NOT NULL DEFAULT ''",
            'fecha_entrega' => "DATE DEFAULT NULL",
            'envio' => "VARCHAR(120) DEFAULT NULL",
            'referencia' => "VARCHAR(120) DEFAULT NULL",
            'departamento' => "VARCHAR(120) DEFAULT NULL",
            'terminos' => "VARCHAR(120) DEFAULT NULL",
            'items_json' => "LONGTEXT NOT NULL",
            'comentarios' => "TEXT DEFAULT NULL",
            'subtotal' => "DECIMAL(12,2) NOT NULL DEFAULT 0.00",
            'iva' => "DECIMAL(12,2) NOT NULL DEFAULT 0.00",
            'total' => "DECIMAL(12,2) NOT NULL DEFAULT 0.00",
            'created_by_user_id' => "INT UNSIGNED DEFAULT NULL",
            'created_by_name' => "VARCHAR(180) DEFAULT NULL",
            'created_at' => "DATETIME NULL DEFAULT CURRENT_TIMESTAMP",
            'updated_at' => "DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
        ];

        foreach ($columns as $columnName => $definition) {
            if (!$this->columnExists($columnName)) {
                try {
                    $this->conn->exec("ALTER TABLE {$this->table} ADD COLUMN {$columnName} {$definition}");
                } catch (Exception $e) {
                    error_log('OrdenCompraModel::ensureSchema add ' . $columnName . ': ' . $e->getMessage());
                }
            }
        }
    }

    private function columnExists($columnName) {
        try {
            $sql = "SELECT COUNT(*) FROM information_schema.COLUMNS
                    WHERE TABLE_SCHEMA = DATABASE()
                      AND TABLE_NAME = :table_name
                      AND COLUMN_NAME = :column_name";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':table_name' => $this->table,
                ':column_name' => $columnName
            ]);

            return ((int)$stmt->fetchColumn()) > 0;
        } catch (Exception $e) {
            error_log('OrdenCompraModel::columnExists ' . $columnName . ': ' . $e->getMessage());
            return false;
        }
    }

    private function generateFolio() {
        try {
            $sql = "SELECT COALESCE(MAX(CAST(SUBSTRING(folio, 4) AS UNSIGNED)), 0) AS max_num
                    FROM {$this->table}
                    WHERE folio LIKE 'OC-%' OR folio LIKE 'OC %'";
            $stmt = $this->conn->query($sql);
            $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
            $next = ((int)($row['max_num'] ?? 0)) + 1;
            return 'OC-' . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
        } catch (Exception $e) {
            error_log('OrdenCompraModel::generateFolio: ' . $e->getMessage());
            return 'OC-' . date('YmdHis');
        }
    }

    public function getNextFolio() {
        return $this->generateFolio();
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC, id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        foreach ($rows as &$row) {
            $row['items'] = $this->decodeItems($row['items_json'] ?? '[]');
        }

        return $rows;
    }

    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $row['items'] = $this->decodeItems($row['items_json'] ?? '[]');
        }

        return $row ?: null;
    }

    public function create($data) {
        $items = $this->normalizeItems($data['items'] ?? []);
        if (empty($items)) {
            return false;
        }

        $totals = $this->calculateTotals($items, $data);
        $folio = !empty($data['folio']) ? trim((string)$data['folio']) : $this->generateFolio();

        $sql = "INSERT INTO {$this->table}
            (folio, para_nombre, para_referencia, enviar_a, fecha_pedido, solicitante, fecha_entrega, envio, referencia, departamento, terminos, items_json, comentarios, subtotal, iva, total, created_by_user_id, created_by_name)
            VALUES
            (:folio, :para_nombre, :para_referencia, :enviar_a, :fecha_pedido, :solicitante, :fecha_entrega, :envio, :referencia, :departamento, :terminos, :items_json, :comentarios, :subtotal, :iva, :total, :created_by_user_id, :created_by_name)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':folio', $folio, PDO::PARAM_STR);
        $stmt->bindValue(':para_nombre', trim((string)($data['para_nombre'] ?? '')), PDO::PARAM_STR);
        $stmt->bindValue(':para_referencia', $this->nullableString($data['para_referencia'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':enviar_a', $this->nullableString($data['enviar_a'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':fecha_pedido', $this->normalizeDate($data['fecha_pedido'] ?? date('Y-m-d')), PDO::PARAM_STR);
        $stmt->bindValue(':solicitante', trim((string)($data['solicitante'] ?? '')), PDO::PARAM_STR);
        $stmt->bindValue(':fecha_entrega', $this->nullableDate($data['fecha_entrega'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':envio', $this->nullableString($data['envio'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':referencia', $this->nullableString($data['referencia'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':departamento', $this->nullableString($data['departamento'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':terminos', $this->nullableString($data['terminos'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':items_json', json_encode($items, JSON_UNESCAPED_UNICODE), PDO::PARAM_STR);
        $stmt->bindValue(':comentarios', $this->nullableString($data['comentarios'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':subtotal', $totals['subtotal']);
        $stmt->bindValue(':iva', $totals['iva']);
        $stmt->bindValue(':total', $totals['total']);
        $stmt->bindValue(':created_by_user_id', (int)($data['created_by_user_id'] ?? 0), PDO::PARAM_INT);
        $stmt->bindValue(':created_by_name', trim((string)($data['created_by_name'] ?? '')), PDO::PARAM_STR);

        if (!$stmt->execute()) {
            return false;
        }

        return (int)$this->conn->lastInsertId();
    }

    public function update($id, $data) {
        $items = $this->normalizeItems($data['items'] ?? []);
        if (empty($items) || (int)$id <= 0) {
            return false;
        }

        $totals = $this->calculateTotals($items, $data);

        $sql = "UPDATE {$this->table} SET
            para_nombre = :para_nombre,
            para_referencia = :para_referencia,
            enviar_a = :enviar_a,
            fecha_pedido = :fecha_pedido,
            solicitante = :solicitante,
            fecha_entrega = :fecha_entrega,
            envio = :envio,
            referencia = :referencia,
            departamento = :departamento,
            terminos = :terminos,
            items_json = :items_json,
            comentarios = :comentarios,
            subtotal = :subtotal,
            iva = :iva,
            total = :total,
            updated_at = NOW()
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':para_nombre', trim((string)($data['para_nombre'] ?? '')), PDO::PARAM_STR);
        $stmt->bindValue(':para_referencia', $this->nullableString($data['para_referencia'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':enviar_a', $this->nullableString($data['enviar_a'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':fecha_pedido', $this->normalizeDate($data['fecha_pedido'] ?? date('Y-m-d')), PDO::PARAM_STR);
        $stmt->bindValue(':solicitante', trim((string)($data['solicitante'] ?? '')), PDO::PARAM_STR);
        $stmt->bindValue(':fecha_entrega', $this->nullableDate($data['fecha_entrega'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':envio', $this->nullableString($data['envio'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':referencia', $this->nullableString($data['referencia'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':departamento', $this->nullableString($data['departamento'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':terminos', $this->nullableString($data['terminos'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':items_json', json_encode($items, JSON_UNESCAPED_UNICODE), PDO::PARAM_STR);
        $stmt->bindValue(':comentarios', $this->nullableString($data['comentarios'] ?? null), PDO::PARAM_STR);
        $stmt->bindValue(':subtotal', $totals['subtotal']);
        $stmt->bindValue(':iva', $totals['iva']);
        $stmt->bindValue(':total', $totals['total']);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    private function normalizeItems($items) {
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            $items = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($items)) {
            return [];
        }

        $normalized = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $description = trim((string)($item['description'] ?? $item['descripcion'] ?? ''));
            $quantity = (float)($item['quantity'] ?? $item['cantidad'] ?? 0);
            $price = (float)($item['price'] ?? $item['precio'] ?? 0);
            $unit = trim((string)($item['unit'] ?? $item['unidad'] ?? ''));
            $code = trim((string)($item['code'] ?? $item['codigo'] ?? ''));

            if ($description === '' || $quantity <= 0) {
                continue;
            }

            $total = isset($item['total']) ? (float)$item['total'] : round($quantity * $price, 2);

            $normalized[] = [
                'code' => $code,
                'quantity' => $quantity,
                'unit' => $unit,
                'description' => $description,
                'price' => $price,
                'total' => $total
            ];
        }

        return $normalized;
    }

    private function calculateTotals(array $items, array $data) {
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += (float)($item['total'] ?? 0);
        }

        $subtotal = round($subtotal, 2);
        $iva = isset($data['iva']) && $data['iva'] !== '' ? round((float)$data['iva'], 2) : 0.0;
        $total = isset($data['total']) && $data['total'] !== '' ? round((float)$data['total'], 2) : round($subtotal + $iva, 2);

        return [
            'subtotal' => $subtotal,
            'iva' => $iva,
            'total' => $total
        ];
    }

    private function decodeItems($itemsJson) {
        $decoded = json_decode((string)$itemsJson, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function nullableString($value) {
        $value = trim((string)($value ?? ''));
        return $value === '' ? null : $value;
    }

    private function nullableDate($value) {
        $value = trim((string)($value ?? ''));
        return $value === '' ? null : $this->normalizeDate($value);
    }

    private function normalizeDate($value) {
        $value = trim((string)$value);
        if ($value === '') {
            return date('Y-m-d');
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return date('Y-m-d');
        }

        return date('Y-m-d', $timestamp);
    }
}
?>