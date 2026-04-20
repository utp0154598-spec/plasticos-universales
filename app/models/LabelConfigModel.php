<?php
require_once __DIR__ . '/../config/database.php';

class LabelConfigModel {
    private $filePath;
    private $conn;

    public function __construct() {
        $this->filePath = __DIR__ . '/../../storage/cache/label_print_config.json';
        try {
            $db = new Database();
            $this->conn = $db->connect();
        } catch (Throwable $e) {
            $this->conn = null;
        }
    }

    public function getCostalFieldDefinitions() {
        return $this->getFieldDefinitionsByType('costal');
    }

    public function getSelladoFieldDefinitions() {
        return $this->getFieldDefinitionsByType('sellado');
    }

    public function getBobinaFieldDefinitions() {
        return $this->getFieldDefinitionsByType('bobina');
    }

    public function getFieldDefinitionsByType($type) {
        $type = $this->normalizeType($type);

        if ($type === 'sellado') {
            return [
                'serial_code' => ['label' => 'Codigo serial'],
                'cliente' => ['label' => 'Cliente'],
                'orden' => ['label' => 'Orden'],
                'producto' => ['label' => 'Producto'],
                'medida' => ['label' => 'Medidas/Corte'],
                'fecha' => ['label' => 'Fecha'],
                'ancho' => ['label' => 'Ancho'],
                'calibre' => ['label' => 'Calibre'],
                'espesor' => ['label' => 'Espesor'],
                'piezas_paquete' => ['label' => 'Piezas por paquete'],
                'cantidad' => ['label' => 'Cantidad producida'],
                'aditivos' => ['label' => 'Aditivos'],
            ];
        }

        if ($type === 'bobina') {
            return [
                'serial_code' => ['label' => 'Codigo serial'],
                'material' => ['label' => 'Material'],
                'ancho' => ['label' => 'Ancho'],
                'peso' => ['label' => 'Peso'],
                'calibre' => ['label' => 'Calibre'],
                'fecha' => ['label' => 'Fecha salida'],
                'hora' => ['label' => 'Hora'],
                'origen' => ['label' => 'Serial/Costal origen'],
            ];
        }

        $definitions = [
            'material' => ['label' => 'Material', 'table' => 'raw_material_bags', 'column' => 'tipo_material'],
            'descripcion' => ['label' => 'Descripción', 'table' => 'raw_material_bags', 'column' => 'descripcion'],
            'proveedor' => ['label' => 'Proveedor', 'table' => 'suppliers', 'column' => 'nombre'],
            'lote_proveedor' => ['label' => 'Lote proveedor', 'table' => 'raw_material_bags', 'column' => 'lote_proveedor'],
            'peso_inicial' => ['label' => 'Peso inicial', 'table' => 'raw_material_bags', 'column' => 'peso_inicial'],
            'fecha_recepcion' => ['label' => 'Fecha recepción', 'table' => 'raw_material_bags', 'column' => 'fecha_recepcion'],
            'fecha_vencimiento' => ['label' => 'Fecha vencimiento', 'table' => 'raw_material_bags', 'column' => 'fecha_vencimiento'],
            'ubicacion' => ['label' => 'Ubicación', 'table' => 'raw_material_bags', 'column' => 'ubicacion'],
        ];

        if (!$this->conn) {
            return $definitions;
        }

        $valid = [];
        foreach ($definitions as $key => $def) {
            if ($this->columnExists($def['table'], $def['column'])) {
                $valid[$key] = $def;
            }
        }

        return !empty($valid) ? $valid : $definitions;
    }

    public function getCostalConfig() {
        return $this->getConfigByType('costal');
    }

    public function getSelladoConfig() {
        return $this->getConfigByType('sellado');
    }

    public function getBobinaConfig() {
        return $this->getConfigByType('bobina');
    }

    public function getConfigByType($type) {
        $type = $this->normalizeType($type);
        $defaults = $this->getDefaults($type);

        if (!file_exists($this->filePath)) {
            // Compatibilidad con archivo historico de costal.
            if ($type === 'costal') {
                $legacyPath = __DIR__ . '/../../storage/cache/label_costal_config.json';
                if (file_exists($legacyPath)) {
                    $legacyRaw = file_get_contents($legacyPath);
                    $legacyDecoded = json_decode((string)$legacyRaw, true);
                    if (is_array($legacyDecoded)) {
                        return $this->sanitizeConfig($legacyDecoded, $defaults, $type);
                    }
                }
            }
            return $defaults;
        }

        $raw = file_get_contents($this->filePath);
        if ($raw === false || trim($raw) === '') {
            return $defaults;
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $defaults;
        }

        if (isset($decoded[$type]) && is_array($decoded[$type])) {
            return $this->sanitizeConfig($decoded[$type], $defaults, $type);
        }

        // Compatibilidad con el formato anterior (costal en raiz).
        if ($type === 'costal') {
            return $this->sanitizeConfig($decoded, $defaults, $type);
        }

        return $defaults;
    }

