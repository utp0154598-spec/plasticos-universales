<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}

$mainCssMTime = max(
    (int) (@filemtime(__DIR__ . '/../../assets/css/main.css') ?: 0),
    (int) (@filemtime(__DIR__ . '/../../public/assets/css/main.css') ?: 0)
);
if ($mainCssMTime <= 0) {
    $mainCssMTime = time();
}
?>

<link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= $mainCssMTime ?>">

<main class="panel-operadores-main">

<?php
// Detectar si hay una etiqueta pendiente para imprimir
$imprimir_etiqueta = false;
$bag_id_imprimir = null;
$output_id_imprimir = null;
$sellado_id_imprimir = null;
$bobina_id_imprimir = null;
$ultima_bobina_creada_id = null;

if (isset($_SESSION['imprimir_etiqueta_bag_id'])) {
    $imprimir_etiqueta = true;
    $bag_id_imprimir = $_SESSION['imprimir_etiqueta_bag_id'];
    unset($_SESSION['imprimir_etiqueta_bag_id']); // Limpiar para que no se imprima de nuevo
}

if (isset($_SESSION['imprimir_etiqueta_output_id'])) {
    $imprimir_etiqueta = true;
    $output_id_imprimir = $_SESSION['imprimir_etiqueta_output_id'];
    unset($_SESSION['imprimir_etiqueta_output_id']); // Limpiar
}

if (isset($_SESSION['imprimir_etiqueta_sellado_id'])) {
    $imprimir_etiqueta = true;
    $sellado_id_imprimir = $_SESSION['imprimir_etiqueta_sellado_id'];
    unset($_SESSION['imprimir_etiqueta_sellado_id']); // Limpiar
}

if (isset($_SESSION['imprimir_etiqueta_bobina_id'])) {
    $imprimir_etiqueta = true;
    $bobina_id_imprimir = $_SESSION['imprimir_etiqueta_bobina_id'];
    unset($_SESSION['imprimir_etiqueta_bobina_id']);
}

if (isset($_SESSION['ultima_bobina_creada_id'])) {
    $ultima_bobina_creada_id = (int)$_SESSION['ultima_bobina_creada_id'];
    unset($_SESSION['ultima_bobina_creada_id']);
}
?>

