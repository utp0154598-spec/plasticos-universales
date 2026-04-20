<?php
// app/models/User.php - VERSIÓN COMPLETA

require_once __DIR__ . '/../config/database.php';

class User {
    /** @var PDO */
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    // ====== MÉTODOS NUEVOS AGREGADOS ======

    /**
     * Buscar usuario por email - MÉTODO QUE FALTABA
     */
    public function findByEmail($email) {
        try {
            $query = "SELECT * FROM user WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':email' => $email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en findByEmail: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear nuevo usuario con datos en array
     */
    public function createFromArray($data) {
        try {
            // Verificar si el email ya existe
            $existing = $this->findByEmail($data['email']);
            if ($existing) {
                return false;
            }
            
            $columns = implode(', ', array_keys($data));
            $placeholders = ':' . implode(', :', array_keys($data));
            
            $query = "INSERT INTO user ({$columns}) VALUES ({$placeholders})";
            $stmt = $this->db->prepare($query);
            
            return $stmt->execute($data);
        } catch (Exception $e) {
            error_log("Error en createFromArray: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener todos los roles desde la base de datos
     */
  public function getAllRoles() {
        try {
            $roles = [];
            $tables = ['roles', 'role'];
            foreach ($tables as $tbl) {
                $tableCheck = $this->db->query("SHOW TABLES LIKE '{$tbl}'")->fetch();
                if ($tableCheck) {
                    $query = "SELECT role_id, nombre FROM {$tbl} ORDER BY nombre ASC";
                    $stmt = $this->db->query($query);
                    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    break;
                }
            }
            return $roles;
        } catch (Exception $e) {
            error_log("Error en getAllRoles: " . $e->getMessage());
            return [];
        }
    }



    /**
     * Obtener rol por ID
     */
    public function getRoleById($role_id) {
    try {
        $tableCheck = $this->db->query("SHOW TABLES LIKE 'role'")->fetch();
        
        if (!$tableCheck) {
            return null;
        }
        
        $query = "SELECT role_id, nombre FROM role WHERE role_id = :role_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':role_id' => $role_id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error en getRoleById: " . $e->getMessage());
        return null;
    }
}

   


    /**
     * Actualizar foto de perfil
     */
    public function updatePhoto($userId, $foto) {
        try {
            $query = "UPDATE user SET foto = :foto WHERE user_id = :id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([':foto' => $foto, ':id' => $userId]);
        } catch (Exception $e) {
            error_log("Error en updatePhoto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Método para obtener la conexión (necesario para algunas operaciones)
     */
    /**
     * @return PDO
     */
    public function getConnection() {
        return $this->db;
    }

    // ====== MÉTODOS EXISTENTES (LOS QUE YA TENÍAS) ======

    /**
     * Autenticar usuario - CON VALIDACIÓN DE ESTADO
     */
    /**
     * Autenticar usuario con validación de estado y obtención de ROL en una sola consulta
     */
    public function authenticate($email, $password) {
        try {
            // Unificamos la consulta con un LEFT JOIN para obtener el rol de inmediato
            $query = "SELECT u.*, r.nombre as rol_nombre 
                      FROM user u 
                      LEFT JOIN role r ON u.role_id = r.role_id 
                      WHERE u.email = :email AND u.estado = 'activo' LIMIT 1";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                // Limpieza de datos sensibles
                unset($user['password']);
                
                // Actualizar fecha de acceso
                $this->updateLastLogin($user['user_id']);
                
                return $user;
            }
            
            error_log("Fallo de autenticación para: $email");
            return false;
            
        } catch (Exception $e) {
            error_log("Error en authenticate: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener todos los usuarios con sus roles (Unificado a tabla 'role')
     */
   

    /**
     * Método auxiliar para verificar si usuario está activo
     */
    public function isUserActive($email) {
        try {
            $query = "SELECT estado FROM user WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':email' => $email]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return ($result && $result['estado'] === 'activo');
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Obtener usuario por email - CON ESTADO
     */
    public function getByEmail($email) {
        try {
            $query = "SELECT * FROM user WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':email' => $email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en getByEmail: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener usuario activo por email (para uso específico)
     */
    public function getActiveByEmail($email) {
        try {
            // Solo devolver si está activo
            $query = "SELECT * FROM user WHERE email = :email AND estado = 'activo' LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':email' => $email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Verificar si un usuario puede iniciar sesión
     */
    public function canLogin($email, $password) {
        $user = $this->getActiveByEmail($email);
        
        if (!$user) {
            return false; // No existe o no está activo
        }
        
        return password_verify($password, $user['password']);
    }

    /**
     * Listar solo usuarios activos
     */
    public function getActiveUsers() {
        try {
            $query = "SELECT user_id, nombre, apellido, email, role_id, foto
                      FROM user WHERE estado = 'activo' 
                      ORDER BY nombre ASC";
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Listar todos los usuarios (activos e inactivos)
     */
    public function getAll() {
        try {
            $query = "SELECT user_id, nombre, apellido, email, role_id, estado, foto
                      FROM user ORDER BY nombre ASC";
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Actualizar último login
     */
    private function updateLastLogin($userId) {
        try {
            $query = "UPDATE user SET ultimo_login = NOW() WHERE user_id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':id' => $userId]);
        } catch (Exception $e) {
            // Silenciar error
        }
    }

    /**
     * Crear nuevo usuario (método original)
     */
    public function create($nombre, $apellido, $email, $password, $role_id = 2) {
        try {
            // Verificar si el email ya existe
            $existing = $this->findByEmail($email);
            if ($existing) {
                return false;
            }
            
            $query = "INSERT INTO user (nombre, apellido, email, password, role_id, estado) 
                      VALUES (:nombre, :apellido, :email, :password, :role_id, 'activo')";
            $stmt = $this->db->prepare($query);
            
            return $stmt->execute([
                ':nombre' => $nombre,
                ':apellido' => $apellido,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':role_id' => $role_id
            ]);
        } catch (Exception $e) {
            error_log("Error en create: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Activar / Desactivar usuario
     */
    public function toggleStatus($userId, $estado) {
        try {
            $query = "UPDATE user SET estado = :estado WHERE user_id = :id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([':estado' => $estado, ':id' => $userId]);
        } catch (Exception $e) {
            error_log("Error en toggleStatus: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener usuario por ID
     */
    /**
     * @param int $userId
     * @return array<string, mixed>|false
     */
    public function getById($userId) {
        try {
            $whatsExpr = $this->columnExists('user', 'whatsapp_stock_alerts')
                ? "COALESCE(whatsapp_stock_alerts, 0) AS whatsapp_stock_alerts"
                : "0 AS whatsapp_stock_alerts";
            $query = "SELECT user_id, nombre, apellido, email, foto, role_id, estado, direccion, telefono, {$whatsExpr}
                      FROM user WHERE user_id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':id' => $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Editar datos de usuario
     */
    public function update($userId, $nombre, $apellido, $email, $role_id, $estado, $direccion = null, $telefono = null, $foto = null, $password = null) {
        try {
            // Construir dinámicamente el SET según los valores no nulos
            $fields = [
                'nombre' => $nombre,
                'apellido' => $apellido,
                'email' => $email,
                'role_id' => $role_id,
                'estado' => $estado,
                'direccion' => $direccion,
                'telefono' => $telefono
            ];

            if (!empty($foto)) {
                $fields['foto'] = $foto;
            }

            if (!empty($password)) {
                $fields['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $setParts = [];
            $params = [];
            foreach ($fields as $col => $val) {
                if ($val === null) continue; // omitir nulos para no borrar datos existentes
                $setParts[] = "{$col} = :{$col}";
                $params[":" . $col] = $val;
            }

            if (empty($setParts)) {
                return true; // nada que actualizar
            }

            $params[':id'] = $userId;
            $query = "UPDATE user SET " . implode(', ', $setParts) . " WHERE user_id = :id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute($params);
        } catch (Exception $e) {
            error_log("Error en update: " . $e->getMessage());
            return false;
        }
    }


    public function delete($userId) {
    try {
        $query = "DELETE FROM user WHERE user_id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $userId]);
    } catch (Exception $e) {
        error_log("Error en delete: " . $e->getMessage());
        return false;
    }
}


    public function getAllWithRoles() {
        try {
            $query = "SELECT u.*, r.nombre as rol_nombre, r.descripcion as rol_descripcion
                      FROM user u 
                      LEFT JOIN roles r ON u.role_id = r.role_id 
                      ORDER BY u.nombre ASC";
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en getAllWithRoles: " . $e->getMessage());
            return $this->getAll(); // Fallback al método antiguo
        }
    }

    /**
     * Obtener usuario por ID con información del rol
     */
    public function getByIdWithRole($userId) {
        try {
            $query = "SELECT u.*, r.nombre as rol_nombre, r.descripcion as rol_descripcion, r.nivel as rol_nivel
                      FROM user u 
                      LEFT JOIN roles r ON u.role_id = r.role_id 
                      WHERE u.user_id = :id 
                      LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':id' => $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en getByIdWithRole: " . $e->getMessage());
            return $this->getById($userId); // Fallback
        }
    }

    /**
     * Obtener usuarios activos con roles
     */
    public function getActiveUsersWithRoles() {
        try {
            $query = "SELECT u.*, r.nombre as rol_nombre
                      FROM user u 
                      LEFT JOIN roles r ON u.role_id = r.role_id 
                      WHERE u.estado = 'activo' 
                      ORDER BY u.nombre ASC";
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en getActiveUsersWithRoles: " . $e->getMessage());
            return $this->getActiveUsers();
        }
    }

    // ====== MÉTODOS PARA DOCUMENTOS DE USUARIO ======

    /**
     * Guardar documento de usuario
     */
    public function guardarDocumento($userId, $tipoDocumento, $nombreArchivo, $rutaArchivo, $observaciones = null) {
        try {
            // Verificar si ya existe un documento de este tipo para este usuario
            $queryCheck = "SELECT documento_id FROM documentos_usuario 
                          WHERE user_id = :user_id AND tipo_documento = :tipo_documento";
            $stmtCheck = $this->db->prepare($queryCheck);
            $stmtCheck->execute([
                ':user_id' => $userId,
                ':tipo_documento' => $tipoDocumento
            ]);
            $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // Actualizar documento existente
                $query = "UPDATE documentos_usuario 
                         SET nombre_archivo = :nombre_archivo, 
                             ruta_archivo = :ruta_archivo, 
                             observaciones = :observaciones,
                             fecha_subida = NOW()
                         WHERE documento_id = :documento_id";
                $stmt = $this->db->prepare($query);
                return $stmt->execute([
                    ':nombre_archivo' => $nombreArchivo,
                    ':ruta_archivo' => $rutaArchivo,
                    ':observaciones' => $observaciones,
                    ':documento_id' => $existing['documento_id']
                ]);
            } else {
                // Insertar nuevo documento
                $query = "INSERT INTO documentos_usuario (user_id, tipo_documento, nombre_archivo, ruta_archivo, observaciones) 
                         VALUES (:user_id, :tipo_documento, :nombre_archivo, :ruta_archivo, :observaciones)";
                $stmt = $this->db->prepare($query);
                return $stmt->execute([
                    ':user_id' => $userId,
                    ':tipo_documento' => $tipoDocumento,
                    ':nombre_archivo' => $nombreArchivo,
                    ':ruta_archivo' => $rutaArchivo,
                    ':observaciones' => $observaciones
                ]);
            }
        } catch (Exception $e) {
            error_log("Error en guardarDocumento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener documentos de un usuario
     */
    public function obtenerDocumentos($userId) {
        try {
            $query = "SELECT * FROM documentos_usuario 
                     WHERE user_id = :user_id 
                     ORDER BY fecha_subida DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':user_id' => $userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en obtenerDocumentos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener un documento específico
     */
    public function obtenerDocumentoPorTipo($userId, $tipoDocumento) {
        try {
            $query = "SELECT * FROM documentos_usuario 
                     WHERE user_id = :user_id AND tipo_documento = :tipo_documento 
                     LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':user_id' => $userId,
                ':tipo_documento' => $tipoDocumento
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en obtenerDocumentoPorTipo: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Eliminar documento de usuario
     */
    public function eliminarDocumento($documentoId) {
        try {
            $query = "DELETE FROM documentos_usuario WHERE documento_id = :documento_id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([':documento_id' => $documentoId]);
        } catch (Exception $e) {
            error_log("Error en eliminarDocumento: " . $e->getMessage());
            return false;
        }
    }

    // ====== MÉTODOS PARA CONTACTOS DE EMERGENCIA ======

    /**
     * Guardar contacto de emergencia
     */
    public function guardarContactoEmergencia($userId, $nombreContacto, $telefono, $relacion, $telefonoAlternativo = null, $direccion = null, $esPrincipal = 0) {
        try {
            $query = "INSERT INTO contactos_emergencia 
                     (user_id, nombre_contacto, telefono, relacion, telefono_alternativo, direccion, es_principal) 
                     VALUES (:user_id, :nombre_contacto, :telefono, :relacion, :telefono_alternativo, :direccion, :es_principal)";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([
                ':user_id' => $userId,
                ':nombre_contacto' => $nombreContacto,
                ':telefono' => $telefono,
                ':relacion' => $relacion,
                ':telefono_alternativo' => $telefonoAlternativo,
                ':direccion' => $direccion,
                ':es_principal' => $esPrincipal
            ]);
        } catch (Exception $e) {
            error_log("Error en guardarContactoEmergencia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar contacto de emergencia
     */
    public function actualizarContactoEmergencia($contactoId, $nombreContacto, $telefono, $relacion, $telefonoAlternativo = null, $direccion = null, $esPrincipal = 0) {
        try {
            $query = "UPDATE contactos_emergencia 
                     SET nombre_contacto = :nombre_contacto, 
                         telefono = :telefono, 
                         relacion = :relacion, 
                         telefono_alternativo = :telefono_alternativo,
                         direccion = :direccion,
                         es_principal = :es_principal
                     WHERE contacto_id = :contacto_id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([
                ':nombre_contacto' => $nombreContacto,
                ':telefono' => $telefono,
                ':relacion' => $relacion,
                ':telefono_alternativo' => $telefonoAlternativo,
                ':direccion' => $direccion,
                ':es_principal' => $esPrincipal,
                ':contacto_id' => $contactoId
            ]);
        } catch (Exception $e) {
            error_log("Error en actualizarContactoEmergencia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener contactos de emergencia de un usuario
     */
    public function obtenerContactosEmergencia($userId) {
        try {
            $query = "SELECT * FROM contactos_emergencia 
                     WHERE user_id = :user_id 
                     ORDER BY es_principal DESC, fecha_registro ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':user_id' => $userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error en obtenerContactosEmergencia: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Eliminar contacto de emergencia
     */
    public function eliminarContactoEmergencia($contactoId) {
        try {
            $query = "DELETE FROM contactos_emergencia WHERE contacto_id = :contacto_id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([':contacto_id' => $contactoId]);
        } catch (Exception $e) {
            error_log("Error en eliminarContactoEmergencia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar todos los contactos de emergencia de un usuario
     */
    public function eliminarContactosEmergenciaUsuario($userId) {
        try {
            $query = "DELETE FROM contactos_emergencia WHERE user_id = :user_id";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([':user_id' => $userId]);
        } catch (Exception $e) {
            error_log("Error en eliminarContactosEmergenciaUsuario: " . $e->getMessage());
            return false;
        }
    }

    public function ensureWhatsAppPreferenceColumn() {
        try {
            if (!$this->columnExists('user', 'whatsapp_stock_alerts')) {
                $this->db->exec("ALTER TABLE user ADD COLUMN whatsapp_stock_alerts TINYINT(1) NOT NULL DEFAULT 0");
            }
            return true;
        } catch (Exception $e) {
            error_log("Error en ensureWhatsAppPreferenceColumn: " . $e->getMessage());
            return false;
        }
    }

    public function setWhatsAppStockAlerts($userId, $enabled) {
        try {
            if (!$this->columnExists('user', 'whatsapp_stock_alerts')) {
                return false;
            }
            $stmt = $this->db->prepare("UPDATE user SET whatsapp_stock_alerts = :enabled WHERE user_id = :id");
            return $stmt->execute([
                ':enabled' => (int)$enabled,
                ':id' => (int)$userId,
            ]);
        } catch (Exception $e) {
            error_log("Error en setWhatsAppStockAlerts: " . $e->getMessage());
            return false;
        }
    }

    private function columnExists($table, $column) {
        try {
            $stmt = $this->db->prepare("SHOW COLUMNS FROM `{$table}` LIKE :column");
            $stmt->execute([':column' => $column]);
            return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return false;
        }
    }
}
?>