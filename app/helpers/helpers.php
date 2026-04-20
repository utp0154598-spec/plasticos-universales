<?php
// app/helpers.php

function asset_url($path = '') {
    // Si el path ya es una URL completa, devolverla
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return $path;
    }
    
    // Remover slash inicial si existe
    $path = ltrim($path, '/');
    
    // Determinar la base URL
    $base_url = '/';
    
    // Si el path ya incluye 'assets/', usarlo tal cual
    if (strpos($path, 'assets/') === 0) {
        return $base_url . '/' . $path;
    }
    
    // Si es una foto de usuario, asumir que está en uploads/usuarios
    if (strpos($path, 'user_') === 0) {
        return $base_url . '/assets/uploads/usuarios/' . $path;
    }
    
    return $base_url . '/' . $path;
}

/**
 * Generar un token seguro para un user_id (stateless):
 * token = base64_encode(id:hex_hmac)
 */
function user_token($userId) {
    $id = intval($userId);
    $secret = defined('APP_SECRET') ? APP_SECRET : '';
    $hmac = hash_hmac('sha256', (string)$id, $secret);
    $raw = $id . ':' . $hmac;
    return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
}

/**
 * Validar y extraer user_id de token generado por user_token()
 * Retorna user_id int o false si inválido
 */
function user_id_from_token($token) {
    if (empty($token)) return false;
    $secret = defined('APP_SECRET') ? APP_SECRET : '';
    // base64 url-safe decode
    $b64 = strtr($token, '-_', '+/');
    $pad = strlen($b64) % 4;
    if ($pad) $b64 .= str_repeat('=', 4 - $pad);
    $raw = base64_decode($b64, true);
    if ($raw === false) return false;
    $parts = explode(':', $raw);
    if (count($parts) !== 2) return false;
    $id = intval($parts[0]);
    $hmac = $parts[1];
    $expected = hash_hmac('sha256', (string)$id, $secret);
    if (!hash_equals($expected, $hmac)) return false;
    return $id;
}
?>