    public function saveCostalConfig(array $data) {
        $this->saveConfigByType('costal', $data);
    }

    public function saveSelladoConfig(array $data) {
        $this->saveConfigByType('sellado', $data);
    }

    public function saveBobinaConfig(array $data) {
        $this->saveConfigByType('bobina', $data);
    }

    public function saveConfigByType($type, array $data) {
        $type = $this->normalizeType($type);
        $defaults = $this->getDefaults($type);
        $config = $this->sanitizeConfig($data, $defaults, $type);

        $payload = [];
        if (file_exists($this->filePath)) {
            $raw = file_get_contents($this->filePath);
            $decoded = json_decode((string)$raw, true);
            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }

        if (!is_array($payload)) {
            $payload = [];
        }

        $payload[$type] = $config;

        $dir = dirname($this->filePath);
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0775, true) && !is_dir($dir)) {
                throw new RuntimeException('No se pudo crear el directorio de configuración.');
            }
        }

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false) {
            throw new RuntimeException('No se pudo serializar la configuración.');
        }

        if (file_put_contents($this->filePath, $json, LOCK_EX) === false) {
            throw new RuntimeException('No se pudo guardar la configuración en disco.');
        }
    }

    private function getDefaults($type) {
        $type = $this->normalizeType($type);

        if ($type === 'sellado') {
            $fieldDefs = $this->getSelladoFieldDefinitions();
            return [
                'width_cm' => 10,
                'height_cm' => 16,
                'title' => 'ETIQUETA SELLADO',
                'subtitle' => 'PRODUCCION TERMINADA',
                'fields' => array_keys($fieldDefs),
            ];
        }

        if ($type === 'bobina') {
            $fieldDefs = $this->getBobinaFieldDefinitions();
            return [
                'width_cm' => 10,
                'height_cm' => 15,
                'title' => 'ETIQUETA BOBINA',
                'subtitle' => 'EXTRUSION',
                'fields' => array_keys($fieldDefs),
            ];
        }

        $fieldDefs = $this->getCostalFieldDefinitions();
        return [
            'width_cm' => 10,
            'height_cm' => 15,
            'title' => 'ETIQUETA MASTER',
            'subtitle' => 'MATERIA PRIMA - COSTAL',
            'fields' => array_keys($fieldDefs),
            'use_supplier_acronym' => false,
            'supplier_acronym' => '',
        ];
    }

    private function sanitizeConfig(array $input, array $defaults, $type) {
        $type = $this->normalizeType($type);
        $width = isset($input['width_cm']) ? (float)$input['width_cm'] : (float)$defaults['width_cm'];
        $height = isset($input['height_cm']) ? (float)$input['height_cm'] : (float)$defaults['height_cm'];

        $width = max(4.0, min(30.0, $width));
        $height = max(4.0, min(30.0, $height));

        $allowedFields = array_keys($this->getFieldDefinitionsByType($type));

        $fields = $input['fields'] ?? $defaults['fields'];
        if (!is_array($fields)) {
            $fields = $defaults['fields'];
        }

        $fields = array_values(array_unique(array_filter(array_map('strval', $fields), function ($f) use ($allowedFields) {
            return in_array($f, $allowedFields, true);
        })));

        if (count($fields) === 0) {
            $fields = $defaults['fields'];
        }

        $title = trim((string)($input['title'] ?? $defaults['title'] ?? ''));
        $subtitle = trim((string)($input['subtitle'] ?? $defaults['subtitle'] ?? ''));
        $title = substr($title, 0, 60);
        $subtitle = substr($subtitle, 0, 80);

        $out = [
            'width_cm' => $width,
            'height_cm' => $height,
            'title' => $title,
            'subtitle' => $subtitle,
            'fields' => $fields,
        ];

        if ($type === 'costal') {
            $useSupplierAcronym = false;
            if (array_key_exists('use_supplier_acronym', $input)) {
                $rawFlag = $input['use_supplier_acronym'];
                $useSupplierAcronym = $rawFlag === true
                    || $rawFlag === 1
                    || $rawFlag === '1'
                    || $rawFlag === 'on'
                    || $rawFlag === 'true';
            }

            $supplierAcronym = '';
            if (isset($input['supplier_acronym'])) {
                $supplierAcronym = strtoupper(trim((string)$input['supplier_acronym']));
                $supplierAcronym = preg_replace('/[^A-Z0-9\-\s]/', '', $supplierAcronym);
                $supplierAcronym = substr((string)$supplierAcronym, 0, 20);
            }

            $out['use_supplier_acronym'] = $useSupplierAcronym;
            $out['supplier_acronym'] = $supplierAcronym;
        }

        return $out;
    }

    private function normalizeType($type) {
        $type = strtolower(trim((string)$type));
        if (!in_array($type, ['costal', 'sellado', 'bobina'], true)) {
            return 'costal';
        }
        return $type;
    }

    private function columnExists($table, $column) {
        if (!$this->conn) {
            return false;
        }

        try {
            $stmt = $this->conn->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
            $stmt->execute([$column]);
            return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return false;
        }
    }
}
