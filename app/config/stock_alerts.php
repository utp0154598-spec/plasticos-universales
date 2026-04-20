<?php

return [
    // Compatibilidad con implementaciones antiguas.
    'BAJA' => 250,
    'LINEAL' => 250,
    'ALTA' => 250,
    'ADITIVO' => 40,

    // Configuracion explicita de umbrales por tipo.
    'thresholds' => [
        'BAJA' => 250,
        'LINEAL' => 250,
        'ALTA' => 250,
        'ADITIVO' => 40,
    ],

    // Notificaciones por WhatsApp (Meta Cloud API).
    // Reemplazar valores por los reales de produccion.
    'whatsapp' => [
        'enabled' => false,
        'provider' => 'meta_cloud',
        'phone_number_id' => '',
        'access_token' => '',
        // Si defines un template aprobado en Meta, se usara en lugar de texto libre.
        'template_name' => '',
        'template_language' => 'es_MX',
        // Si esta activo, toma telefonos de usuarios activos (tabla user.telefono).
        // Se combinan con recipients y se eliminan duplicados automaticamente.
        'recipients_from_users' => true,
        'recipients' => [
            '522221745834',
        ],
        'cooldown_minutes' => 120,
        'inventory_url' => 'index.php?action=listarCostales',
    ],
];