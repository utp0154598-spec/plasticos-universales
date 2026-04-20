<?php
require_once __DIR__ . '/../config/database.php';

class CustomerModel {
    private $conn;
    private $hasActivoColumn = null;
    private $customerColumns = null;
    private $workOrdersColumns = null;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    private function hasActivoColumn() {
        if ($this->hasActivoColumn !== null) {
            return $this->hasActivoColumn;
        }

        try {
            $stmt = $this->conn->prepare("SHOW COLUMNS FROM customers LIKE 'activo'");
            $stmt->execute();
            $this->hasActivoColumn = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->hasActivoColumn = false;
        }

        return $this->hasActivoColumn;
    }

    private function getCustomerColumns() {
        if ($this->customerColumns !== null) {
            return $this->customerColumns;
        }

        $this->customerColumns = [];

        try {
            $stmt = $this->conn->query("SHOW COLUMNS FROM customers");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                if (!empty($row['Field'])) {
                    $this->customerColumns[$row['Field']] = true;
                }
            }
        } catch (PDOException $e) {
            $this->customerColumns = [];
        }

        return $this->customerColumns;
    }

    private function hasCustomerColumn($columnName) {
        $columns = $this->getCustomerColumns();
        return isset($columns[$columnName]);
    }

    private function getUpdatedAtColumnName() {
        if ($this->hasCustomerColumn('updated_at')) {
            return 'updated_at';
        }
        if ($this->hasCustomerColumn('update_at')) {
            return 'update_at';
        }
        return null;
    }

    private function activeCondition($alias = '') {
        if (!$this->hasActivoColumn()) {
            return '1=1';
        }

        $prefix = $alias !== '' ? $alias . '.' : '';
        return "COALESCE({$prefix}activo, 1) = 1";
    }

    private function getWorkOrdersColumns() {
        if ($this->workOrdersColumns !== null) {
            return $this->workOrdersColumns;
        }

        $this->workOrdersColumns = [];

        try {
            $stmt = $this->conn->query("SHOW COLUMNS FROM work_orders");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                if (!empty($row['Field'])) {
                    $this->workOrdersColumns[$row['Field']] = true;
                }
            }
        } catch (PDOException $e) {
            $this->workOrdersColumns = [];
        }

        return $this->workOrdersColumns;
    }

    private function hasWorkOrdersColumn($columnName) {
        $columns = $this->getWorkOrdersColumns();
        return isset($columns[$columnName]);
    }

    private function getContactColumnName() {
        if ($this->hasCustomerColumn('nombre_contacto')) {
            return 'nombre_contacto';
        }
        if ($this->hasCustomerColumn('contact_name')) {
            return 'contact_name';
        }
        if ($this->hasCustomerColumn('contacto')) {
            return 'contacto';
        }
        return null;
    }

    private function getContactColumnNames() {
        $columns = [];
        foreach (['nombre_contacto', 'contact_name', 'contacto'] as $columnName) {
            if ($this->hasCustomerColumn($columnName)) {
                $columns[] = $columnName;
            }
        }
        return $columns;
    }

    private function normalizeShippingAddresses($shippingAddresses) {
        if (is_string($shippingAddresses)) {
            $decoded = json_decode($shippingAddresses, true);
            $shippingAddresses = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($shippingAddresses)) {
            return [];
        }

        $normalized = [];
        foreach ($shippingAddresses as $address) {
            if (!is_array($address)) {
                continue;
            }

            $contacto = trim((string)($address['contacto'] ?? ''));
            $telefono = trim((string)($address['telefono'] ?? ''));
            $email = trim((string)($address['email'] ?? ''));
            $direccion = trim((string)($address['direccion'] ?? ''));

            if ($contacto === '' && $telefono === '' && $email === '' && $direccion === '') {
                continue;
            }

            $normalized[] = [
                'contacto' => $contacto,
                'telefono' => $telefono,
                'email' => $email,
                'direccion' => $direccion
            ];
        }

        return $normalized;
    }

    public function getAll() {
        $sql = "SELECT * FROM customers WHERE " . $this->activeCondition() . " ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($customer_id) {
        $sql = "SELECT * FROM customers WHERE customer_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function searchWithOrders($query) {
        $sql = "
            SELECT 
                c.customer_id,
                c.nombre,
                c.email,
                c.telefono,
                COUNT(wo.work_order_id) as total_ordenes,
                SUM(CASE WHEN wo.activo = 1 THEN 1 ELSE 0 END) as ordenes_activas,
                MAX(wo.created_at) as ultima_orden
            FROM customers c
            LEFT JOIN work_orders wo ON wo.customer_id = c.customer_id
            WHERE " . $this->activeCondition('c') . "
            AND (
                c.nombre LIKE :q OR
                c.email LIKE :q OR
                c.telefono LIKE :q
            )
            GROUP BY c.customer_id
            ORDER BY total_ordenes DESC, c.nombre ASC
            LIMIT 3
        ";
        $stmt = $this->conn->prepare($sql);
        $like = '%' . trim($query) . '%';
        $stmt->bindValue(':q', $like, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchByQuery($query, $limit = 10) {
        $contactColumn = $this->getContactColumnName();
        $contactSelect = $contactColumn ? ", {$contactColumn} AS nombre_contacto" : '';

        $sql = "
            SELECT 
                customer_id,
                nombre,
                email,
                telefono,
                direccion{$contactSelect}
            FROM customers
            WHERE " . $this->activeCondition() . "
            AND (
                nombre LIKE :q OR
                email LIKE :q OR
                telefono LIKE :q
            )
            ORDER BY nombre ASC
            LIMIT :lim
        ";
        $stmt = $this->conn->prepare($sql);
        $like = '%' . trim($query) . '%';
        $stmt->bindValue(':q', $like, PDO::PARAM_STR);
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Buscar cliente por email exacto
     */
    public function getByEmail($email) {
        $email = trim((string)$email);
        if ($email === '') {
            return null;
        }

        $sql = "SELECT * FROM customers WHERE email = :email AND " . $this->activeCondition();
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crear cliente solo si no existe por email
     */
    public function createIfNotExists($nombre, $email, $telefono, $direccion, $company = null, $contactName = null, $notes = null) {
        $nombre = trim((string)$nombre);
        $email = trim((string)$email);
        $telefono = trim((string)$telefono);
        $direccion = trim((string)$direccion);
        $company = $company !== null ? trim((string)$company) : null;
        $contactName = $contactName !== null ? trim((string)$contactName) : null;
        $notes = $notes !== null ? trim((string)$notes) : null;

        // Validar que al menos el nombre exista
        if ($nombre === '') {
            return null; // No crear con datos incompletos
        }

        // Buscar si el cliente ya existe por email (si se proporcionó)
        if ($email !== '') {
            $existingCustomer = $this->getByEmail($email);
            if ($existingCustomer) {
                return $existingCustomer['customer_id'];
            }
        }

        // Intentar inserción dinámica según columnas existentes
        try {
            $insertColumns = ['nombre', 'email', 'telefono'];
            $insertValues = ['?', '?', '?'];
            $params = [$nombre, $email, $telefono];

            if ($this->hasCustomerColumn('company')) {
                $insertColumns[] = 'company';
                $insertValues[] = '?';
                $params[] = $company !== '' ? $company : null;
            }

            $contactColumn = $this->getContactColumnName();
            if ($contactColumn !== null) {
                $insertColumns[] = $contactColumn;
                $insertValues[] = '?';
                $params[] = $contactName !== '' ? $contactName : null;
            }

            if ($this->hasCustomerColumn('direccion')) {
                $insertColumns[] = 'direccion';
                $insertValues[] = '?';
                $params[] = $direccion;
            }

            if ($this->hasCustomerColumn('notes')) {
                $insertColumns[] = 'notes';
                $insertValues[] = '?';
                $params[] = $notes !== '' ? $notes : null;
            }

            if ($this->hasCustomerColumn('activo')) {
                $insertColumns[] = 'activo';
                $insertValues[] = '1';
            }

            if ($this->hasCustomerColumn('created_at')) {
                $insertColumns[] = 'created_at';
                $insertValues[] = 'NOW()';
            }

            $updatedAtColumn = $this->getUpdatedAtColumnName();
            if ($updatedAtColumn !== null) {
                $insertColumns[] = $updatedAtColumn;
                $insertValues[] = 'NOW()';
            }

            $sql = "INSERT INTO customers(" . implode(', ', $insertColumns) . ") VALUES (" . implode(', ', $insertValues) . ")";
            $stmt = $this->conn->prepare($sql);
            if ($stmt->execute($params)) {
                return $this->conn->lastInsertId();
            }
        } catch (PDOException $e) {
            // fallback al esquema base de producción
            error_log("CustomerModel::createIfNotExists fallback insert: " . $e->getMessage());
        }

        // Fallback: inserción compatible con esquema antiguo
        try {
            if ($this->hasActivoColumn()) {
                $sql = "INSERT INTO customers(nombre, email, telefono, direccion, activo) VALUES (?, ?, ?, ?, 1)";
                $stmt = $this->conn->prepare($sql);
                $ok = $stmt->execute([$nombre, $email, $telefono, $direccion]);
            } else {
                $sql = "INSERT INTO customers(nombre, email, telefono, direccion) VALUES (?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $ok = $stmt->execute([$nombre, $email, $telefono, $direccion]);
            }

            if ($ok) {
                return $this->conn->lastInsertId();
            }
        } catch (PDOException $e) {
            error_log("CustomerModel::createIfNotExists legacy insert failed: " . $e->getMessage());
        }

        return null;
    }

    public function create($nombre, $email, $telefono, $direccion, $contacto = null, $notes = null, $shippingAddresses = []) {
        $nombre = trim((string)$nombre);
        $email = trim((string)$email);
        $telefono = trim((string)$telefono);
        $direccion = trim((string)$direccion);
        $contacto = $contacto !== null ? trim((string)$contacto) : null;
        $notes = $notes !== null ? trim((string)$notes) : null;
        $shippingAddresses = $this->normalizeShippingAddresses($shippingAddresses);

        $columns = ['nombre', 'email', 'telefono', 'direccion'];
        $values = ['?', '?', '?', '?'];
        $params = [$nombre, $email, $telefono, $direccion];

        $contactColumns = $this->getContactColumnNames();
        foreach ($contactColumns as $contactColumn) {
            $columns[] = $contactColumn;
            $values[] = '?';
            $params[] = $contacto !== '' ? $contacto : null;
        }

        if ($this->hasCustomerColumn('notes')) {
            $columns[] = 'notes';
            $values[] = '?';
            $params[] = $notes !== '' ? $notes : null;
        }

        if ($this->hasCustomerColumn('shipping_addresses_json')) {
            $columns[] = 'shipping_addresses_json';
            $values[] = '?';
            $params[] = !empty($shippingAddresses)
                ? json_encode($shippingAddresses, JSON_UNESCAPED_UNICODE)
                : null;
        }

        if ($this->hasCustomerColumn('activo')) {
            $columns[] = 'activo';
            $values[] = '1';
        }

        if ($this->hasCustomerColumn('created_at')) {
            $columns[] = 'created_at';
            $values[] = 'NOW()';
        }

        $updatedAtColumn = $this->getUpdatedAtColumnName();
        if ($updatedAtColumn !== null) {
            $columns[] = $updatedAtColumn;
            $values[] = 'NOW()';
        }

        $sql = "INSERT INTO customers(" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ")";
        $stmt = $this->conn->prepare($sql);
        if ($stmt->execute($params)) {
            return $this->conn->lastInsertId();
        }
        return null;
    }

    public function update($customer_id, $nombre, $email, $telefono, $direccion, $contacto = null, $notes = null, $shippingAddresses = []) {
        $nombre = trim((string)$nombre);
        $email = trim((string)$email);
        $telefono = trim((string)$telefono);
        $direccion = trim((string)$direccion);
        $contacto = $contacto !== null ? trim((string)$contacto) : null;
        $notes = $notes !== null ? trim((string)$notes) : null;
        $shippingAddresses = $this->normalizeShippingAddresses($shippingAddresses);

        $setParts = [
            'nombre=?',
            'email=?',
            'telefono=?',
            'direccion=?'
        ];
        $params = [$nombre, $email, $telefono, $direccion];

        $contactColumns = $this->getContactColumnNames();
        foreach ($contactColumns as $contactColumn) {
            $setParts[] = $contactColumn . '=?';
            $params[] = $contacto !== '' ? $contacto : null;
        }

        if ($this->hasCustomerColumn('notes')) {
            $setParts[] = 'notes=?';
            $params[] = $notes !== '' ? $notes : null;
        }

        if ($this->hasCustomerColumn('shipping_addresses_json')) {
            $setParts[] = 'shipping_addresses_json=?';
            $params[] = !empty($shippingAddresses)
                ? json_encode($shippingAddresses, JSON_UNESCAPED_UNICODE)
                : null;
        }

        if ($this->hasCustomerColumn('activo')) {
            $setParts[] = 'activo=1';
        }

        $updatedAtColumn = $this->getUpdatedAtColumnName();
        if ($updatedAtColumn !== null) {
            $setParts[] = $updatedAtColumn . '=NOW()';
        }

        $sql = "UPDATE customers SET " . implode(', ', $setParts) . " WHERE customer_id=?";
        $stmt = $this->conn->prepare($sql);
        $params[] = $customer_id;
        return $stmt->execute($params);
    }

    public function delete($customer_id) {
        $sql = "UPDATE customers SET activo = 0 WHERE customer_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$customer_id]);
    }

    public function getOrdersByCustomer($customer_id, $limit = 5) {
        $hasCreatedAt = $this->hasWorkOrdersColumn('created_at');
        $hasFechaProduccion = $this->hasWorkOrdersColumn('fecha_produccion');
        $hasFechaEntrega = $this->hasWorkOrdersColumn('fecha_entrega');
        $hasActivo = $this->hasWorkOrdersColumn('activo');

        $createdAtExpr = 'NULL';
        if ($hasCreatedAt) {
            $createdAtExpr = 'created_at';
        } elseif ($hasFechaProduccion) {
            $createdAtExpr = "CONCAT(fecha_produccion, ' 00:00:00')";
        } elseif ($hasFechaEntrega) {
            $createdAtExpr = "CONCAT(fecha_entrega, ' 00:00:00')";
        }

        $activoExpr = $hasActivo ? 'activo' : '1';

        $orderBy = 'work_order_id DESC';
        if ($hasCreatedAt) {
            $orderBy = 'created_at DESC, work_order_id DESC';
        } elseif ($hasFechaProduccion) {
            $orderBy = 'fecha_produccion DESC, work_order_id DESC';
        } elseif ($hasFechaEntrega) {
            $orderBy = 'fecha_entrega DESC, work_order_id DESC';
        }

        $sql = "
            SELECT 
                work_order_id,
                codigo,
                producto,
                medida,
                cantidad_planeada,
                $activoExpr AS activo,
                $createdAtExpr AS created_at
            FROM work_orders
            WHERE customer_id = :cid
            ORDER BY $orderBy
            LIMIT :lim
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':cid', $customer_id, PDO::PARAM_INT);
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
