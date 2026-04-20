<?php
// views/perfil/mi_perfil.php — VISTA DE SOLO LECTURA MINT PREMIUM
if (session_status() === PHP_SESSION_NONE) session_start();

// Cambiamos el nombre para que el header no lo sobreescriba
if (!isset($user_perfil)) $user_perfil = []; 
if (!isset($documentos)) $documentos = [];
if (!isset($contactos_emergencia)) $contactos_emergencia = [];

$rolesNombres = [1 => 'Administrador', 2 => 'Supervisor', 3 => 'Operador'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil | Plásticos Universales</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --bg-body: #F8FAFB;
            --text-main: #1A202C;
            --text-muted: #718096;
            --radius-lg: 28px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        body { background: var(--bg-body) !important; font-family: 'Inter', sans-serif; color: var(--text-main); margin: 0; padding: 0; }
        .main-container { max-width: 900px; margin: 2rem auto; padding: 0 1.5rem; }

        .profile-header { background: white; padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow); margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; border: 1px solid rgba(0,0,0,0.02); }
        .header-info h1 { font-size: 1.8rem; font-weight: 800; margin: 0; color: #2D3748; }

        .identity-card {
            background: linear-gradient(135deg, #1A202C 0%, #2D3748 100%);
            padding: 3rem; border-radius: var(--radius-lg); color: white;
            display: flex; align-items: center; gap: 3rem; margin-bottom: 2.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15); position: relative; overflow: hidden;
        }
        .identity-avatar {
            width: 150px; height: 150px; border-radius: 40px; background: rgba(255,255,255,0.05);
            border: 4px solid var(--mint); display: flex; align-items: center; justify-content: center;
            font-size: 4rem; font-weight: 800; overflow: hidden; flex-shrink: 0;
        }
        .identity-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .identity-info h2 { font-size: 2.5rem; margin: 0; font-weight: 800; }
        .identity-badge { background: var(--mint); color: #1A202C; padding: 6px 18px; border-radius: 50px; font-weight: 800; font-size: 0.8rem; text-transform: uppercase; margin-top: 15px; display: inline-block; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
        .info-section { background: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow); }
        .section-title { font-size: 1.1rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; color: #2D3748; border-bottom: 2px solid #F7FAFC; padding-bottom: 10px; }
        .section-title i { color: var(--mint); }

        .data-item { margin-bottom: 1.2rem; }
        .data-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: var(--text-muted); letter-spacing: 1px; margin-bottom: 4px; display: block; }
        .data-value { font-size: 1rem; font-weight: 600; color: #2D3748; }

        .doc-list { display: flex; flex-direction: column; gap: 10px; }
        .doc-card { background: #F8FAFB; padding: 12px 18px; border-radius: 15px; display: flex; align-items: center; justify-content: space-between; border: 1px solid #EDF2F7; }
        .doc-card i { color: var(--mint); font-size: 1.2rem; }
        .btn-view { color: var(--mint); text-decoration: none; font-weight: 800; font-size: 0.8rem; border-bottom: 2px solid transparent; transition: 0.3s; }
        .btn-view:hover { border-color: var(--mint); }

        @media (max-width: 768px) { .info-grid { grid-template-columns: 1fr; } .identity-card { flex-direction: column; text-align: center; gap: 1.5rem; } }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../layout/header.php'; ?>

    <div class="main-container">
        <!-- CABECERA -->
        <div class="profile-header">
            <div class="header-info">
                <h1>Expediente Personal</h1>
                <p>Consulta oficial de información registrada</p>
            </div>
            <div style="color: var(--mint); font-weight: 800; font-size: 0.9rem; text-transform: uppercase;">
                <i class="fas fa-lock"></i> Solo lectura
            </div>
        </div>

        <!-- TARJETA DE IDENTIDAD -->
        <div class="identity-card">
            <div class="identity-avatar">
                <?php if (!empty($user_perfil['foto'])): ?>
                    <img src="<?= htmlspecialchars('/' . ltrim($user_perfil['foto'], '/')) ?>" alt="Foto Perfil">
                <?php else: ?>
                    <?= strtoupper(substr($user_perfil['nombre'] ?? 'U', 0, 1) . substr($user_perfil['apellido'] ?? '', 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div class="identity-info">
                <h2><?= htmlspecialchars(($user_perfil['nombre'] ?? 'Usuario') . ' ' . ($user_perfil['apellido'] ?? '')) ?></h2>
                <div style="font-size: 1.1rem; color: #A0AEC0; margin-top: 5px;"><?= htmlspecialchars($user_perfil['email'] ?? 'sin email') ?></div>
                <div class="identity-badge"><?= $rolesNombres[$user_perfil['role_id'] ?? 3] ?? 'Personal' ?></div>
            </div>
        </div>

        <!-- DATOS PERSONALES -->
        <div class="info-section" style="margin-bottom: 2rem;">
            <h2 class="section-title"><i data-lucide="info"></i> Información General</h2>
            <div class="info-grid" style="margin-bottom: 0;">
                <div class="data-item">
                    <span class="data-label">Teléfono de contacto</span>
                    <span class="data-value"><?= htmlspecialchars($user_perfil['telefono'] ?? 'No registrado') ?></span>
                </div>
                <div class="data-item">
                    <span class="data-label">Estado de la cuenta</span>
                    <span class="data-value" style="color: #48BB78;"><i class="fas fa-circle" style="font-size: 8px;"></i> <?= strtoupper($user_perfil['estado'] ?? 'ACTIVO') ?></span>
                </div>
            </div>
            <div class="data-item">
                <span class="data-label">Dirección Particular</span>
                <span class="data-value"><?= htmlspecialchars($user_perfil['direccion'] ?? 'No registrada en el sistema') ?></span>
            </div>
        </div>

        <!-- DOCUMENTACIÓN Y CONTACTOS -->
        <div class="info-grid">
            <div class="info-section">
                <h2 class="section-title"><i data-lucide="file-text"></i> Documentación</h2>
                <div class="doc-list">
                    <?php 
                    $docsMap = [
                        'expediente' => 'Expediente General',
                        'acta_nacimiento' => 'Acta de Nacimiento',
                        'ine' => 'Identificación Oficial',
                        'curp' => 'CURP',
                        'comprobante_domicilio' => 'Comprobante Domicilio',
                        'no_antecedentes_penales' => 'Antecedentes Penales'
                    ];
                    if (empty($documentos)): ?>
                        <div style="color: var(--text-muted); font-style: italic;">Sin documentos registrados.</div>
                    <?php else: ?>
                        <?php foreach ($documentos as $doc): ?>
                            <div class="doc-card">
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <i class="fas fa-file-pdf"></i>
                                    <span style="font-weight:700; font-size:0.85rem;"><?= $docsMap[$doc['tipo_documento']] ?? 'Archivo' ?></span>
                                </div>
                                <a href="/<?= ltrim($doc['ruta_archivo'], '/') ?>" target="_blank" class="btn-view">VER</a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="info-section">
                <h2 class="section-title"><i data-lucide="phone-call"></i> Emergencias</h2>
                <?php if (empty($contactos_emergencia)): ?>
                    <div style="color: var(--text-muted); font-style: italic;">Sin contactos registrados.</div>
                <?php else: ?>
                    <?php foreach ($contactos_emergencia as $cont): ?>
                        <div style="background:#FBFDFF; border:1px solid #EDF2F7; padding:15px; border-radius:18px; margin-bottom:12px;">
                            <div style="font-weight:800; font-size:0.95rem; color:var(--mint); margin-bottom:8px;"><?= htmlspecialchars($cont['nombre_contacto']) ?></div>
                            <div class="data-item">
                                <span class="data-label">Relación: <?= htmlspecialchars($cont['relacion']) ?></span>
                                <span class="data-value" style="font-size:0.9rem;"><?= htmlspecialchars($cont['telefono']) ?></span>
                                <?php if($cont['telefono_alternativo']): ?>
                                    <div style="font-size:0.8rem; color:var(--text-muted);">Alt: <?= htmlspecialchars($cont['telefono_alternativo']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>