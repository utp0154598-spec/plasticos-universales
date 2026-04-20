<?php
/**
 * Configuración de conexión a base de datos
 */

class Database {
    private $host;
    private $db;
    private $user;
    private $password;
    private $conn;

    public function __construct() {
        // Leer de variables de entorno si existen (útil en producción).
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->db = getenv('DB_NAME') ?: 'intranet';
        $this->user = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') ?: '';
    }

    /**
     * Devuelve una conexión PDO.
     * Lanza Exception en caso de error para que el controlador pueda decidir la respuesta.
     */
    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db . ';charset=utf8mb4',
                $this->user,
                $this->password,
                array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
            );
        } catch (PDOException $e) {
            error_log('PDO connection error: ' . $e->getMessage());
            throw new Exception('Error de conexión a la base de datos');
        }

        return $this->conn;
    }

    /**
     * Devuelve una conexión MySQLi usando la misma configuración.
     * Útil para modelos que esperan mysqli en lugar de PDO.
     * Lanza Exception en caso de error.
     */
    public function connectMysqli() {
        $mysqli = new mysqli($this->host, $this->user, $this->password, $this->db);
        if ($mysqli->connect_errno) {
            throw new Exception('MySQLi connection failed: ' . $mysqli->connect_error);
        }
        // Asegurar charset
        $mysqli->set_charset('utf8mb4');
        return $mysqli;
    }

    /**
     * Devuelve la configuración actual (útil para debug controlado).
     */
    public function getConfig() {
        return [
            'host' => $this->host,
            'db' => $this->db,
            'user' => $this->user,
        ];
    }
}
