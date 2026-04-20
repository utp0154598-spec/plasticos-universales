<?php
// app/controllers/UserController.php - VERSIÓN ACTUALIZADA CON ROLES DE BD

// Verificar si BASE_PATH está definida
if (!defined('BASE_PATH')) {
    // Intentar determinar BASE_PATH automáticamente
    $base = dirname(dirname(dirname(__DIR__)));
    define('BASE_PATH', $base);
}

// Cargar el modelo
require_once __DIR__ . '/../models/User.php';
// Cargar helpers (user_token, etc.)
require_once __DIR__ . '/../helpers/helpers.php';

class UserController {
    /** @var User */
    private $userModel;

    private static function getBasePath() {
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $basePath = str_replace('\\', '/', $scriptDir);
        $basePath = rtrim($basePath, '/');

        if ($basePath === '/' || $basePath === '.') {
            return '';
        }

        return $basePath;
    }

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        $this->userModel = new User();
    }

    public function index() {
        // Obtener usuarios con información de roles
        $usuarios = $this->userModel->getAllWithRoles();
        
        // Obtener roles de la base de datos
        $rolesDb = $this->obtenerRoles();
        
        // **RUTA CORRECTA de la vista**
        $viewPath = BASE_PATH . '/views/usuarios/index.php';
        
        if (file_exists($viewPath)) {
            // Pasar usuarios y roles a la vista
            extract(['usuarios' => $usuarios, 'rolesDb' => $rolesDb]);
            require $viewPath;
        } else {
            $this->mostrarVistaBasica($usuarios);
        }
    }

    // Método para obtener detalles de usuario (JSON)
    public function view($id) {
        // Obtener usuario con información completa del rol
        $usuario = $this->userModel->getByIdWithRole($id);
        
        if ($usuario) {
            header('Content-Type: application/json');
            
            // Obtener documentos del usuario
            $documentos = $this->userModel->obtenerDocumentos($id);
            
            // Obtener contactos de emergencia
            $contactos = $this->userModel->obtenerContactosEmergencia($id);
            
            // Agregar documentos y contactos al array de usuario
            $usuario['documentos'] = $documentos;
            $usuario['contactos_emergencia'] = $contactos;
            
            // Los datos ya vienen con información del rol desde la BD
            echo json_encode($usuario);
        } else {
            header('HTTP/1.1 404 Not Found');
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Usuario no encontrado']);
        }
        exit();
    }

    // En AuthController.php, agrega este método adicional:
    public static function processLoginStatic($email, $password) {
        if (empty($email) || empty($password)) {
            return 'Email y contraseña son requeridos';
        }
        
        $userModel = new User();
        $user = $userModel->authenticate($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['nombre'] . ' ' . $user['apellido'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role_id'];
            $_SESSION['user_role_name'] = $user['rol_nombre'] ?? 'Usuario';
			$_SESSION['user_foto'] = $user['foto'];
            
            header('Location: ' . self::getBasePath() . '/dashboard');
            exit;
        } else {
            return 'Credenciales incorrectas o usuario inactivo';
        }
    }

    public function store() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $currentRole = intval($_SESSION['user_role'] ?? 0);
        if ($currentRole !== 1) {
            header('Location: /usuarios?error=no_permission');
            exit;
        }
        try {
            // Validar datos básicos
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role_id = intval($_POST['role_id'] ?? 2);
            
            // Validar que el rol existe
            $role = $this->userModel->getRoleById($role_id);
            if (!$role) {
                header("Location: /usuarios/create?error=rol_invalido");
                exit;
            }
            
            // Validaciones básicas
            if (empty($nombre) || empty($email) || empty($password)) {
                header("Location: /usuarios/create?error=campos_requeridos");
                exit;
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                header("Location: /usuarios/create?error=email_invalido");
                exit;
            }
            
            if (strlen($password) < 6) {
                header("Location: /usuarios/create?error=contrasena_corta");
                exit;
            }
            
            // Verificar si el email ya existe
            if ($this->userModel->findByEmail($email)) {
                header("Location: /usuarios/create?error=email_existe");
                exit;
            }
            
            // Procesar foto de perfil si se subió
            $foto = null;
            if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['foto_perfil'];
                
                // Validar tipo y tamaño
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($file['type'], $allowedTypes)) {
                    header("Location: /usuarios/create?error=tipo_imagen_invalido");
                    exit;
                }
                
                if ($file['size'] > 5 * 1024 * 1024) {
                    header("Location: /usuarios/create?error=imagen_demasiado_grande");
                    exit;
                }
                
                // Crear directorio si no existe
                $uploadDir = dirname(dirname(__DIR__)) . '/assets/uploads/usuarios/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                // Generar nombre único
                $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = uniqid('user_', true) . '.' . $fileExt;
                $uploadPath = $uploadDir . $newFileName;
                
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $foto = 'assets/uploads/usuarios/' . $newFileName;
                }
            }
            
            // Campos adicionales
            $direccion = trim($_POST['direccion'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');

            // Crear usuario primero (sin foto)
            $result = $this->userModel->create($nombre, $apellido, $email, $password, $role_id);

            if ($result) {
                // Obtener el ID del usuario recién creado
                $user = $this->userModel->findByEmail($email);
                if ($user) {
                    $userId = $user['user_id'];
                    
                    // Actualizar dirección/telefono/foto usando update() (password null para no tocar)
                    $this->userModel->update(
                        $userId,
                        $nombre,
                        $apellido,
                        $email,
                        $role_id,
                        'activo',
                        $direccion,
                        $telefono,
                        $foto,
                        null
                    );
                    
                    // ====== PROCESAR DOCUMENTOS ======
                    $this->procesarDocumentos($userId);
                    
                    // ====== PROCESAR CONTACTOS DE EMERGENCIA ======
                    $this->procesarContactosEmergencia($userId);
                }

                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['success'] = 'Usuario creado correctamente.';
                header("Location: /usuarios");
            } else {
                header("Location: /usuarios/create?error=error_servidor");
            }
            
        } catch (Exception $e) {
            error_log("Error en store: " . $e->getMessage());
            header("Location: /usuarios/create?error=error_servidor");
        }
        exit;
    } else {
        header("Location: /usuarios");
        exit;
    }
}

    public function toggle() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $currentRole = intval($_SESSION['user_role'] ?? 0);
        if ($currentRole !== 1) {
            header('Location: /usuarios?error=no_permission');
            exit;
        }
        if (isset($_GET['id']) && isset($_GET['accion'])) {
            $id = intval($_GET['id']);
            $accion = $_GET['accion'];
            $estado = $accion === 'activar' ? 'activo' : 'inactivo';
            
            $this->userModel->toggleStatus($id, $estado);
        }
        
        header("Location: /usuarios");
        exit;
    }

    public function delete() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $currentRole = intval($_SESSION['user_role'] ?? 0);
        if ($currentRole !== 1) {
            header('Location: /usuarios?error=no_permission');
            exit;
        }
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $this->userModel->delete($id);
        }
        $_SESSION['success'] = 'Usuario eliminado correctamente.';
        header("Location: /usuarios");
        exit;
    }

    public function create() {
        // **RUTA CORRECTA del formulario**
        $viewPath = BASE_PATH . '/views/usuarios/create.php';
        
        if (file_exists($viewPath)) {
            // Obtener roles desde la BD para pasarlos a la vista
            $roles = $this->userModel->getAllRoles();
            extract(['roles' => $roles]);
            
            require $viewPath;
        } else {
            $this->mostrarFormularioBasico();
        }
    }
    
    
    
   
    
    private function mostrarVistaBasica($usuarios) {
        echo '<!DOCTYPE html>
        <html>
        <head><title>Usuarios</title></head>
        <body>
            <h1>Usuarios (' . count($usuarios) . ')</h1>
            <a href="/usuarios/create">➕ Nuevo Usuario</a>';
        
        if (!empty($usuarios)) {
            echo '<table border="1">
                <tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr>';
            
            foreach ($usuarios as $u) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($u['nombre'] . ' ' . $u['apellido']) . '</td>';
                echo '<td>' . htmlspecialchars($u['email']) . '</td>';
                echo '<td>' . htmlspecialchars($u['rol_nombre'] ?? 'Usuario') . '</td>';
                echo '<td>' . htmlspecialchars($u['estado']) . '</td>';
                echo '<td>';
                
                if ($u['estado'] === 'activo') {
                    echo '<a href="/usuarios/toggle?id=' . $u['user_id'] . '&accion=desactivar">Desactivar</a>';
                } else {
                    echo '<a href="/usuarios/toggle?id=' . $u['user_id'] . '&accion=activar">Activar</a>';
                }
                
                echo ' | <a href="/usuarios/edit?id=' . $u['user_id'] . '">Editar</a>';
                echo ' | <a href="/usuarios/delete?id=' . $u['user_id'] . '" onclick="return confirm(\'¿Eliminar?\')">Eliminar</a>';
                echo '</td></tr>';
            }
            
            echo '</table>';
        } else {
            echo '<p>No hay usuarios registrados.</p>';
        }
        
        echo '</body></html>';
    }
    
    private function mostrarFormularioBasico() {
        echo '<!DOCTYPE html>
        <html>
        <head><title>Crear Usuario</title></head>
        <body>
            <h1>Crear Usuario</h1>
            <form action="/usuarios/store" method="POST">
                <input type="text" name="nombre" placeholder="Nombre" required><br>
                <input type="text" name="apellido" placeholder="Apellido"><br>
                <input type="email" name="email" placeholder="Email" required><br>
                <input type="password" name="password" placeholder="Contraseña" required><br>
                <select name="role_id" required>
                    <option value="">Seleccionar Rol</option>';
        
        // Obtener roles desde BD
        $roles = $this->userModel->getAllRoles();
        foreach ($roles as $role) {
            echo '<option value="' . $role['role_id'] . '">' . htmlspecialchars($role['nombre']) . '</option>';
        }
        
        echo '</select><br>
                <button type="submit">Crear</button>
            </form>
            <br>
            <a href="/usuarios">← Volver</a>
        </body></html>';
    }



    public function edit($id) {
        $viewPath = BASE_PATH . '/views/usuarios/edit.php';

        if (!file_exists($viewPath)) {
            header("Location: /usuarios");
            exit;
        }

        // Session + permission checks: sólo admin (role_id == 1) o el propio usuario pueden editar
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (empty($_SESSION['user_id'])) {
            // No autenticado
            header('Location: /auth/login');
            exit;
        }

        /** @var array<string, mixed>|false $usuario */
        $usuario = $this->userModel->getById((int) $id);
        if (!$usuario) {
            header("Location: /usuarios?error=usuario_no_encontrado");
            exit;
        }

        $currentUserId = intval($_SESSION['user_id']);
        $currentRole = intval($_SESSION['user_role'] ?? 0);

        if ($currentRole !== 1 && $currentUserId !== intval($usuario['user_id'])) {
            // No tiene permiso
            $_SESSION['error'] = 'No tienes permiso para editar este usuario.';
            header('Location: /usuarios');
            exit;
        }

        // Generar token CSRF por formulario y almacenar en sesión
        try {
            $csrf_token = bin2hex(random_bytes(16));
        } catch (Exception $e) {
            $csrf_token = md5(uniqid('', true));
        }
        $_SESSION['csrf_users_' . $usuario['user_id']] = $csrf_token;

        // Generar token público para el usuario (no reversible sin secret)
        $user_token = user_token($usuario['user_id']);

        // Obtener documentos y contactos de emergencia
        $documentos = $this->userModel->obtenerDocumentos($id);
        $contactos = $this->userModel->obtenerContactosEmergencia($id);

        $roles = $this->userModel->getAllRoles();
        extract([
            'usuario' => $usuario, 
            'roles' => $roles, 
            'csrf_token' => $csrf_token, 
            'user_token' => $user_token,
            'documentos' => $documentos,
            'contactos_emergencia' => $contactos
        ]);
        require $viewPath;
    }

    public function update($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /usuarios");
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) session_start();

        // Soportar envío por 'user_token' en lugar de exponer el ID directo
        $idFromPost = intval($_POST['user_id'] ?? 0);
        $tokenFromPost = $_POST['user_token'] ?? null;
        if ($tokenFromPost && !$idFromPost) {
            $decoded = user_id_from_token($tokenFromPost);
            if ($decoded === false) {
                $_SESSION['error'] = 'Token de usuario inválido.';
                header("Location: /usuarios");
                exit;
            }
            $idFromPost = $decoded;
        }
        $id = $id ?: $idFromPost;

        if (!$id) {
            $_SESSION['error'] = 'Usuario no especificado.';
            header("Location: /usuarios");
            exit;
        }

        // Permisos: sólo admin o el propio usuario
        if (empty($_SESSION['user_id'])) {
            header('Location: /auth/login');
            exit;
        }

        $currentUserId = intval($_SESSION['user_id']);
        $currentRole = intval($_SESSION['user_role'] ?? 0);
        if ($currentRole !== 1 && $currentUserId !== intval($id)) {
            $_SESSION['error'] = 'No tienes permiso para actualizar este usuario.';
            header('Location: /usuarios');
            exit;
        }

        // Validar CSRF token
        $expected = $_SESSION['csrf_users_' . $id] ?? null;
        $provided = $_POST['csrf_token'] ?? null;
        if (!$expected || !$provided || !hash_equals($expected, $provided)) {
            $_SESSION['error'] = 'Token CSRF inválido. Intenta nuevamente.';
            header("Location: /usuarios/edit?id={$id}&error=csrf");
            exit;
        }
        // Consumir token
        unset($_SESSION['csrf_users_' . $id]);

        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role_id = intval($_POST['role_id'] ?? 0);
        $estado = $_POST['estado'] ?? 'activo';

        if ($nombre === '' || $email === '' || $role_id <= 0) {
            header("Location: /usuarios/edit?id={$id}&error=campos_requeridos");
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: /usuarios/edit?id={$id}&error=email_invalido");
            exit;
        }

        // Validar rol
        $role = $this->userModel->getRoleById($role_id);
        if (!$role) {
            header("Location: /usuarios/edit?id={$id}&error=rol_no_valido");
            exit;
        }

        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $password = $_POST['password'] ?? null; // si viene, actualizar

        // Procesar foto de perfil si se subió
        $foto = null;
        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['foto_perfil'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file['type'], $allowedTypes)) {
                header("Location: /usuarios/edit?id={$id}&error=tipo_imagen_invalido");
                exit;
            }
            if ($file['size'] > 5 * 1024 * 1024) {
                header("Location: /usuarios/edit?id={$id}&error=imagen_demasiado_grande");
                exit;
            }

                $uploadDir = dirname(dirname(__DIR__)) . '/assets/uploads/usuarios/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid('user_', true) . '.' . $fileExt;
            $uploadPath = $uploadDir . $newFileName;
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $foto = 'assets/uploads/usuarios/' . $newFileName;
                    // opcional: eliminar foto anterior si existe
                    $old = $this->userModel->getById($id);
                    if ($old && !empty($old['foto']) && file_exists(dirname(dirname(__DIR__)) . '/' . ltrim($old['foto'], '/'))) {
                        @unlink(dirname(dirname(__DIR__)) . '/' . ltrim($old['foto'], '/'));
                    }
                }
        }

        // Verificar email único (permitir mantener el mismo)
        $existing = $this->userModel->findByEmail($email);
        if ($existing && intval($existing['user_id']) !== intval($id)) {
            header("Location: /usuarios/edit?id={$id}&error=email_en_uso");
            exit;
        }

        $ok = $this->userModel->update(
            $id,
            $nombre,
            $apellido,
            $email,
            $role_id,
            $estado,
            $direccion,
            $telefono,
            $foto,
            $password
        );

        // Guardar preferencia de alertas WhatsApp solo cuando edita un admin.
        if ($ok && $currentRole === 1) {
            $this->userModel->ensureWhatsAppPreferenceColumn();
            $optInWhatsapp = !empty($_POST['whatsapp_stock_alerts']) ? 1 : 0;
            $this->userModel->setWhatsAppStockAlerts((int)$id, $optInWhatsapp);
        }

        if ($ok) {
            // Procesar documentos (solo nuevos archivos)
            $this->procesarDocumentos($id);
            
            // Procesar contactos de emergencia (actualizados)
            $this->procesarContactosEmergenciaEdicion($id);
            
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['success'] = 'Usuario actualizado correctamente.';
            // --- ACTUALIZACIÓN DE SESIÓN EN TIEMPO REAL ---
            if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)$id) {
                $_SESSION['user_nombre'] = $nombre;
                $_SESSION['user_apellido'] = $apellido;
                $_SESSION['user_name'] = $nombre . ' ' . $apellido;
                $_SESSION['user_email'] = $email;
                if ($foto) { 
                    $_SESSION['user_foto'] = $foto; 
                }
            }
            header("Location: /usuarios");
            exit;
        } else {
            header("Location: /usuarios/edit?id={$id}&error=error_servidor");
            exit;
        }
    }

    // ====== MÉTODOS PRIVADOS PARA PROCESAR DOCUMENTOS Y CONTACTOS ======

    /**
     * Procesar y guardar los documentos del usuario
     */
    private function procesarDocumentos($userId) {
        $documentos = [
            'doc_expediente' => 'expediente',
            'doc_acta_nacimiento' => 'acta_nacimiento',
            'doc_ine' => 'ine',
            'doc_curp' => 'curp',
            'doc_comprobante_domicilio' => 'comprobante_domicilio',
            'doc_no_antecedentes' => 'no_antecedentes_penales'
        ];

        // Crear directorio para documentos si no existe
        $uploadDir = dirname(dirname(__DIR__)) . '/assets/uploads/documentos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach ($documentos as $fieldName => $tipoDocumento) {
            if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES[$fieldName];
                
                // Validar tipo de archivo (PDF, imágenes, documentos)
                $allowedTypes = [
                    'application/pdf',
                    'image/jpeg', 'image/jpg', 'image/png',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                ];
                
                if (!in_array($file['type'], $allowedTypes)) {
                    continue; // Saltar archivo no válido
                }
                
                // Validar tamaño (máximo 10MB)
                if ($file['size'] > 10 * 1024 * 1024) {
                    continue; // Saltar archivo muy grande
                }
                
                // Generar nombre único
                $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = $userId . '_' . $tipoDocumento . '_' . uniqid() . '.' . $fileExt;
                $uploadPath = $uploadDir . $newFileName;
                
                // Mover archivo
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $rutaArchivo = 'assets/uploads/documentos/' . $newFileName;
                    
                    // Guardar en la base de datos
                    $this->userModel->guardarDocumento(
                        $userId,
                        $tipoDocumento,
                        $file['name'],
                        $rutaArchivo
                    );
                }
            }
        }
    }

    /**
     * Procesar y guardar los contactos de emergencia
     */
    private function procesarContactosEmergencia($userId) {
        // Procesar contacto 1
        $contacto1_nombre = trim($_POST['contacto1_nombre'] ?? '');
        $contacto1_telefono = trim($_POST['contacto1_telefono'] ?? '');
        $contacto1_relacion = trim($_POST['contacto1_relacion'] ?? '');
        $contacto1_telefono_alt = trim($_POST['contacto1_telefono_alt'] ?? '');

        if (!empty($contacto1_nombre) && !empty($contacto1_telefono) && !empty($contacto1_relacion)) {
            $this->userModel->guardarContactoEmergencia(
                $userId,
                $contacto1_nombre,
                $contacto1_telefono,
                $contacto1_relacion,
                $contacto1_telefono_alt ?: null,
                null, // dirección
                1 // es principal
            );
        }

        // Procesar contacto 2
        $contacto2_nombre = trim($_POST['contacto2_nombre'] ?? '');
        $contacto2_telefono = trim($_POST['contacto2_telefono'] ?? '');
        $contacto2_relacion = trim($_POST['contacto2_relacion'] ?? '');
        $contacto2_telefono_alt = trim($_POST['contacto2_telefono_alt'] ?? '');

        if (!empty($contacto2_nombre) && !empty($contacto2_telefono) && !empty($contacto2_relacion)) {
            $this->userModel->guardarContactoEmergencia(
                $userId,
                $contacto2_nombre,
                $contacto2_telefono,
                $contacto2_relacion,
                $contacto2_telefono_alt ?: null,
                null, // dirección
                0 // no es principal
            );
        }
    }

    /**
     * Procesar contactos de emergencia en edición (permite actualizar existentes)
     */
    private function procesarContactosEmergenciaEdicion($userId) {
        // Obtener contactos existentes
        $contactosExistentes = $this->userModel->obtenerContactosEmergencia($userId);
        
        // Procesar contacto 1
        $contacto1_nombre = trim($_POST['contacto1_nombre'] ?? '');
        $contacto1_telefono = trim($_POST['contacto1_telefono'] ?? '');
        $contacto1_relacion = trim($_POST['contacto1_relacion'] ?? '');
        $contacto1_telefono_alt = trim($_POST['contacto1_telefono_alt'] ?? '');
        $contacto1_id = intval($_POST['contacto1_id'] ?? 0);

        if (!empty($contacto1_nombre) && !empty($contacto1_telefono) && !empty($contacto1_relacion)) {
            if ($contacto1_id > 0) {
                // Actualizar contacto existente
                $this->userModel->actualizarContactoEmergencia(
                    $contacto1_id,
                    $contacto1_nombre,
                    $contacto1_telefono,
                    $contacto1_relacion,
                    $contacto1_telefono_alt ?: null,
                    null,
                    1
                );
            } else {
                // Crear nuevo contacto
                $this->userModel->guardarContactoEmergencia(
                    $userId,
                    $contacto1_nombre,
                    $contacto1_telefono,
                    $contacto1_relacion,
                    $contacto1_telefono_alt ?: null,
                    null,
                    1
                );
            }
        }

        // Procesar contacto 2
        $contacto2_nombre = trim($_POST['contacto2_nombre'] ?? '');
        $contacto2_telefono = trim($_POST['contacto2_telefono'] ?? '');
        $contacto2_relacion = trim($_POST['contacto2_relacion'] ?? '');
        $contacto2_telefono_alt = trim($_POST['contacto2_telefono_alt'] ?? '');
        $contacto2_id = intval($_POST['contacto2_id'] ?? 0);

        if (!empty($contacto2_nombre) && !empty($contacto2_telefono) && !empty($contacto2_relacion)) {
            if ($contacto2_id > 0) {
                // Actualizar contacto existente
                $this->userModel->actualizarContactoEmergencia(
                    $contacto2_id,
                    $contacto2_nombre,
                    $contacto2_telefono,
                    $contacto2_relacion,
                    $contacto2_telefono_alt ?: null,
                    null,
                    0
                );
            } else {
                // Crear nuevo contacto
                $this->userModel->guardarContactoEmergencia(
                    $userId,
                    $contacto2_nombre,
                    $contacto2_telefono,
                    $contacto2_relacion,
                    $contacto2_telefono_alt ?: null,
                    null,
                    0
                );
            }
        }
    }

    /**
     * Eliminar documento de usuario
     */
    public function deleteDocument() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Verificar permisos
        $currentRole = intval($_SESSION['user_role'] ?? 0);
        if ($currentRole !== 1) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No tienes permisos']);
            exit;
        }
        
        $documentoId = intval($_GET['id'] ?? 0);
        
        if ($documentoId > 0) {
            // Obtener información del documento para eliminar el archivo físico
            /** @var PDO $db */
            $db = $this->userModel->getConnection();
            $stmt = $db->prepare("SELECT ruta_archivo FROM documentos_usuario WHERE documento_id = :id");
            $stmt->execute([':id' => $documentoId]);
            $documento = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($documento) {
                // Eliminar archivo físico
                $rutaCompleta = dirname(dirname(__DIR__)) . '/' . ltrim($documento['ruta_archivo'], '/');
                if (file_exists($rutaCompleta)) {
                    @unlink($rutaCompleta);
                }
                
                // Eliminar registro de BD
                $result = $this->userModel->eliminarDocumento($documentoId);
                
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Documento eliminado' : 'Error al eliminar'
                ]);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Documento no encontrado']);
            }
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
        }
        exit;
    }

    /**
     * Eliminar contacto de emergencia
     */
    public function deleteContact() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Verificar permisos
        $currentRole = intval($_SESSION['user_role'] ?? 0);
        if ($currentRole !== 1) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No tienes permisos']);
            exit;
        }
        
        $contactoId = intval($_GET['id'] ?? 0);
        
        if ($contactoId > 0) {
            $result = $this->userModel->eliminarContactoEmergencia($contactoId);
            
            header('Content-Type: application/json');
            echo json_encode([
                'success' => $result,
                'message' => $result ? 'Contacto eliminado' : 'Error al eliminar'
            ]);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
        }
        exit;
    }

    /**
     * Obtiene los roles de la base de datos
     * @return array Array asociativo con role_id => nombre
     */
    private function obtenerRoles() {
        try {
            // Incluir la clase Database si no está disponible
            require_once __DIR__ . '/../config/database.php';
            
            $database = new Database();
            $db = $database->connect();
            $query = "SELECT role_id, nombre FROM roles ORDER BY role_id";
            $stmt = $db->query($query);
            $rolesDb = $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
            
            // Si se obtuvieron roles, retornarlos
            if (!empty($rolesDb)) {
                return $rolesDb;
            }
        } catch (Exception $e) {
            // Registrar error en log
            error_log("Error al obtener roles: " . $e->getMessage());
        }
        
        // Valores por defecto si la tabla no existe o hay error
        return [
            1 => 'Administrador',
            3 => 'Operador'
        ];
    }
}
?>