<style>
    .panel-operadores-main {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        background-color: #F8FAFB;
    }

    .panel-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .panel-header {
        background: linear-gradient(135deg, #00B386 0%, #00D094 55%, #6bd8bb 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 12px 26px rgba(0, 208, 148, 0.22);
    }

    .panel-header h1 {
        margin: 0 0 5px 0;
        font-size: 2em;
        color: white;
    }

    .panel-header p {
        margin: 0;
        opacity: 0.95;
        font-size: 1.1em;
    }

    /* SELECTOR DE CENTRO */
    .selector-centro {
        background: white;
        padding: 25px;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        border: 1px solid #EDF2F7;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 20px;
        align-items: center;
    }

    .selector-centro-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 800;
        color: #718096;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .selector-centro-select {
        width: 100%;
        padding: 12px;
        border: 1px solid #EDF2F7;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        background: #F8FAFB;
        color: #2D3748;
    }

    .selector-centro select {
        padding: 12px 15px;
        border: 1px solid #EDF2F7;
        border-radius: 8px;
        font-size: 1.1em;
        font-weight: bold;
        color: #2D3748;
        background: #F8FAFB;
        cursor: pointer;
        transition: all 0.3s;
    }

    .selector-centro select:hover {
        border-color: #2c5f8d;
        box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
    }

    .selector-centro select:focus {
        outline: none;
        border-color: #2c5f8d;
        box-shadow: 0 0 15px rgba(102, 126, 234, 0.5);
    }

    /* LISTADO DE MÁQUINAS */
    .maquinas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(500px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .máquina-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-left: 5px solid #2c5f8d;
        transition: all 0.3s;
    }

    .máquina-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .máquina-card.sin-ordenes {
        border-left-color: #999;
    }

    .orden-form input,
    .orden-form textarea,
    .orden-form select {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 0.95em;
    }

    .orden-form input:focus,
    .orden-form textarea:focus,
    .orden-form select:focus {
        outline: none;
        border-color: #2196F3;
        box-shadow: 0 0 5px rgba(33, 150, 243, 0.3);
    }

    .orden-form label {
        display: block;
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
        font-size: 0.9em;
    }

    /* LAYOUT DE 3 COLUMNAS */
    .panel-layout {
        display: grid;
        grid-template-columns: 300px 1fr 350px;
        gap: 20px;
        margin-top: 30px;
        align-items: start;
    }

    .panel-columna {
        background: #ffffff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        border: 1px solid #EDF2F7;
        transition: all 0.3s ease;
    }

    .panel-columna:hover {
        box-shadow: 0 12px 48px rgba(102, 126, 234, 0.2);
        transform: translateY(-2px);
    }

    .panel-columna h3 {
        color: #2D3748;
        font-size: 1.3em;
        margin: 0 0 25px 0;
        padding-bottom: 15px;
        border-bottom: 3px solid #E6FFFA;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
    }

    /* COLUMNA IZQUIERDA */
    .columna-izquierda {
        border-left: 5px solid #00B386;
        align-self: start;
        height: fit-content;
    }

    .selector-maquina-label {
        display: block;
        font-weight: 700;
        color: #555;
        margin-bottom: 12px;
        font-size: 0.9em;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .selector-maquina-select {
        width: 100%;
        padding: 14px 14px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1em;
        font-weight: 600;
        background: white;
        color: #333;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .selector-maquina-select:hover {
        border-color: #2c5f8d;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }

    .selector-maquina-select:focus {
        outline: none;
        border-color: #2c5f8d;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    /* COLUMNA CENTRAL */
    .columna-central {
        border-left: 5px solid #00D094;
    }

    .orden-detalles-label {
        font-size: 0.75em;
        color: #999;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 6px;
        letter-spacing: 0.5px;
    }

    .orden-detalles-valor {
        font-size: 1.1em;
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0f0f0;
    }

    .orden-detalles-valor.codigo {
        color: #2c5f8d;
        font-family: 'Courier New', monospace;
        font-size: 1.3em;
        background: #f8f9ff;
        padding: 8px 12px;
        border-radius: 6px;
        font-weight: 700;
    }

    .orden-form {
        background: linear-gradient(135deg, rgba(33, 150, 243, 0.05), rgba(102, 126, 234, 0.05));
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #2196F3;
        margin-top: 20px;
    }

    .orden-form h4 {
        margin: 0 0 18px 0;
        color: #333;
        font-size: 1.05em;
        font-weight: 700;
    }

    .orden-form input,
    .orden-form textarea,
    .orden-form select {
        width: 100%;
        padding: 12px 14px;
        margin-bottom: 14px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.95em;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .orden-form input:focus,
    .orden-form textarea:focus,
    .orden-form select:focus {
        outline: none;
        border-color: #2196F3;
        box-shadow: 0 0 0 4px rgba(33, 150, 243, 0.1);
        background: #f8fbff;
    }

    .orden-form label {
        display: block;
        font-weight: 700;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.9em;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .orden-form textarea {
        resize: vertical;
        min-height: 80px;
    }

    .ordenes-lista {
        display: grid;
        gap: 10px;
        margin-bottom: 20px;
    }

    .orden-item {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px 14px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .orden-item:hover {
        border-color: #2c5f8d;
        box-shadow: 0 6px 16px rgba(102, 126, 234, 0.12);
    }

    .orden-item.selected {
        border-color: #2c5f8d;
        background: #f8f9ff;
    }

    .orden-item-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        gap: 8px;
    }

    .orden-header-left {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
    }

    .orden-codigo {
        font-weight: 700;
        color: #1f2d3d;
        font-size: 0.86em;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .orden-prioridad {
        background: #eef2ff;
        color: #4f46e5;
        font-weight: 700;
        font-size: 0.75em;
        padding: 2px 8px;
        border-radius: 10px;
    }

    .orden-item-sub {
        font-size: 0.9em;
        color: #425466;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .orden-item-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        font-size: 0.78em;
        color: #4d5b6b;
        margin-bottom: 8px;
        gap: 4px 10px;
    }

    .orden-item-meta .orden-meta-pill {
        background: #f4f7fb;
        border: 1px solid #dce5ef;
        border-radius: 8px;
        padding: 4px 7px;
        white-space: normal;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .orden-item-meta .meta-label {
        font-weight: 700;
        color: #3b4b5c;
    }

    .orden-item-desc {
        font-size: 0.8em;
        color: #666;
        line-height: 1.3;
        max-height: 2.6em;
        overflow: hidden;
    }

    /* ÓRDENES ENVIADAS DIRECTO (URGENTES) */
    .orden-item.urgente {
        background: linear-gradient(135deg, #fff1f1 0%, #ffe5e5 100%);
        border: 2px solid #dc2626;
        border-left: 7px solid #b91c1c;
        box-shadow: 0 10px 24px rgba(220, 38, 38, 0.2);
    }

    .orden-item.urgente:hover {
        background: linear-gradient(135deg, #ffe9e9 0%, #ffdcdc 100%);
        border-color: #b91c1c;
        border-left-color: #991b1b;
        box-shadow: 0 12px 28px rgba(220, 38, 38, 0.28);
    }

    .orden-item.urgente .orden-codigo {
        color: #b91c1c;
    }

    .orden-item.urgente .orden-prioridad {
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.35);
    }

    .urgente-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        margin: 0 0 10px 0;
        padding: 6px 10px;
        border-radius: 12px;
        background: linear-gradient(135deg, #ef2020 0%, #b31414 100%);
        color: #fff;
        font-size: 0.75em;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: 0 6px 14px rgba(220, 38, 38, 0.32);
    }

    .orden-item.urgente .orden-item-sub,
    .orden-item.urgente .orden-item-meta,
    .orden-item.urgente .orden-item-desc {
        color: #7f1d1d;
    }


    /* COLUMNA DERECHA - STATUS */
    .columna-derecha {
        border-left: 5px solid #00B386;
        display: flex;
        flex-direction: column;
    }

    .panel-remember-box {
        background: #E6FFFA;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 12px;
        border-left: 4px solid #00B386;
        color: #0f766e;
    }

    .panel-remember-box strong {
        color: #0f766e;
    }

    .panel-remember-box span {
        color: #0f766e;
        font-size: 0.9em;
    }

    .status-display {
        text-align: center;
        padding: 25px;
        background: linear-gradient(135deg, rgba(200, 200, 200, 0.1), rgba(180, 180, 180, 0.05));
        border-radius: 12px;
        margin-bottom: 20px;
        border: 2px solid #ccc;
        transition: all 0.5s ease;
    }

    /* Estados de color para el contenedor */
    .status-display.estado-produccion {
        background: linear-gradient(135deg, rgba(30, 126, 52, 0.12), rgba(22, 105, 44, 0.08)) !important;
        border-color: #1e7e34 !important;
        box-shadow: 0 0 20px rgba(30, 126, 52, 0.25) !important;
    }

    .status-display.estado-mantenimiento {
        background: linear-gradient(135deg, rgba(111, 66, 193, 0.12), rgba(90, 50, 163, 0.08)) !important;
        border-color: #6f42c1 !important;
        box-shadow: 0 0 20px rgba(111, 66, 193, 0.25) !important;
    }

    .status-display.estado-no-programado {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.12), rgba(255, 152, 0, 0.08)) !important;
        border-color: #ff9800 !important;
        box-shadow: 0 0 20px rgba(255, 152, 0, 0.25) !important;
    }

    .status-display.estado-offline {
        background: linear-gradient(135deg, rgba(200, 200, 200, 0.1), rgba(180, 180, 180, 0.05));
        border-color: #999;
        box-shadow: none;
    }

    .status-icono {
        font-size: 3em;
        margin-bottom: 10px;
    }

    .status-nombre {
        font-size: 1.3em;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .status-botones {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-status-panel {
        flex: 1;
        padding: 14px 16px;
        border: 2px solid #ddd;
        border-radius: 10px;
        background: white;
        color: #666;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.95em;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-status-panel:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    }

    .btn-status-panel.produccion {
        border-color: #1e7e34;
        color: #1e7e34;
    }

    .btn-status-panel.produccion:hover:not(.activo):not(:disabled) {
        background: rgba(30, 126, 52, 0.05);
    }

    /* Animación de carga para botón iniciando */
    @keyframes pulseGreen {
        0% {
            box-shadow: 0 4px 12px rgba(30, 126, 52, 0.4), inset 0 0 0 0 rgba(30, 126, 52, 0.1);
        }
        50% {
            box-shadow: 0 8px 24px rgba(30, 126, 52, 0.8), inset 0 0 0 3px rgba(30, 126, 52, 0.2);
        }
        100% {
            box-shadow: 0 4px 12px rgba(30, 126, 52, 0.4), inset 0 0 0 0 rgba(30, 126, 52, 0.1);
        }
    }

    .btn-status-panel.produccion.activo,
    .btn-status-panel.produccion.procesando {
        background: linear-gradient(135deg, #1e7e34 0%, #16692c 100%) !important;
        border-color: #1e7e34 !important;
        color: white !important;
        font-weight: 700 !important;
        animation: pulseGreen 1.2s ease-in-out infinite !important;
        transform: scale(1.02) !important;
        box-shadow: 0 8px 24px rgba(30, 126, 52, 0.6) !important;
    }

    .btn-status-panel.no-programado {
        border-color: #ff9800;
        color: #ff9800;
    }

    .btn-status-panel.no-programado:hover:not(.activo):not(:disabled) {
        background: rgba(255, 152, 0, 0.05);
    }

    .btn-status-panel.no-programado.activo,
    .btn-status-panel.no-programado.procesando {
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%) !important;
        border-color: #ff9800 !important;
        color: white !important;
        font-weight: 700 !important;
        animation: pulseOrange 1.2s ease-in-out infinite !important;
        transform: scale(1.02) !important;
        box-shadow: 0 8px 24px rgba(255, 152, 0, 0.6) !important;
    }

    @keyframes pulseOrange {
        0% {
            box-shadow: 0 4px 12px rgba(255, 152, 0, 0.4), inset 0 0 0 0 rgba(255, 152, 0, 0.1);
        }
        50% {
            box-shadow: 0 8px 24px rgba(255, 152, 0, 0.8), inset 0 0 0 3px rgba(255, 152, 0, 0.2);
        }
        100% {
            box-shadow: 0 4px 12px rgba(255, 152, 0, 0.4), inset 0 0 0 0 rgba(255, 152, 0, 0.1);
        }
    }

    .btn-status-panel.mantenimiento-btn {
        border-color: #6f42c1;
        color: #6f42c1;
    }

    .btn-status-panel.mantenimiento-btn:hover:not(.activo):not(:disabled) {
        background: rgba(111, 66, 193, 0.05);
    }

    .btn-status-panel.mantenimiento-btn.activo,
    .btn-status-panel.mantenimiento-btn.procesando {
        background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%) !important;
        border-color: #6f42c1 !important;
        color: white !important;
        font-weight: 700 !important;
        animation: pulsePurple 1.2s ease-in-out infinite !important;
        transform: scale(1.02) !important;
        box-shadow: 0 8px 24px rgba(111, 66, 193, 0.6) !important;
    }

    @keyframes pulsePurple {
        0% {
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.4), inset 0 0 0 0 rgba(111, 66, 193, 0.1);
        }
        50% {
            box-shadow: 0 8px 24px rgba(111, 66, 193, 0.8), inset 0 0 0 3px rgba(111, 66, 193, 0.2);
        }
        100% {
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.4), inset 0 0 0 0 rgba(111, 66, 193, 0.1);
        }
    }

    .btn-status-panel.calidad {
        border-color: #17a2b8;
        color: #17a2b8;
    }

    .btn-status-panel.calidad:hover:not(.activo):not(:disabled) {
        background: rgba(23, 162, 184, 0.05);
    }

    .btn-status-panel.calidad.activo,
    .btn-status-panel.calidad.procesando {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
        border-color: #17a2b8 !important;
        color: white !important;
        font-weight: 700 !important;
        animation: pulseCalidad 1.2s ease-in-out infinite !important;
        transform: scale(1.02) !important;
        box-shadow: 0 8px 24px rgba(23, 162, 184, 0.6) !important;
    }

    @keyframes pulseCalidad {
        0% {
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4), inset 0 0 0 0 rgba(23, 162, 184, 0.1);
        }
        50% {
            box-shadow: 0 8px 24px rgba(23, 162, 184, 0.8), inset 0 0 0 3px rgba(23, 162, 184, 0.2);
        }
        100% {
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4), inset 0 0 0 0 rgba(23, 162, 184, 0.1);
        }
    }

    .status-display.estado-calidad {
        background: linear-gradient(135deg, rgba(23, 162, 184, 0.12), rgba(19, 132, 150, 0.08)) !important;
        border-color: #17a2b8 !important;
        box-shadow: 0 0 20px rgba(23, 162, 184, 0.25) !important;
    }

    .etiquetas-panel {
        background: #ffffff;
        border-radius: 12px;
        padding: 16px;
        border: 2px solid #e3f2fd;
        margin-top: 12px;
    }

    .etiquetas-panel h4 {
        margin: 0 0 12px 0;
        color: #0d47a1;
        font-size: 1em;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .etiqueta-item {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 10px;
        background: #f8fbff;
    }

    .etiqueta-item:last-child {
        margin-bottom: 0;
    }

    .etiqueta-item .linea-principal {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
        color: #333;
        margin-bottom: 4px;
        font-size: 0.9em;
    }

    .etiqueta-item .linea-secundaria {
        font-size: 0.8em;
        color: #666;
        margin-bottom: 6px;
    }

    .etiqueta-item .linea-meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.8em;
        color: #555;
    }

    .etiqueta-item .btn-etiqueta {
        display: inline-block;
        background: #2c5f8d;
        color: #fff;
        padding: 6px 10px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.75em;
    }

    .btn-status-panel:disabled {
        cursor: not-allowed !important;
    }

    .post-registro-bobina {
        margin: 0 auto 18px auto;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #b6d4fe;
        background: #eff6ff;
        color: #1e3a8a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        max-width: 1200px;
    }

    .post-registro-bobina a {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 8px;
        background: #1d4ed8;
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85em;
        white-space: nowrap;
    }

    .sin-maquina-seleccionada {
        text-align: center;
        color: #bbb;
        padding: 50px 20px;
        font-style: italic;
        font-size: 1em;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .panel-layout {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .panel-columna {
            padding: 20px;
        }

        .selector-centro {
            grid-template-columns: 1fr;
        }

        .maquinas-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .panel-operadores-main {
            padding: 0 0.75rem;
        }

        .panel-container {
            padding: 10px;
        }

        .panel-header {
            padding: 20px;
            margin-bottom: 20px;
        }

        .panel-header h1 {
            font-size: 1.5em;
        }

        .panel-header p {
            font-size: 0.95em;
        }

        .selector-centro {
            padding: 15px;
        }

        .maquinas-grid {
            gap: 15px;
        }

        .máquina-card {
            padding: 15px;
        }

        .panel-columna {
            padding: 15px;
        }

        .panel-columna h3 {
            font-size: 1.1em;
        }

        .orden-card {
            padding: 12px;
        }

        .orden-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .orden-actions {
            gap: 8px;
        }

        .orden-actions button {
            padding: 8px 12px;
            font-size: 0.85em;
        }

        /* Formulario de producción en móvil */
        #modal-formulario .modal-content {
            width: 95%;
            max-width: 95%;
            padding: 15px;
        }

        #modal-formulario input,
        #modal-formulario select {
            font-size: 16px; /* Previene zoom en iOS */
        }
    }

    @media (max-width: 480px) {
        .panel-header h1 {
            font-size: 1.3em;
        }

        .panel-header p {
            font-size: 0.85em;
        }

        .máquina-card {
            padding: 12px;
        }

        .orden-card {
            padding: 10px;
        }

        .orden-info {
            gap: 8px;
        }

        .orden-label,
        .orden-value {
            font-size: 0.85em;
        }
    }

</style>

<div class="panel-container">

    <?php if ($ultima_bobina_creada_id): ?>
    <div class="post-registro-bobina">
        <span>Bobina creada correctamente. Si tu navegador bloqueo la ventana emergente, abre la etiqueta desde aqui.</span>
        <a href="index.php?action=etiquetaBobina&id=<?= $ultima_bobina_creada_id ?>" target="_blank" rel="noopener noreferrer">Ver bobina creada</a>
    </div>
    <?php endif; ?>

    <!-- ENCABEZADO -->
    <div class="panel-header">
        <h1>📊 Panel de Operadores</h1>
        <p>Monitoreo en tiempo real de máquinas y órdenes pendientes</p>
    </div>



    <!-- SELECTOR DE CENTRO DE TRABAJO -->
    <div class="selector-centro">
        <div>
            <label for="selector-wc" class="selector-centro-label">Seleccionar Centro de Trabajo:</label>
            <select id="selector-wc" class="selector-centro-select">
                <option value="">-- Todos los centros --</option>
                <?php if ($panelData): ?>
                    <?php foreach ($panelData as $centro): ?>
                        <option value="<?= $centro['center_id'] ?>">
                            <?= htmlspecialchars($centro['center_nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
    </div>

    <!-- LAYOUT DE 3 COLUMNAS -->
    <div class="panel-layout">
        <!-- COLUMNA IZQUIERDA: SELECTOR DE MÁQUINAS -->
        <div class="panel-columna columna-izquierda">
            <h3>🤖 Máquinas</h3>
            <label class="selector-maquina-label" for="selector-maquina">Seleccionar Máquina:</label>
            <select id="selector-maquina" class="selector-maquina-select">
                <option value="">-- Selecciona una máquina --</option>
            </select>
            <div id="maquina-mensaje" class="sin-maquina-seleccionada">Selecciona un centro para ver máquinas</div>
            <div id="debug-panel-data" style="margin-top: 10px; font-size: 0.85em; color: #666; display: none;"></div>
        </div>

        <!-- COLUMNA CENTRAL: ORDEN A REALIZAR -->
        <div class="panel-columna columna-central">
            <h3>📋 Orden a Realizar</h3>
            <div id="orden-contenedor">
                <p class="sin-maquina-seleccionada">Selecciona una máquina para ver la orden</p>
            </div>
        </div>

        <!-- COLUMNA DERECHA: ESTADO DE LA MÁQUINA -->
        <div class="panel-columna columna-derecha">
            <h3>⚙️ Estado de la Máquina</h3>
            <div class="panel-remember-box">
                <strong>💡 RECUERDA:</strong> <span>Activa el estado de la máquina antes de registrar producción</span>
            </div>
            <div id="status-contenedor">
                <p class="sin-maquina-seleccionada">Selecciona una máquina para ver su estado</p>
            </div>
        </div>
    </div>

</div>

<script type="application/json" id="panel-data-json">
<?= json_encode($panelData ?? [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>
</script>
<script type="application/json" id="costales-json">
<?= json_encode($costalesDisponibles ?? [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>
</script>
<script type="application/json" id="bobinas-json">
<?= json_encode($bobinasDisponibles ?? [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>
</script>

<?php if ($imprimir_etiqueta): ?>
<script>
    // Abrir etiqueta correspondiente
    <?php if ($bag_id_imprimir): ?>
    window.open('index.php?action=generarEtiquetaMateriaPrima&id=<?= $bag_id_imprimir ?>', '_blank', 'width=800,height=600');
    <?php elseif ($bobina_id_imprimir): ?>
    window.open('index.php?action=etiquetaBobina&id=<?= $bobina_id_imprimir ?>', '_blank', 'width=800,height=600');
    <?php elseif ($output_id_imprimir): ?>
    window.open('index.php?action=generarEtiquetaMezcla&id=<?= $output_id_imprimir ?>', '_blank', 'width=800,height=600');
    <?php elseif ($sellado_id_imprimir): ?>
    window.open('index.php?action=generarEtiquetaSellado&id=<?= $sellado_id_imprimir ?>', '_blank', 'width=800,height=600');
    <?php endif; ?>
</script>
<?php endif; ?>

<script src="<?php echo APP_URL; ?>/assets/js/panel_operadores.js?v=<?php echo time(); ?>"></script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>