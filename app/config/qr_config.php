<?php
/**
 * Configuración automática de URLs para códigos QR
 * Detecta automáticamente entre Producción, Desarrollo y IP local
 */

// ========== CONFIGURACIÓN DE PRODUCCIÓN ==========
define('PRODUCTION_DOMAIN', 'intranet.plasticosuniversales.mx');
define('PRODUCTION_URL', 'https://intranet.plasticosuniversales.mx/');

// ========== CONFIGURACIÓN MANUAL (Si la detección automática falla) ==========
// Descomenta y configura según tu caso:
// define('QR_SERVER_IP', '192.168.1.100'); // <- Tu IP local para desarrollo
// define('QR_FORCE_LOCAL_IP', true); // <- Fuerza usar IP local aunque detecte producción
// ==============================================================================

function getServerURL() {
    // Opción 1: Si estamos en el dominio de producción, usar URL HTTPS de producción
    if (isset($_SERVER['HTTP_HOST']) && 
        (strpos($_SERVER['HTTP_HOST'], PRODUCTION_DOMAIN) !== false || 
         strpos($_SERVER['HTTP_HOST'], 'plasticosuniversales.mx') !== false)) {
        return PRODUCTION_URL;
    }
    
    // Opción 2: IP configurada manualmente (si existe)
    if (defined('QR_SERVER_IP') && !defined('QR_FORCE_LOCAL_IP')) {
        return 'http://' . QR_SERVER_IP . '/';
    }
    
    // Opción 3: Si ya estás accediendo por IP, usar esa
    if (isset($_SERVER['HTTP_HOST']) && 
        $_SERVER['HTTP_HOST'] !== 'localhost' && 
        $_SERVER['HTTP_HOST'] !== '127.0.0.1' &&
        filter_var($_SERVER['HTTP_HOST'], FILTER_VALIDATE_IP)) {
        return 'http://' . $_SERVER['HTTP_HOST'] . '/';
    }
    
    // Opción 4: Detectar IP local del servidor automáticamente
    $detected_ip = detectLocalIP();
    if ($detected_ip) {
        return 'http://' . $detected_ip . '/';
    }
    
    // Fallback: localhost para desarrollo
    return 'http://localhost/';
}

function detectLocalIP() {
    $output = [];
    
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        // Windows: usar ipconfig
        exec('ipconfig', $output);
        foreach ($output as $line) {
            // Buscar línea con IPv4
            if (preg_match('/IPv4.*?:\s*(\d+\.\d+\.\d+\.\d+)/', $line, $matches)) {
                $ip = $matches[1];
                // Ignorar localhost y buscar IPs privadas (192.168.x.x, 10.x.x.x, 172.16-31.x.x)
                if ($ip !== '127.0.0.1' && 
                    (strpos($ip, '192.168.') === 0 || 
                     strpos($ip, '10.') === 0 || 
                     preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ip))) {
                    return $ip;
                }
            }
        }
    } else {
        // Linux/Mac: usar hostname -I
        exec('hostname -I 2>/dev/null', $output);
        if (!empty($output[0])) {
            $ips = explode(' ', trim($output[0]));
            foreach ($ips as $ip) {
                $ip = trim($ip);
                if ($ip !== '127.0.0.1' && 
                    filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) &&
                    (strpos($ip, '192.168.') === 0 || 
                     strpos($ip, '10.') === 0 || 
                     preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ip))) {
                    return $ip;
                }
            }
        }
    }
    
    return null;
}

// Configurar globalmente
$GLOBALS['full_url'] = getServerURL();
$GLOBALS['server_host'] = parse_url($GLOBALS['full_url'], PHP_URL_HOST);
$GLOBALS['base_url'] = '/';

// Debug: Descomentar para ver qué URL se está usando
// error_log("QR URL configurada: " . $GLOBALS['full_url']);

