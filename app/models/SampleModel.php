<?php
require_once __DIR__ . '/../config/database.php';

class SampleModel {
    private $conn;
    private $table = 'sales_samples';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        $this->ensureCustomerIsNullable();
    }

    private function ensureCustomerIsNullable() {
        try {
            $sql = "SELECT IS_NULLABLE, COLUMN_TYPE
                    FROM information_schema.COLUMNS
                    WHERE TABLE_SCHEMA = DATABASE()
                      AND TABLE_NAME = :table_name
                      AND COLUMN_NAME = 'customer_id'
                    LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':table_name', $this->table, PDO::PARAM_STR);
            $stmt->execute();
            $column = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$column) {
                return;
            }

            if (strtoupper((string)$column['IS_NULLABLE']) === 'YES') {
                return;
            }

            $columnType = !empty($column['COLUMN_TYPE']) ? $column['COLUMN_TYPE'] : 'int(11)';
            $alterSql = "ALTER TABLE {$this->table} MODIFY customer_id {$columnType} NULL";
            $this->conn->exec($alterSql);
        } catch (Exception $e) {
            // Si no hay permisos de ALTER o cambia el esquema, no romper flujo de lectura.
            error_log('SampleModel::ensureCustomerIsNullable: ' . $e->getMessage());
        }
    }



    public function getAll() {
        $sql = "SELECT s.*, c.nombre AS customer_name
                FROM {$this->table} s
                LEFT JOIN customers c ON c.customer_id = s.customer_id
                ORDER BY s.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * @param array<string, mixed> $data
     * @return int|false
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table}
            (customer_id, width, length, fuelle, gauge, aditivo, color, paqueteria, direccion_envio, nombre_envio, telefono_envio, status)
            VALUES
            (:customer_id, :width, :length, :fuelle, :gauge, :aditivo, :color, :paqueteria, :direccion_envio, :nombre_envio, :telefono_envio, :status)";

        $stmt = $this->conn->prepare($sql);
        if (isset($data['customer_id']) && $data['customer_id'] !== null && (int)$data['customer_id'] > 0) {
            $stmt->bindValue(':customer_id', (int)$data['customer_id'], PDO::PARAM_INT);
        } else {
            $stmt->bindValue(':customer_id', null, PDO::PARAM_NULL);
        }
        $stmt->bindValue(':width', (float)$data['width']);
        $stmt->bindValue(':length', (float)$data['length']);
        $stmt->bindValue(':fuelle', (float)$data['fuelle']);
        $stmt->bindValue(':gauge', (float)$data['gauge']);
        $stmt->bindValue(':aditivo', $data['aditivo'] !== '' ? $data['aditivo'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':color', $data['color'] !== '' ? $data['color'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':paqueteria', $data['paqueteria'] !== '' ? $data['paqueteria'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':direccion_envio', $data['direccion_envio'] !== '' ? $data['direccion_envio'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':nombre_envio', $data['nombre_envio'] !== '' ? $data['nombre_envio'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':telefono_envio', $data['telefono_envio'] !== '' ? $data['telefono_envio'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':status', in_array($data['status'], ['pendiente', 'finalizado'], true) ? $data['status'] : 'pendiente', PDO::PARAM_STR);

        if (!$stmt->execute()) {
            return false;
        }

        return (int)$this->conn->lastInsertId();
    }

    public function updateStatus($id, $status) {
        if (!in_array($status, ['pendiente', 'finalizado'], true)) {
            return false;
        }

        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * @param int $id
     * @param array<string, mixed> $data
     */
    public function update($id, $data) {
        if ((int)$id <= 0) {
            return false;
        }

        $sql = "UPDATE {$this->table} SET
            customer_id = :customer_id,
            width = :width,
            length = :length,
            fuelle = :fuelle,
            gauge = :gauge,
            aditivo = :aditivo,
            color = :color,
            paqueteria = :paqueteria,
            direccion_envio = :direccion_envio,
            nombre_envio = :nombre_envio,
            telefono_envio = :telefono_envio,
            status = :status
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        if (isset($data['customer_id']) && $data['customer_id'] !== null && (int)$data['customer_id'] > 0) {
            $stmt->bindValue(':customer_id', (int)$data['customer_id'], PDO::PARAM_INT);
        } else {
            $stmt->bindValue(':customer_id', null, PDO::PARAM_NULL);
        }
        $stmt->bindValue(':width', (float)$data['width']);
        $stmt->bindValue(':length', (float)$data['length']);
        $stmt->bindValue(':fuelle', (float)$data['fuelle']);
        $stmt->bindValue(':gauge', (float)$data['gauge']);
        $stmt->bindValue(':aditivo', $data['aditivo'] !== '' ? $data['aditivo'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':color', $data['color'] !== '' ? $data['color'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':paqueteria', $data['paqueteria'] !== '' ? $data['paqueteria'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':direccion_envio', $data['direccion_envio'] !== '' ? $data['direccion_envio'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':nombre_envio', $data['nombre_envio'] !== '' ? $data['nombre_envio'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':telefono_envio', $data['telefono_envio'] !== '' ? $data['telefono_envio'] : null, PDO::PARAM_STR);
        $stmt->bindValue(':status', in_array($data['status'], ['pendiente', 'finalizado'], true) ? $data['status'] : 'pendiente', PDO::PARAM_STR);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete($id) {
        if ((int)$id <= 0) {
            return false;
        }

        $sql = "DELETE FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
