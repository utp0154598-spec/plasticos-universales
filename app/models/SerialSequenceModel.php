<?php
require_once __DIR__ . '/../config/database.php';

class SerialSequenceModel {
    private $conn;
    private $filePath;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
        $this->filePath = __DIR__ . '/../../storage/cache/serial_sequence_state.json';
    }

    public function nextCode() {
        return $this->withStateLock(function (&$state) {
            $next = (int)($state['last_number'] ?? 0) + 1;
            $state['last_number'] = $next;
            return $this->formatCode($next);
        });
    }

    public function getOrCreateFor($scope, $entityId) {
        $scope = $this->normalizeScope($scope);
        $entityKey = (string)(int)$entityId;
        if ($entityKey === '0') {
            return $this->nextCode();
        }

        return $this->withStateLock(function (&$state) use ($scope, $entityKey) {
            if (!isset($state['assignments']) || !is_array($state['assignments'])) {
                $state['assignments'] = [];
            }
            if (!isset($state['assignments'][$scope]) || !is_array($state['assignments'][$scope])) {
                $state['assignments'][$scope] = [];
            }

            if (!empty($state['assignments'][$scope][$entityKey])) {
                return (string)$state['assignments'][$scope][$entityKey];
            }

            $next = (int)($state['last_number'] ?? 0) + 1;
            $state['last_number'] = $next;
            $code = $this->formatCode($next);
            $state['assignments'][$scope][$entityKey] = $code;
            return $code;
        });
    }

    public function getFor($scope, $entityId) {
        $scope = $this->normalizeScope($scope);
        $entityKey = (string)(int)$entityId;
        if ($entityKey === '0') {
            return null;
        }

        $state = $this->loadState();
        return $state['assignments'][$scope][$entityKey] ?? null;
    }

    private function normalizeScope($scope) {
        $scope = strtolower(trim((string)$scope));
        if (!in_array($scope, ['materiaprima', 'bobina', 'sellado'], true)) {
            return 'materiaprima';
        }
        return $scope;
    }

    private function withStateLock(callable $callback) {
        $dir = dirname($this->filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $fp = fopen($this->filePath, 'c+');
        if (!$fp) {
            throw new RuntimeException('No se pudo abrir el archivo de secuencia de seriales.');
        }

        try {
            if (!flock($fp, LOCK_EX)) {
                throw new RuntimeException('No se pudo bloquear la secuencia de seriales.');
            }

            $raw = stream_get_contents($fp);
            $state = [];
            if ($raw !== false && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $state = $decoded;
                }
            }

            $state = $this->ensureInitializedState($state);
            $result = $callback($state);

            $json = json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            if ($json === false) {
                throw new RuntimeException('No se pudo serializar la secuencia de seriales.');
            }

            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, $json);
            fflush($fp);

            flock($fp, LOCK_UN);
            fclose($fp);

            return $result;
        } catch (Throwable $e) {
            flock($fp, LOCK_UN);
            fclose($fp);
            throw $e;
        }
    }

    private function loadState() {
        if (!file_exists($this->filePath)) {
            return $this->ensureInitializedState([]);
        }

        $raw = file_get_contents($this->filePath);
        $decoded = json_decode((string)$raw, true);
        if (!is_array($decoded)) {
            $decoded = [];
        }
        return $this->ensureInitializedState($decoded);
    }

    private function ensureInitializedState(array $state) {
        if (!isset($state['assignments']) || !is_array($state['assignments'])) {
            $state['assignments'] = [];
        }
        foreach (['materiaprima', 'bobina', 'sellado'] as $scope) {
            if (!isset($state['assignments'][$scope]) || !is_array($state['assignments'][$scope])) {
                $state['assignments'][$scope] = [];
            }
        }

        if (!isset($state['last_number']) || (int)$state['last_number'] <= 0) {
            $state['last_number'] = $this->computeBootstrapMax($state);
        } else {
            $state['last_number'] = max((int)$state['last_number'], $this->computeBootstrapMax($state));
        }

        return $state;
    }

    private function computeBootstrapMax(array $state) {
        $max = 0;

        try {
            $stmt = $this->conn->prepare("SELECT MAX(CAST(SUBSTRING(serial, 8) AS UNSIGNED)) AS max_serial FROM raw_material_bags WHERE serial LIKE 'SERIAL-%'");
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $max = max($max, (int)($row['max_serial'] ?? 0));
        } catch (Throwable $e) {
            // Ignorar para mantener compatibilidad en entornos sin tabla.
        }

        try {
            $stmt = $this->conn->prepare("SELECT MAX(CAST(SUBSTRING(codigo_bobina, 8) AS UNSIGNED)) AS max_serial FROM bobinas WHERE codigo_bobina LIKE 'SERIAL-%'");
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $max = max($max, (int)($row['max_serial'] ?? 0));
        } catch (Throwable $e) {
            // Ignorar para mantener compatibilidad en entornos sin tabla.
        }

        if (!empty($state['assignments']) && is_array($state['assignments'])) {
            foreach ($state['assignments'] as $group) {
                if (!is_array($group)) {
                    continue;
                }
                foreach ($group as $code) {
                    if (preg_match('/^SERIAL-(\d+)$/', (string)$code, $m)) {
                        $max = max($max, (int)$m[1]);
                    }
                }
            }
        }

        return $max;
    }

    private function formatCode($n) {
        return 'SERIAL-' . str_pad((string)(int)$n, 4, '0', STR_PAD_LEFT);
    }
}
