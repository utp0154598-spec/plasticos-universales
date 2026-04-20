<?php
// app/middlewares/role.php
// Helpers para comprobaciones de roles

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Constantes de roles (según base de datos)
define('ROLE_ADMIN', 1);
define('ROLE_EDITOR', 3);

function current_user_role() {
    return isset($_SESSION['user_role']) ? intval($_SESSION['user_role']) : 0;
}

function app_base_path() {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $basePath = str_replace('\\', '/', $scriptDir);
    $basePath = rtrim($basePath, '/');

    if ($basePath === '/' || $basePath === '.') {
        return '';
    }

    return $basePath;
}

/**
 * Verifica que el usuario tenga alguno de los roles permitidos.
 * $allowed puede ser entero o array de enteros.
 * Si no tiene permiso, redirige a /intranet/dashboard con error.
 */
function require_role($allowed, $redirect = null) {
    if ($redirect === null) {
        $redirect = app_base_path() . '/dashboard?error=no_permission';
    }

    $role = current_user_role();
    if (is_array($allowed)) {
        if (!in_array($role, $allowed, true)) {
            header('Location: ' . $redirect);
            exit;
        }
    } else {
        if ($role !== intval($allowed)) {
            header('Location: ' . $redirect);
            exit;
        }
    }
}

function has_role($roleToCheck) {
    return current_user_role() === intval($roleToCheck);
}

/**
 * Verifica si el usuario actual tiene acceso a un módulo específico
 * @param string $module Nombre del módulo (produccion, ventas, planeacion, mantenimiento, usuarios, logistica)
 * @return bool True si tiene acceso, False si no
 */
function can_access_module($module) {
    $role = current_user_role();
    
    // Admin tiene acceso a todo
    if ($role === ROLE_ADMIN) {
        return true;
    }
    
    // Permisos por rol
    $permissions = [
        ROLE_EDITOR => ['produccion', 'planeacion', 'mantenimiento']
    ];
    
    // Verificar si el rol tiene acceso al módulo
    if (isset($permissions[$role])) {
        return in_array(strtolower($module), $permissions[$role], true);
    }
    
    return false;
}

/**
 * Obtiene la lista de módulos disponibles según el rol del usuario
 * @return array Lista de módulos que el usuario puede ver
 */
function get_available_modules() {
    $role = current_user_role();
    $basePath = app_base_path();
    
    $allModules = [
        'produccion' => [
            'name' => 'Producción',
            'icon' => '🏭',
            'desc' => 'Planificación y control de procesos productivos.',
            'url' => $basePath . '/index.php?controller=Production&action=index',
            'enabled' => true
        ],
        'planeacion' => [
            'name' => 'Planeación',
            'icon' => '📊',
            'desc' => 'Planeación de producción, trazabilidad y gestión de recursos.',
            'url' => $basePath . '/planeacion',
            'enabled' => true
        ],
        'mantenimiento' => [
            'name' => 'Mantenimiento',
            'icon' => '🛠️',
            'desc' => 'Gestión de órdenes, TPM y Almacén de Repuestos.',
            'url' => $basePath . '/index.php?controller=Mantenimiento',
            'enabled' => true
        ],
        'ventas' => [
            'name' => 'Ventas',
            'icon' => '📋',
            'desc' => 'Gestión de cotizaciones, clientes y proveedores.',
            'url' => $basePath . '/ventas',
            'enabled' => true
        ],
        'logistica' => [
            'name' => 'Logística',
            'icon' => '🚛',
            'desc' => 'Bobinas, materia prima y etiquetas de producción.',
            'url' => $basePath . '/logistica',
            'enabled' => true
        ],
        'usuarios' => [
            'name' => 'Usuarios',
            'icon' => '👤',
            'desc' => 'Agrega, edita o desactiva usuarios del sistema.',
            'url' => $basePath . '/usuarios',
            'enabled' => true
        ]
    ];
    
    // Si es admin, retorna todos los módulos
    if ($role === ROLE_ADMIN) {
        return $allModules;
    }
    
    // Filtrar módulos según permisos
    $availableModules = [];
    foreach ($allModules as $key => $module) {
        if (can_access_module($key)) {
            $availableModules[$key] = $module;
        }
    }
    
    return $availableModules;
}

?>
