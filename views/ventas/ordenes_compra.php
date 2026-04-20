<?php
require_once __DIR__ . '/../../app/middlewares/auth.php';

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}

$sessionUserId = (int)($_SESSION['user_id'] ?? 0);
$sessionUserName = trim((string)($_SESSION['user_name'] ?? ''));
if ($sessionUserName === '') {
    $sessionUserName = 'Usuario de sesión';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Ordenes de Compra | Plásticos Universales</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= time(); ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.10/vfs_fonts.min.js"></script>
    <style>
        :root {
            --mint: #00D094;
            --mint-dark: #00B386;
            --mint-soft: #F0FFF9;
            --bg: #F6F8FB;
            --ink: #182230;
            --muted: #6B7280;
            --card: #FFFFFF;
            --line: #E5E7EB;
            --shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
            --radius-xl: 28px;
            --radius-lg: 20px;
            --radius-pill: 999px;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(0, 208, 148, 0.09), transparent 28%),
                radial-gradient(circle at top right, rgba(14, 165, 233, 0.08), transparent 24%),
                var(--bg);
            color: var(--ink);
        }

        .page {
            max-width: 1450px;
            margin: 0 auto;
            padding: clamp(1rem, 3vw, 2.5rem);
        }

        .hero {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .hero-title {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            width: fit-content;
            padding: 0.45rem 0.9rem;
            border-radius: var(--radius-pill);
            background: rgba(0, 208, 148, 0.12);
            color: var(--mint-dark);
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        h1 {
            margin: 0;
            font-size: clamp(1.8rem, 4vw, 2.7rem);
            line-height: 1.05;
            letter-spacing: -0.04em;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            max-width: 65ch;
        }

        .top-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: var(--radius-pill);
            padding: 0.88rem 1.2rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn-primary {
            background: linear-gradient(135deg, var(--mint), var(--mint-dark));
            color: white;
            box-shadow: 0 14px 30px rgba(0, 208, 148, 0.22);
        }

        .btn-ghost {
            background: white;
            color: var(--ink);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
            margin: 1.4rem 0 1.5rem;
        }

        .stat {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(229, 231, 235, 0.9);
            box-shadow: var(--shadow);
            border-radius: var(--radius-lg);
            padding: 1rem 1.1rem;
        }

        .stat .label {
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.45rem;
        }

        .stat .value {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .panel {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(229, 231, 235, 0.95);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .toolbar {
            padding: 1rem;
            display: grid;
            grid-template-columns: 1.2fr 0.7fr 0.7fr auto;
            gap: 0.75rem;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(180deg, #fff, #fbfdff);
        }

        .toolbar input,
        .toolbar select,
        .form-grid input,
        .form-grid select,
        .form-grid textarea,
        .table-input,
        .table-select {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 0.85rem 0.95rem;
            font: inherit;
            background: #fff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .toolbar input:focus,
        .toolbar select:focus,
        .form-grid input:focus,
        .form-grid select:focus,
        .form-grid textarea:focus,
        .table-input:focus,
        .table-select:focus {
            border-color: rgba(0, 208, 148, 0.8);
            box-shadow: 0 0 0 4px rgba(0, 208, 148, 0.12);
        }

        .orders-shell {
            padding: 0.25rem 0 1rem;
        }

        .table-wrap {
            overflow: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        thead th {
            text-align: left;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            padding: 1rem;
            border-bottom: 1px solid var(--line);
            background: #FCFDFE;
        }

        tbody td {
            padding: 1rem;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: top;
            font-size: 0.92rem;
        }

        tbody tr:hover { background: #FBFEFF; }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.38rem 0.72rem;
            border-radius: var(--radius-pill);
            font-size: 0.72rem;
            font-weight: 800;
            background: var(--mint-soft);
            color: var(--mint-dark);
        }

        .pill.neutral { background: #EFF6FF; color: #1D4ED8; }

        .actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--line);
            background: white;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .icon-btn:hover { transform: translateY(-2px); background: var(--mint-soft); }

        .icon-btn.danger:hover { background: #FEF2F2; color: #B91C1C; }

        .empty-state {
            padding: 4rem 1.5rem;
            text-align: center;
            color: var(--muted);
        }

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(10px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal.active { display: flex; }

        .modal-card {
            width: min(1200px, 100%);
            max-height: 92vh;
            overflow: hidden;
            background: white;
            border-radius: 26px;
            box-shadow: 0 30px 70px rgba(2, 6, 23, 0.35);
            display: flex;
            flex-direction: column;
        }

        .modal-head {
            padding: 1.1rem 1.3rem;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            align-items: center;
            background: linear-gradient(180deg, #fff, #fbfeff);
        }

        .modal-title {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .modal-title strong {
            font-size: 1.1rem;
            letter-spacing: -0.03em;
        }

        .modal-body {
            padding: 1.2rem;
            overflow: auto;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 0.9rem;
        }

        .field { grid-column: span 6; display: flex; flex-direction: column; gap: 0.45rem; }
        .field.full { grid-column: span 12; }
        .field.third { grid-column: span 4; }
        .field.quarter { grid-column: span 3; }

        .field label {
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        .section {
            margin-top: 1rem;
            border: 1px solid var(--line);
            border-radius: 22px;
            overflow: hidden;
        }

        .section-head {
            padding: 0.9rem 1rem;
            background: #FBFDFF;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .section-head strong {
            font-size: 0.95rem;
            letter-spacing: -0.02em;
        }

        .section-body { padding: 1rem; }

        .line-table {
            min-width: 100%;
            border-collapse: collapse;
        }

        .line-table th,
        .line-table td {
            border-bottom: 1px solid #EEF2F7;
            padding: 0.65rem 0.5rem;
            vertical-align: top;
        }

        .line-table th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            text-align: left;
        }

        .line-actions {
            display: flex;
            gap: 0.35rem;
            justify-content: flex-end;
        }

        .mini-btn {
            border: none;
            border-radius: 12px;
            padding: 0.65rem 0.85rem;
            font-weight: 800;
            cursor: pointer;
        }

        .mini-btn.primary { background: var(--mint-soft); color: var(--mint-dark); }
        .mini-btn.soft { background: #F8FAFC; color: var(--ink); }
        .mini-btn.danger { background: #FEF2F2; color: #B91C1C; }

        .modal-actions {
            display: flex;
            justify-content: space-between;
            gap: 0.75rem;
            padding-top: 1rem;
            margin-top: 1rem;
            border-top: 1px solid var(--line);
            flex-wrap: wrap;
        }

        .modal-actions .group {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .preview-box {
            background: #F8FBFF;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 1rem;
            margin-top: 1rem;
        }

        .preview-box h3 {
            margin: 0 0 0.75rem;
            font-size: 1rem;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem;
        }

        .detail-card {
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 0.95rem 1rem;
            background: #FBFDFF;
        }

        .detail-card.full { grid-column: span 2; }

        .detail-label {
            display: block;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 800;
            color: var(--muted);
            margin-bottom: 0.3rem;
        }

        .detail-value {
            font-size: 0.95rem;
            color: var(--ink);
            white-space: pre-line;
            word-break: break-word;
        }

        .detail-table-wrap {
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 18px;
            margin-top: 1rem;
        }

        .detail-table-wrap table {
            min-width: 900px;
        }

.pdf-template {
    width: 197mm;
    min-height: 266mm;
    background: #fff;
    color: #111827;
    margin: 0 auto;
    padding: 2mm 2mm 3mm;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

.pdf-template * {
    box-sizing: border-box;
    word-break: break-word;
}

.pdf-top {
    display: grid;
    grid-template-columns: 1fr 66mm;
    gap: 2mm;
    align-items: start;
    margin-bottom: 2mm;
}

.pdf-logo-wrap img {
    width: 56mm;
    height: auto;
    display: block;
}

.pdf-company {
    font-size: 7pt;
    line-height: 1.25;
    padding-top: 1mm;
    text-align: left;
}

.pdf-title {
    margin: 0 0 2.2mm 0;
    font-size: 9.8pt;
    font-weight: 700;
    letter-spacing: 0.02em;
    text-transform: uppercase;
}

.pdf-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    margin-bottom: 1.2mm;
}

.pdf-table td,
.pdf-table th {
    border: 0.3mm solid #374151;
    padding: 0.8mm 0.9mm;
    font-size: 6.8pt;
    vertical-align: top;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.pdf-table th {
    font-size: 6.2pt;
    font-weight: 700;
    color: #374151;
    background: #f9fafb;
    text-align: left;
    white-space: normal;
}

.pdf-head-label {
    font-size: 6.2pt;
    font-weight: 700;
    color: #374151;
    text-transform: uppercase;
    margin-bottom: 1mm;
}

.pdf-value {
    font-size: 6.8pt;
    line-height: 1.2;
    white-space: pre-line;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.pdf-lines td {
    height: 4.4mm;
}

.pdf-comments-row td {
    height: 29mm;
}

.pdf-comments-block {
    font-size: 6.6pt;
    color: #b91c1c;
    line-height: 1.4;
    white-space: pre-line;
    margin-bottom: 2mm;
}

.pdf-comments-block strong {
    color: #b91c1c;
}

.pdf-confirm {
    font-size: 6.3pt;
    text-align: center;
    margin-top: 2mm;
    color: #1f2937;
}

.pdf-total-label {
    font-size: 6.6pt;
    font-weight: 600;
    text-transform: capitalize;
}

.pdf-total-value {
    text-align: right;
    font-size: 6.6pt;
    white-space: nowrap;
}

.pdf-table td:nth-child(2),
.pdf-table td:nth-child(4),
.pdf-table td:nth-child(5),
.pdf-table td:nth-child(6),
.pdf-table td:nth-child(7) {
    overflow-wrap: anywhere;
    word-break: break-word;
}

#pdfHost {
    position: fixed;
    left: -100000px;
    top: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: -1;
    width: 215.9mm;
    background: #fff;
}

.pdf-sign {
    margin-top: 5mm;
    text-align: center;
    font-size: 7.2pt;
}

.pdf-sign-name {
    margin-bottom: 2.8mm;
    font-weight: 600;
}

        .loader {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 4px solid rgba(0, 208, 148, 0.15);
            border-top-color: var(--mint);
            animation: spin 0.9s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        .hidden { display: none !important; }

        @media (max-width: 1024px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .toolbar { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 760px) {
            .stats { grid-template-columns: 1fr; }
            .toolbar { grid-template-columns: 1fr; }
            .field, .field.third, .field.quarter { grid-column: span 12; }
            .modal-card { max-height: 96vh; }
            .modal-head { align-items: flex-start; flex-direction: column; }
            .modal-actions { flex-direction: column; }
            .modal-actions .group, .top-actions { width: 100%; }
            .modal-actions .group .btn,
            .top-actions .btn,
            .modal-actions .group .mini-btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page">
    <div class="hero">
        <div class="hero-title">
            <span class="eyebrow"><i data-lucide="file-text"></i> Ventas</span>
            <h1>Ordenes de Compra</h1>
            <p class="subtitle">Captura el formato con la sesión activa, conserva el registro en la base de datos y genera el PDF con la misma estructura del documento físico.</p>
        </div>
        <div class="top-actions">
            <a class="btn btn-ghost" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/ventas"><i data-lucide="arrow-left"></i> Regresar a ventas</a>
            <button class="btn btn-primary" id="newOrderBtn"><i data-lucide="plus"></i> Nueva orden</button>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="label">Total registros</div>
            <div class="value" id="totalOrdersCount">0</div>
        </div>
        <div class="stat">
            <div class="label">Sesión activa</div>
            <div class="value" style="font-size:1rem; line-height:1.3;" id="activeUserName"><?= htmlspecialchars($sessionUserName, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="stat">
            <div class="label">Usuario</div>
            <div class="value" style="font-size:1rem;" id="activeUserId">#<?= (int)$sessionUserId ?></div>
        </div>
        <div class="stat">
            <div class="label">Folio actual</div>
            <div class="value" id="currentFolioHint">Se genera al guardar</div>
        </div>
    </div>

    <div class="panel">
        <div class="toolbar">
            <input type="search" id="filterSearch" placeholder="Buscar por folio, solicitante, para o referencia">
            <input type="date" id="filterFrom">
            <input type="date" id="filterTo">
            <button class="btn btn-ghost" id="clearFiltersBtn"><i data-lucide="refresh-cw"></i> Limpiar</button>
        </div>

        <div class="orders-shell">
            <div class="table-wrap" id="ordersContainer">
                <div style="padding: 4rem 1rem; text-align: center; color: var(--muted);">
                    <div class="loader"></div>
                    <p style="margin-top: 1rem; font-weight: 700;">Cargando ordenes de compra...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="orderModal" class="modal" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="modal-card">
        <div class="modal-head">
            <div class="modal-title">
                <div style="width:42px;height:42px;border-radius:14px;background:var(--mint-soft);color:var(--mint-dark);display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="clipboard-list"></i>
                </div>
                <div>
                    <strong id="orderModalTitle">Nueva orden de compra</strong>
                    <div style="font-size:0.82rem;color:var(--muted);">Formato editable con exportación a PDF</div>
                </div>
            </div>
            <button class="icon-btn" id="closeOrderModalBtn" type="button"><i data-lucide="x"></i></button>
        </div>

        <div class="modal-body">
            <form id="orderForm">
                <input type="hidden" id="orderId">
                <div class="form-grid">
                    <div class="field third">
                        <label for="folio">Orden de compra</label>
                        <input id="folio" type="text" placeholder="Se genera al guardar" readonly>
                    </div>
                    <div class="field third">
                        <label for="fecha_pedido">Fecha pedido</label>
                        <input id="fecha_pedido" type="date" required>
                    </div>
                    <div class="field third">
                        <label for="fecha_entrega">Fecha entrega</label>
                        <input id="fecha_entrega" type="date">
                    </div>

                    <div class="field third">
                        <label for="para_nombre">Para</label>
                        <input id="para_nombre" type="text" placeholder="Nombre del cliente o empresa" required>
                    </div>
                    <div class="field third">
                        <label for="para_referencia">Referencia</label>
                        <input id="para_referencia" type="text" placeholder="OC-01179">
                    </div>
                    <div class="field third">
                        <label for="solicitante">Solicitante</label>
                        <input id="solicitante" type="text" value="<?= htmlspecialchars($sessionUserName, ENT_QUOTES, 'UTF-8') ?>" required readonly aria-readonly="true" style="background:#F8FAFC; cursor:not-allowed;">
                    </div>

                    <div class="field full">
                        <label for="enviar_a">Enviar a</label>
                        <textarea id="enviar_a" rows="4" placeholder="Nombre, calle, número, colonia, ciudad, estado, CP"></textarea>
                    </div>

                    <div class="field third">
                        <label for="envio">Envío</label>
                        <input id="envio" type="text" placeholder="Recolección, paquetería, entrega local">
                    </div>
                    <div class="field third">
                        <label for="referencia">Referencia interna</label>
                        <input id="referencia" type="text" placeholder="OC 54 / C-001">
                    </div>
                    <div class="field third">
                        <label for="departamento">Departamento</label>
                        <input id="departamento" type="text" placeholder="Compras / Ventas">
                    </div>

                    <div class="field third">
                        <label for="terminos">Términos</label>
                        <select id="terminos">
                            <option value="Contado">Contado</option>
                            <option value="Crédito">Crédito</option>
                            <option value="Transferencia">Transferencia</option>
                            <option value="Otros">Otros</option>
                        </select>
                    </div>
                    <div class="field third">
                        <label for="iva">IVA (%)</label>
                        <input id="iva" type="number" min="0" step="0.01" value="0">
                    </div>
                    <div class="field third">
                        <label for="total">Total</label>
                        <input id="total" type="number" min="0" step="0.01" value="0">
                    </div>

                    <div class="field full">
                        <label for="comentarios">Comentarios / Observaciones</label>
                        <textarea id="comentarios" rows="4" placeholder="Notas técnicas, instrucciones o validaciones"></textarea>
                    </div>
                </div>

                <div class="section">
                    <div class="section-head">
                        <strong>Partidas de la orden</strong>
                        <button class="mini-btn primary" type="button" id="addLineBtn"><i data-lucide="plus"></i> Agregar renglón</button>
                    </div>
                    <div class="section-body">
                        <div class="table-wrap">
                            <table class="line-table" id="linesTable">
                                <thead>
                                    <tr>
                                        <th style="width: 12%;">Código</th>
                                        <th style="width: 10%;">Cantidad</th>
                                        <th style="width: 10%;">Unidad</th>
                                        <th>Descripción</th>
                                        <th style="width: 12%;">Precio sin IVA</th>
                                        <th style="width: 12%;">Total</th>
                                        <th style="width: 10%; text-align:right;">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="linesBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="preview-box">
                    <h3>Vista previa rápida</h3>
                    <div id="previewSummary" style="color:var(--muted); font-size:0.92rem; line-height:1.5;">Completa la orden para ver un resumen.</div>
                </div>

                <div class="modal-actions">
                    <div class="group">
                        <button class="btn btn-ghost" type="button" id="cancelOrderBtn">Cancelar</button>
                        <button class="btn btn-ghost" type="button" id="generatePdfOnlyBtn"><i data-lucide="file-text"></i> PDF sin guardar</button>
                    </div>
                    <div class="group">
                        <button class="btn btn-primary" type="submit" id="saveOrderBtn"><i data-lucide="save"></i> Guardar y generar PDF</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="orderDetailModal" class="modal" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="modal-card">
        <div class="modal-head">
            <div class="modal-title">
                <div style="width:42px;height:42px;border-radius:14px;background:var(--mint-soft);color:var(--mint-dark);display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="scan-search"></i>
                </div>
                <div>
                    <strong id="orderDetailTitle">Detalle de orden</strong>
                    <div style="font-size:0.82rem;color:var(--muted);">Vista de solo lectura</div>
                </div>
            </div>
            <button class="icon-btn" id="closeOrderDetailModalBtn" type="button"><i data-lucide="x"></i></button>
        </div>

        <div class="modal-body">
            <div id="orderDetailContent"></div>
            <div class="modal-actions">
                <div class="group">
                    <button class="btn btn-ghost" type="button" id="detailPdfBtn"><i data-lucide="file-text"></i> PDF</button>
                </div>
                <div class="group">
                    <button class="btn btn-ghost" type="button" id="detailEditBtn"><i data-lucide="pencil"></i> Editar</button>
                    <button class="btn btn-primary" type="button" id="closeOrderDetailBtn">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="pdfHost"></div>

<script>
    const APP_BASE_PATH = <?= json_encode($basePath); ?>;
    const SESSION_USER_ID = <?= (int)$sessionUserId; ?>;
    const SESSION_USER_NAME = <?= json_encode($sessionUserName); ?>;
    const API_BASE = `${APP_BASE_PATH}/app/models/api`;
    const ORDERS_ENDPOINTS = {
        list: `${API_BASE}/orden-compra-list.php`,
        get: `${API_BASE}/orden-compra-get.php`,
        save: `${API_BASE}/orden-compra-save.php`,
        nextFolio: `${API_BASE}/orden-compra-next-folio.php`,
        delete: `${API_BASE}/orden-compra-delete.php`
    };

    const ordersContainer = document.getElementById('ordersContainer');
    const orderModal = document.getElementById('orderModal');
    const orderDetailModal = document.getElementById('orderDetailModal');
    const orderForm = document.getElementById('orderForm');
    const orderModalTitle = document.getElementById('orderModalTitle');
    const orderDetailTitle = document.getElementById('orderDetailTitle');
    const orderDetailContent = document.getElementById('orderDetailContent');
    const totalOrdersCount = document.getElementById('totalOrdersCount');
    const currentFolioHint = document.getElementById('currentFolioHint');
    const filterSearch = document.getElementById('filterSearch');
    const filterFrom = document.getElementById('filterFrom');
    const filterTo = document.getElementById('filterTo');
    const previewSummary = document.getElementById('previewSummary');
    const linesBody = document.getElementById('linesBody');
    const pdfHost = document.getElementById('pdfHost');
    const saveOrderBtn = document.getElementById('saveOrderBtn');

    let orders = [];
    let activeOrderId = null;
    let lastOrderModalTrigger = null;
    let lastDetailModalTrigger = null;
    let lastViewedOrder = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatCurrency(value) {
        const number = Number(value || 0);
        return number.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
    }

    function formatDate(value) {
        if (!value) return 'N/D';
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return value;
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }

    function defaultLine(line = {}) {
        return {
            code: line.code || '',
            quantity: line.quantity || '',
            unit: line.unit || 'PZA',
            description: line.description || '',
            price: line.price || '',
            total: line.total || ''
        };
    }

    function renderLineRow(line = {}) {
        const current = defaultLine(line);
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input class="table-input line-code" type="text" value="${escapeHtml(current.code)}" placeholder="Código"></td>
            <td><input class="table-input line-quantity" type="number" min="0" step="0.01" value="${escapeHtml(current.quantity)}" placeholder="0"></td>
            <td><input class="table-input line-unit" type="text" value="${escapeHtml(current.unit)}" placeholder="PZA"></td>
            <td><input class="table-input line-description" type="text" value="${escapeHtml(current.description)}" placeholder="Descripción"></td>
            <td><input class="table-input line-price" type="number" min="0" step="0.01" value="${escapeHtml(current.price)}" placeholder="0.00"></td>
            <td><input class="table-input line-total" type="number" min="0" step="0.01" value="${escapeHtml(current.total)}" placeholder="0.00"></td>
            <td>
                <div class="line-actions">
                    <button type="button" class="icon-btn remove-line-btn" title="Eliminar renglón"><i data-lucide="trash-2"></i></button>
                </div>
            </td>
        `;
        return tr;
    }

    function addLine(line = {}) {
        linesBody.appendChild(renderLineRow(line));
        bindLineRowEvents(linesBody.lastElementChild);
        lucide.createIcons();
        updateSummaryPreview();
    }

    function bindLineRowEvents(row) {
        if (!row) return;
        const priceInput = row.querySelector('.line-price');
        const quantityInput = row.querySelector('.line-quantity');
        const totalInput = row.querySelector('.line-total');
        const removeBtn = row.querySelector('.remove-line-btn');

        const syncTotal = () => {
            const quantity = Number(quantityInput.value || 0);
            const price = Number(priceInput.value || 0);
            if (quantity > 0 && price > 0) {
                totalInput.value = (quantity * price).toFixed(2);
            }
            updateSummaryPreview();
        };

        quantityInput.addEventListener('input', syncTotal);
        priceInput.addEventListener('input', syncTotal);
        totalInput.addEventListener('input', updateSummaryPreview);
        row.querySelector('.line-description').addEventListener('input', updateSummaryPreview);
        row.querySelector('.line-code').addEventListener('input', updateSummaryPreview);
        row.querySelector('.line-unit').addEventListener('input', updateSummaryPreview);

        removeBtn.addEventListener('click', () => {
            if (linesBody.querySelectorAll('tr').length === 1) {
                row.querySelectorAll('input').forEach(input => input.value = '');
                row.querySelector('.line-unit').value = 'PZA';
                updateSummaryPreview();
                return;
            }
            row.remove();
            updateSummaryPreview();
        });
    }

    function collectItems() {
        const rows = Array.from(linesBody.querySelectorAll('tr'));
        return rows.map((row) => {
            const code = row.querySelector('.line-code').value.trim();
            const quantity = Number(row.querySelector('.line-quantity').value || 0);
            const unit = row.querySelector('.line-unit').value.trim();
            const description = row.querySelector('.line-description').value.trim();
            const price = Number(row.querySelector('.line-price').value || 0);
            const totalInput = row.querySelector('.line-total').value;
            const total = totalInput !== '' ? Number(totalInput || 0) : Number((quantity * price).toFixed(2));
            return { code, quantity, unit, description, price, total };
        }).filter(item => item.description !== '' && Number(item.quantity) > 0);
    }

    function calculateSubtotal(items) {
        return items.reduce((sum, item) => sum + Number(item.total || 0), 0);
    }

    function calculateIvaAmount(subtotal, ivaRate) {
        const rate = Number(ivaRate || 0);
        return Number((Number(subtotal || 0) * rate / 100).toFixed(2));
    }

    function formatPercent(value) {
        const number = Number(value || 0);
        return Number.isFinite(number) ? number.toFixed(2).replace(/\.00$/, '') : '0';
    }

    function updateSummaryPreview() {
        const items = collectItems();
        const subtotal = calculateSubtotal(items);
        const ivaRate = Number(document.getElementById('iva').value || 0);
        const ivaAmount = calculateIvaAmount(subtotal, ivaRate);
        const totalValue = Number((subtotal + ivaAmount).toFixed(2));
        document.getElementById('total').value = totalValue.toFixed(2);
        const folioValue = document.getElementById('folio').value.trim();

        const topLine = document.getElementById('para_nombre').value.trim() || 'Sin capturar';
        const userLine = document.getElementById('solicitante').value.trim() || SESSION_USER_NAME;
        const dateLine = document.getElementById('fecha_pedido').value || 'Sin fecha';

        previewSummary.innerHTML = `
            <strong>Orden:</strong> ${escapeHtml(folioValue || 'Se genera al guardar')}<br>
            <strong>Para:</strong> ${escapeHtml(topLine)}<br>
            <strong>Solicitante:</strong> ${escapeHtml(userLine)}<br>
            <strong>Fecha:</strong> ${escapeHtml(dateLine)}<br>
            <strong>Partidas:</strong> ${items.length}<br>
            <strong>Subtotal estimado:</strong> ${escapeHtml(formatCurrency(subtotal))}
            <br><strong>IVA (${escapeHtml(formatPercent(ivaRate))}%):</strong> ${escapeHtml(formatCurrency(ivaAmount))}
            <br><strong>Total estimado:</strong> ${escapeHtml(formatCurrency(totalValue))}
        `;
        currentFolioHint.textContent = folioValue || 'Se genera al guardar';
    }

    function setTodayDefaults() {
        const today = new Date();
        const iso = today.toISOString().slice(0, 10);
        document.getElementById('fecha_pedido').value = iso;
        document.getElementById('fecha_entrega').value = iso;
        document.getElementById('solicitante').value = SESSION_USER_NAME;
    }

    function resetForm(order = null) {
        orderForm.reset();
        linesBody.innerHTML = '';
        setTodayDefaults();
        document.getElementById('folio').value = '';
        document.getElementById('orderId').value = '';
        activeOrderId = null;

        if (order) {
            activeOrderId = Number(order.id || 0) || null;
            document.getElementById('orderId').value = activeOrderId || '';
            document.getElementById('folio').value = order.folio || 'OC-0001';
            document.getElementById('para_nombre').value = order.para_nombre || '';
            document.getElementById('para_referencia').value = order.para_referencia || '';
            document.getElementById('enviar_a').value = order.enviar_a || '';
            document.getElementById('fecha_pedido').value = order.fecha_pedido || '';
            document.getElementById('solicitante').value = order.solicitante || SESSION_USER_NAME;
            document.getElementById('fecha_entrega').value = order.fecha_entrega || '';
            document.getElementById('envio').value = order.envio || '';
            document.getElementById('referencia').value = order.referencia || '';
            document.getElementById('departamento').value = order.departamento || '';
            document.getElementById('terminos').value = order.terminos || 'Contado';
            document.getElementById('comentarios').value = order.comentarios || '';
            const items = Array.isArray(order.items) && order.items.length ? order.items : [defaultLine({ unit: 'PZA' })];
            const subtotal = calculateSubtotal(items);
            const ivaRate = subtotal > 0 ? (Number(order.iva || 0) * 100 / subtotal) : 0;
            document.getElementById('iva').value = formatPercent(ivaRate);
            document.getElementById('total').value = Number(order.total || subtotal + Number(order.iva || 0)).toFixed(2);

            items.forEach(item => addLine(item));
            orderModalTitle.textContent = `Editar ${order.folio || 'orden'}`;
        } else {
            document.getElementById('terminos').value = 'Contado';
            document.getElementById('iva').value = '0';
            document.getElementById('total').value = '0';
            document.getElementById('folio').value = 'Generando...';
            addLine(defaultLine({ unit: 'PZA' }));
            orderModalTitle.textContent = 'Nueva orden de compra';
            loadNextFolio();
        }

        updateSummaryPreview();
        lucide.createIcons();
    }

    async function loadNextFolio() {
        try {
            const response = await fetch(ORDERS_ENDPOINTS.nextFolio, { credentials: 'same-origin' });
            const payload = await response.json();
            if (!response.ok || !payload.ok) {
                throw new Error(payload.error || 'No se pudo obtener folio');
            }
            document.getElementById('folio').value = String(payload.folio || '').trim();
            updateSummaryPreview();
        } catch (error) {
            document.getElementById('folio').value = '';
            updateSummaryPreview();
        }
    }

    function openModal(order = null, trigger = null) {
        lastOrderModalTrigger = trigger || document.activeElement || null;
        resetForm(order);
        orderModal.classList.add('active');
        orderModal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        const focusedElement = document.activeElement;
        if (focusedElement && orderModal.contains(focusedElement)) {
            focusedElement.blur();
        }
        orderModal.classList.remove('active');
        orderModal.setAttribute('aria-hidden', 'true');
        if (lastOrderModalTrigger && typeof lastOrderModalTrigger.focus === 'function') {
            setTimeout(() => lastOrderModalTrigger.focus(), 0);
        }
    }

    function matchesFilters(order) {
        const search = filterSearch.value.trim().toLowerCase();
        const from = filterFrom.value;
        const to = filterTo.value;
        const orderDate = order.fecha_pedido || order.created_at || '';

        if (search) {
            const haystack = [order.folio, order.para_nombre, order.para_referencia, order.referencia, order.solicitante, order.departamento]
                .filter(Boolean)
                .join(' ')
                .toLowerCase();
            if (!haystack.includes(search)) {
                return false;
            }
        }

        if (from && orderDate && orderDate < from) return false;
        if (to && orderDate && orderDate > to) return false;
        return true;
    }

    function renderOrders() {
        const filtered = orders.filter(matchesFilters);
        totalOrdersCount.textContent = orders.length;

        if (!filtered.length) {
            ordersContainer.innerHTML = `
                <div class="empty-state">
                    <i data-lucide="clipboard-list" style="width:42px;height:42px;margin-bottom:0.8rem;"></i>
                    <h3 style="margin:0 0 0.3rem;">Sin ordenes registradas</h3>
                    <p style="margin:0;">Crea la primera orden de compra para empezar a capturar formatos.</p>
                </div>
            `;
            lucide.createIcons();
            return;
        }

        const rows = filtered.map(order => {
            return `
                <tr class="order-row" style="cursor:pointer;" onclick="viewOrder(${Number(order.id)}, event)">
                    <td><strong>${escapeHtml(order.folio || '')}</strong><br><span style="color:var(--muted);font-size:0.8rem;">${formatDate(order.created_at)}</span></td>
                    <td>
                        <strong>${escapeHtml(order.para_nombre || '')}</strong><br>
                        <span style="color:var(--muted);font-size:0.8rem;">${escapeHtml(order.para_referencia || '')}</span>
                    </td>
                    <td style="white-space:pre-line;max-width:260px;">${escapeHtml(order.enviar_a || '')}</td>
                    <td>${escapeHtml(order.solicitante || '')}<br><span class="pill neutral">${escapeHtml(order.departamento || 'Sin departamento')}</span></td>
                    <td>
                        <strong>${formatCurrency(order.total || 0)}</strong><br>
                        <span style="color:var(--muted);font-size:0.8rem;">IVA: ${formatCurrency(order.iva || 0)}</span>
                    </td>
                    <td>
                        <div class="actions">
                            <button class="icon-btn" type="button" onclick="event.stopPropagation(); editOrder(${Number(order.id)})" title="Editar"><i data-lucide="pencil"></i></button>
                            <button class="icon-btn" type="button" onclick="event.stopPropagation(); downloadSavedPdf(${Number(order.id)})" title="PDF"><i data-lucide="file-text"></i></button>
                            <button class="icon-btn danger" type="button" onclick="event.stopPropagation(); deleteOrder(${Number(order.id)})" title="Eliminar"><i data-lucide="trash-2"></i></button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        ordersContainer.innerHTML = `
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Para</th>
                            <th>Enviar a</th>
                            <th>Solicitante</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
        `;
        lucide.createIcons();
    }

    async function loadOrders() {
        try {
            const response = await fetch(ORDERS_ENDPOINTS.list, { credentials: 'same-origin' });
            const payload = await response.json();
            if (!response.ok || !payload.ok) {
                throw new Error(payload.error || 'No se pudieron cargar las ordenes');
            }

            orders = Array.isArray(payload.orders) ? payload.orders : [];
            renderOrders();
        } catch (error) {
            ordersContainer.innerHTML = `
                <div class="empty-state">
                    <h3 style="margin:0 0 0.3rem;color:#B91C1C;">No se pudieron cargar los registros</h3>
                    <p style="margin:0;">${escapeHtml(error.message)}</p>
                </div>
            `;
        }
    }

    async function editOrder(id) {
        try {
            const response = await fetch(`${ORDERS_ENDPOINTS.get}?id=${id}`, { credentials: 'same-origin' });
            const payload = await response.json();
            if (!response.ok || !payload.ok) {
                throw new Error(payload.error || 'No se pudo obtener la orden');
            }
            openModal(payload.order);
        } catch (error) {
            alert(error.message);
        }
    }

    function openDetailModal(order, trigger = null) {
        lastDetailModalTrigger = trigger || document.activeElement || null;
        lastViewedOrder = order;
        orderDetailTitle.textContent = `Detalle ${order.folio || 'orden'}`;

        const items = Array.isArray(order.items) ? order.items : [];
        const subtotal = items.reduce((sum, item) => sum + Number(item.total || 0), 0);
        const iva = Number(order.iva || 0);
        const total = Number(order.total || subtotal + iva);

        orderDetailContent.innerHTML = `
            <div class="detail-grid">
                <div class="detail-card">
                    <span class="detail-label">Orden de compra</span>
                    <div class="detail-value">${escapeHtml(order.folio || '')}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Fecha pedido</span>
                    <div class="detail-value">${escapeHtml(formatDate(order.fecha_pedido))}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Fecha entrega</span>
                    <div class="detail-value">${escapeHtml(formatDate(order.fecha_entrega))}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Solicitante</span>
                    <div class="detail-value">${escapeHtml(order.solicitante || '')}</div>
                </div>
                <div class="detail-card full">
                    <span class="detail-label">Para</span>
                    <div class="detail-value">${escapeHtml(order.para_nombre || '')}${order.para_referencia ? `<br>${escapeHtml(order.para_referencia)}` : ''}</div>
                </div>
                <div class="detail-card full">
                    <span class="detail-label">Enviar a</span>
                    <div class="detail-value">${escapeHtml(order.enviar_a || '')}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Envío</span>
                    <div class="detail-value">${escapeHtml(order.envio || '')}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Departamento</span>
                    <div class="detail-value">${escapeHtml(order.departamento || '')}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Referencia</span>
                    <div class="detail-value">${escapeHtml(order.referencia || '')}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Términos</span>
                    <div class="detail-value">${escapeHtml(order.terminos || '')}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Capturó</span>
                    <div class="detail-value">${escapeHtml(order.created_by_name || SESSION_USER_NAME)}</div>
                </div>
                <div class="detail-card">
                    <span class="detail-label">Captura</span>
                    <div class="detail-value">${escapeHtml(formatDate(order.created_at))}</div>
                </div>
                <div class="detail-card full">
                    <span class="detail-label">Comentarios</span>
                    <div class="detail-value">${escapeHtml(order.comentarios || 'Sin comentarios')}</div>
                </div>
            </div>

            <div class="detail-table-wrap">
                <table class="pdf-lines">
                    <thead>
                        <tr>
                            <th style="width:10%;">Código</th>
                            <th style="width:10%;">Cantidad</th>
                            <th style="width:10%;">Unidad</th>
                            <th>Descripción</th>
                            <th style="width:15%;">Precio sin IVA</th>
                            <th style="width:15%;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${items.map((item) => `
                            <tr>
                                <td>${escapeHtml(item.code || '')}</td>
                                <td style="text-align:right;">${escapeHtml(item.quantity ?? '')}</td>
                                <td>${escapeHtml(item.unit || '')}</td>
                                <td>${escapeHtml(item.description || '')}</td>
                                <td style="text-align:right;">${escapeHtml(formatCurrency(item.price || 0))}</td>
                                <td style="text-align:right;">${escapeHtml(formatCurrency(item.total || 0))}</td>
                            </tr>
                        `).join('') || '<tr><td colspan="6" style="text-align:center;">Sin partidas capturadas</td></tr>'}
                    </tbody>
                </table>
            </div>

            <div class="preview-box" style="margin-top:1rem;">
                <strong>Totales</strong><br>
                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0.75rem;margin-top:0.8rem;">
                    <div><span class="detail-label">Subtotal</span><div class="detail-value">${escapeHtml(formatCurrency(subtotal))}</div></div>
                    <div><span class="detail-label">IVA</span><div class="detail-value">${escapeHtml(formatCurrency(iva))}</div></div>
                    <div><span class="detail-label">Total</span><div class="detail-value">${escapeHtml(formatCurrency(total))}</div></div>
                </div>
            </div>
        `;

        document.getElementById('detailPdfBtn').onclick = () => downloadPdfFromOrder(order);
        document.getElementById('detailEditBtn').onclick = () => {
            closeDetailModal();
            openModal(order, lastDetailModalTrigger);
        };

        orderDetailModal.classList.add('active');
        orderDetailModal.setAttribute('aria-hidden', 'false');
    }

    function closeDetailModal() {
        const focusedElement = document.activeElement;
        if (focusedElement && orderDetailModal.contains(focusedElement)) {
            focusedElement.blur();
        }
        orderDetailModal.classList.remove('active');
        orderDetailModal.setAttribute('aria-hidden', 'true');
        if (lastDetailModalTrigger && typeof lastDetailModalTrigger.focus === 'function') {
            setTimeout(() => lastDetailModalTrigger.focus(), 0);
        }
    }

    async function viewOrder(id, event = null) {
        try {
            const response = await fetch(`${ORDERS_ENDPOINTS.get}?id=${id}`, { credentials: 'same-origin' });
            const payload = await response.json();
            if (!response.ok || !payload.ok) {
                throw new Error(payload.error || 'No se pudo obtener la orden');
            }
            openDetailModal(payload.order, event?.currentTarget || event?.target || document.activeElement);
        } catch (error) {
            alert(error.message);
        }
    }

    async function deleteOrder(id) {
        if (!confirm('¿Eliminar esta orden de compra?')) return;
        try {
            const response = await fetch(ORDERS_ENDPOINTS.delete, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify({ id })
            });
            const payload = await response.json();
            if (!response.ok || !payload.ok) {
                throw new Error(payload.error || 'No se pudo eliminar');
            }
            await loadOrders();
        } catch (error) {
            alert(error.message);
        }
    }

function buildPdfTemplate(order) {
    const items = Array.isArray(order.items) ? order.items : [];
    const subtotal = items.reduce((sum, item) => sum + Number(item.total || 0), 0);
    const iva = Number(order.iva || 0);
    const total = Number(order.total || subtotal + iva);
    const comments = String(order.comentarios || '').trim();
    const defaultComments = [
        '- VCI AL 3 % DE CADA 100 KG DE RESINA',
        '- LA BOLSA POR UNIDAD DEBE PESAR 399 GRAMOS',
        '- LAS MEDIDAS ESTAN EN CENTIMETROS Y DEBEN IR POR PIEZA LOS PAQUETES.',
        '- LA BOLSA DEBE IR BIEN CALIBRADA +- 10 % CALIBRE Y +-1 CM'
    ].join('\n');
    const commentsBlock = comments !== '' ? comments : defaultComments;
    const supplierAddress = order.enviar_a || '';

    const companyFiscal = [
        'Oscar Alberto Sanchez Cruz',
        'SACO950904EN8',
        'Domicilio fiscal',
        'Av. Vanguardia rev.',
        'no. 14302',
        'Col.: S.N.T.E               C.P 72499',
        'Puebla, Pue.'
    ].join('\n');

    const paddedItems = [...items];
    while (paddedItems.length < 10) {
        paddedItems.push({ code: '', quantity: '', unit: '', description: '', price: '', total: '' });
    }

    const folioDisplay = (order.folio || '').replace('OC-', 'OC ');

    return `
        <div class="pdf-template">

            <!-- ENCABEZADO: Logo + Datos fiscales -->
            <div class="pdf-top">
                <div class="pdf-logo-wrap">
                    <img src="${APP_BASE_PATH}assets/img/logos/plasticos_universales.png" alt="Plásticos Universales">
                </div>
                <div class="pdf-company" style="white-space:pre-line;">${escapeHtml(companyFiscal)}</div>
            </div>

            <!-- TÍTULO -->
            <div class="pdf-title">ORDEN DE COMPRA: &nbsp; ${escapeHtml(folioDisplay)}</div>

            <!-- PARA / ENVIAR A -->
            <table class="pdf-table">
                <colgroup>
                    <col style="width:30%;">
                    <col style="width:30%;">
                </colgroup>
                <tr>
                    <td style="height:22mm;">
                        <div class="pdf-head-label">PARA:</div>
                        <div class="pdf-value">${escapeHtml(order.para_nombre || '')}</div>
                        ${order.para_referencia ? `<div class="pdf-value" style="margin-top:1mm;">${escapeHtml(order.para_referencia)}</div>` : ''}
                    </td>
                    <td style="height:22mm;">
                        <div class="pdf-head-label">ENVIAR A:</div>
                        <div class="pdf-value">${escapeHtml(supplierAddress)}</div>
                    </td>
                </tr>
            </table>

            <!-- DATOS DE LA ORDEN -->
            <table class="pdf-table">
                <colgroup>
                    <col style="width:10%;">
                    <col style="width:12%;">
                    <col style="width:10%;">
                    <col style="width:9%;">
                    <col style="width:10%;">
                    <col style="width:15%;">
                    <col style="width:15%;">
                </colgroup>
                <thead>
                    <tr>
                        <th>Fecha pedido</th>
                        <th>Solicitante</th>
                        <th>Fecha de entrega</th>
                        <th>Envío</th>
                        <th>Referencia</th>
                        <th>Departamento</th>
                        <th>Términos</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>${escapeHtml(formatDate(order.fecha_pedido))}</td>
                        <td>${escapeHtml(order.solicitante || '')}</td>
                        <td>${escapeHtml(formatDate(order.fecha_entrega))}</td>
                        <td>${escapeHtml(order.envio || '')}</td>
                        <td>${escapeHtml(order.referencia || '')}</td>
                        <td>${escapeHtml(order.departamento || '')}</td>
                        <td>${escapeHtml(order.terminos || '')}</td>
                    </tr>
                </tbody>
            </table>

            <!-- PARTIDAS -->
            <table class="pdf-table pdf-lines">
                <colgroup>
                    <col style="width:9%;">
                    <col style="width:9%;">
                    <col style="width:7%;">
                    <col style="width:10%;">
                    <col style="width:10%;">
                    <col style="width:10%;">
                </colgroup>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cantidad</th>
                        <th>Unidad</th>
                        <th>Descripción</th>
                        <th>Precio sin iva</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    ${paddedItems.map((item) => {
                        const hasValues = Number(item.quantity || 0) > 0 || Number(item.price || 0) > 0 || Number(item.total || 0) > 0;
                        return `
                            <tr>
                                <td>${escapeHtml(item.code || '')}</td>
                                <td style="text-align:right;">${escapeHtml(String(item.quantity ?? ''))}</td>
                                <td>${escapeHtml(item.unit || '')}</td>
                                <td>${escapeHtml(item.description || '')}</td>
                                <td style="text-align:right;">${hasValues ? escapeHtml(formatCurrency(item.price || 0)) : ''}</td>
                                <td style="text-align:right;">${hasValues ? escapeHtml(formatCurrency(item.total || 0)) : '$   -'}</td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>

            <!-- COMENTARIOS + TOTALES -->
            <table class="pdf-table">
                <colgroup>
                    <col style="width:60%;">
                    <col style="width:20%;">
                    <col style="width:20%;">
                </colgroup>
                <tr class="pdf-comments-row">
                    <td rowspan="3">
                        <div class="pdf-comments-block"><strong>Comentarios:</strong>
${escapeHtml(commentsBlock)}</div>
                        <div class="pdf-confirm">Favor de confirmar orden de compra al correo plasticos.universales@hotmail.com</div>
                    </td>
                    <td class="pdf-total-label">Subtotal</td>
                    <td class="pdf-total-value">${subtotal > 0 ? escapeHtml(formatCurrency(subtotal)) : '$   -'}</td>
                </tr>
                <tr>
                    <td class="pdf-total-label">Iva</td>
                    <td class="pdf-total-value">${iva > 0 ? escapeHtml(formatCurrency(iva)) : '$   -'}</td>
                </tr>
                <tr>
                    <td class="pdf-total-label">Total</td>
                    <td class="pdf-total-value">${total > 0 ? escapeHtml(formatCurrency(total)) : '$   -'}</td>
                </tr>
            </table>

            <!-- FIRMA -->
            <div class="pdf-sign">
                <div class="pdf-sign-name">${escapeHtml(order.created_by_name || SESSION_USER_NAME)}</div>
                <div>Autoriza</div>
            </div>

        </div>
    `;
}

    async function imageUrlToDataUrl(url) {
    try {
        const response = await fetch(url, { credentials: 'same-origin' });
        if (!response.ok) return null;
        const contentType = String(response.headers.get('content-type') || '').toLowerCase();
        // pdfmake browser only supports PNG/JPEG dataURL image payloads reliably.
        if (!contentType.includes('image/png') && !contentType.includes('image/jpeg') && !contentType.includes('image/jpg')) {
            return null;
        }
        const blob = await response.blob();
        return await new Promise((resolve) => {
            const reader = new FileReader();
            reader.onloadend = () => {
                const dataUrl = String(reader.result || '');
                const valid = dataUrl.startsWith('data:image/png') || dataUrl.startsWith('data:image/jpeg');
                resolve(valid ? dataUrl : null);
            };
            reader.onerror = () => resolve(null);
            reader.readAsDataURL(blob);
        });
    } catch (error) {
        return null;
    }
}

    async function loadLogoDataUrl() {
    const candidates = [
        `${APP_BASE_PATH}/assets/img/logos/plasticos_universales.png`,
        `${APP_BASE_PATH}/assets/img/logos/logo_plasticos_universales.png`,
        `${APP_BASE_PATH}/assets/img/logos/plasticos.jpg`
    ];

    for (const path of candidates) {
        const dataUrl = await imageUrlToDataUrl(path);
        if (dataUrl) return dataUrl;
    }
    return null;
}

    function breakLongToken(token, maxLen) {
    if (token.length <= maxLen) return token;
    const parts = [];
    for (let i = 0; i < token.length; i += maxLen) {
        parts.push(token.slice(i, i + maxLen));
    }
    return parts.join('\n');
}

    function wrapCellText(value, maxLen = 24) {
    const text = String(value ?? '').replace(/\r/g, '');
    return text
        .split('\n')
        .map((line) => line.split(' ').map((token) => breakLongToken(token, maxLen)).join(' '))
        .join('\n');
}

    function buildPdfDefinition(order, logoDataUrl = null) {
    const items = Array.isArray(order.items) ? order.items : [];
    const subtotal = items.reduce((sum, item) => sum + Number(item.total || 0), 0);
    const iva = Number(order.iva || 0);
    const total = Number(order.total || subtotal + iva);
    const folioDisplay = (order.folio || '').replace('OC-', 'OC ');
    const comments = String(order.comentarios || '').trim();
    const defaultComments = [
        '- VCI AL 3 % DE CADA 100 KG DE RESINA',
        '- LA BOLSA POR UNIDAD DEBE PESAR 399 GRAMOS',
        '- LAS MEDIDAS ESTAN EN CENTIMETROS Y DEBEN IR POR PIEZA LOS PAQUETES.',
        '- LA BOLSA DEBE IR BIEN CALIBRADA +- 10 % CALIBRE Y +-1 CM'
    ].join('\n');
    const commentsBlock = wrapCellText(comments !== '' ? comments : defaultComments, 54);

    const companyFiscal = [
        'Oscar Alberto Sanchez Cruz',
        'SACO950904EN8',
        'Domicilio fiscal',
        'Av. Vanguardia rev.',
        'no. 14302',
        'Col.: S.N.T.E C.P 72499',
        'Puebla, Pue.'
    ].join('\n');

    const paddedItems = [...items];
    while (paddedItems.length < 12) {
        paddedItems.push({ code: '', quantity: '', unit: '', description: '', price: '', total: '' });
    }

    const headerTopColumns = {
        columns: [
            logoDataUrl
                ? { width: 252, stack: [{ image: logoDataUrl, fit: [212, 100], margin: [0, 0, 0, 0] }] }
                : { width: 252, text: 'PLASTICOS UNIVERSALES', bold: true, fontSize: 13, margin: [0, 14, 0, 0] },
            { width: '*', text: companyFiscal, alignment: 'left', fontSize: 8.8, lineHeight: 1.16, margin: [8, 2, 0, 0] }
        ],
        columnGap: 6,
        margin: [0, 0, 0, 10]
    };

    const tableLayout = {
        hLineWidth: () => 0.4,
        vLineWidth: () => 0.4,
        hLineColor: () => '#374151',
        vLineColor: () => '#374151',
        paddingLeft: () => 1.5,
        paddingRight: () => 1.5,
        paddingTop: () => 1.2,
        paddingBottom: () => 1.2
    };

    const orderMetaTable = {
        table: {
            widths: [68, 94, 80, 54, 66, 101, 101],
            body: [
                ['Fecha pedido', 'Solicitante', 'Fecha de entrega', 'Envío', 'Referencia', 'Departamento', 'Términos'],
                [
                    formatDate(order.fecha_pedido),
                    wrapCellText(order.solicitante || '', 20),
                    formatDate(order.fecha_entrega),
                    wrapCellText(order.envio || '', 14),
                    wrapCellText(order.referencia || '', 16),
                    wrapCellText(order.departamento || '', 18),
                    wrapCellText(order.terminos || '', 18)
                ]
            ]
        },
        layout: tableLayout,
        margin: [0, 0, 0, 9]
    };

    const linesBody = [
        ['Código', 'Cantidad', 'Unidad', 'Descripción', 'Precio sin iva', 'Total']
    ];
    paddedItems.forEach((item) => {
        const hasValues = Number(item.quantity || 0) > 0 || Number(item.price || 0) > 0 || Number(item.total || 0) > 0;
        linesBody.push([
            wrapCellText(item.code || '', 10),
            String(item.quantity ?? ''),
            wrapCellText(item.unit || '', 8),
            wrapCellText(item.description || '', 42),
            hasValues ? formatCurrency(item.price || 0) : '',
            hasValues ? formatCurrency(item.total || 0) : '$   -'
        ]);
    });

    const linesTable = {
        table: {
            widths: [50, 50, 42, 208, 110, 110],
            body: linesBody
        },
        layout: tableLayout,
        heights: (rowIndex) => (rowIndex === 0 ? 16 : 20),
        margin: [0, 0, 0, 9]
    };

    const commentsAndTotals = {
        table: {
            widths: [390, 101, 101],
            body: [
                [
                    {
                        text: [
                            { text: 'Comentarios:\n', bold: true },
                            { text: commentsBlock },
                            { text: `\n\n${wrapCellText('Favor de confirmar orden de compra al correo plasticos.universales@hotmail.com', 68)}`, color: '#1f2937' }
                        ],
                        color: '#b91c1c',
                        rowSpan: 3,
                        fontSize: 7.8,
                        lineHeight: 1.18
                    },
                    { text: 'Subtotal', fontSize: 7.8 },
                    { text: subtotal > 0 ? formatCurrency(subtotal) : '$   -', alignment: 'right', fontSize: 7.8 }
                ],
                [
                    {},
                    { text: 'Iva', fontSize: 7.8 },
                    { text: iva > 0 ? formatCurrency(iva) : '$   -', alignment: 'right', fontSize: 7.8 }
                ],
                [
                    {},
                    { text: 'Total', fontSize: 7.8 },
                    { text: total > 0 ? formatCurrency(total) : '$   -', alignment: 'right', fontSize: 7.8 }
                ]
            ]
        },
        layout: tableLayout,
        heights: (rowIndex) => {
            if (rowIndex === 0) return 66;
            return 20;
        },
        margin: [0, 0, 0, 12]
    };

    return {
        pageSize: 'LETTER',
        pageMargins: [10, 10, 10, 14],
        defaultStyle: {
            fontSize: 7.8,
            lineHeight: 1.13
        },
        content: [
            headerTopColumns,
            { text: `ORDEN DE COMPRA:   ${folioDisplay}`, bold: true, fontSize: 12.5, margin: [0, 0, 0, 8] },
            {
                table: {
                    widths: ['*', '*'],
                    body: [
                        [
                            {
                                text: [
                                    { text: 'PARA:\n', bold: true },
                                    `${wrapCellText(order.para_nombre || '', 34)}\n${wrapCellText(order.para_referencia || '', 34)}`
                                ],
                                minHeight: 62,
                                fontSize: 7.8
                            },
                            {
                                text: [
                                    { text: 'ENVIAR A:\n', bold: true },
                                    `${wrapCellText(order.enviar_a || '', 34)}`
                                ],
                                minHeight: 62,
                                fontSize: 7.8
                            }
                        ]
                    ]
                },
                layout: tableLayout,
                margin: [0, 0, 0, 8]
            },
            orderMetaTable,
            linesTable,
            commentsAndTotals,
            { text: order.created_by_name || SESSION_USER_NAME, alignment: 'center', bold: true, margin: [0, 10, 0, 4], fontSize: 8.6 },
            { text: 'Autoriza', alignment: 'center', fontSize: 8 }
        ]
    };
}

    async function downloadPdfFromOrder(order, fileName = null) {
    const pdfName = fileName || `${(order.folio || 'orden-compra').replace(/\s+/g, '_')}.pdf`;
    const logoDataUrl = await loadLogoDataUrl();
    try {
        const docDefinition = buildPdfDefinition(order, logoDataUrl);
        pdfMake.createPdf(docDefinition).download(pdfName);
    } catch (error) {
        // Final fallback: generate without logo if image payload is rejected by pdfmake.
        const docDefinitionNoLogo = buildPdfDefinition(order, null);
        pdfMake.createPdf(docDefinitionNoLogo).download(pdfName);
    }
}

    async function saveOrderAndPdf() {
        const items = collectItems();
        if (!items.length) {
            alert('Agrega al menos una partida válida.');
            return;
        }

        const subtotal = calculateSubtotal(items);
        const ivaRate = Number(document.getElementById('iva').value || 0);
        const ivaAmount = calculateIvaAmount(subtotal, ivaRate);
        const totalValue = Number((subtotal + ivaAmount).toFixed(2));

        saveOrderBtn.disabled = true;
        saveOrderBtn.innerHTML = '<i data-lucide="loader-2"></i> Guardando...';
        lucide.createIcons();

        const payload = {
            id: document.getElementById('orderId').value ? Number(document.getElementById('orderId').value) : null,
            folio: document.getElementById('folio').value.trim(),
            para_nombre: document.getElementById('para_nombre').value.trim(),
            para_referencia: document.getElementById('para_referencia').value.trim(),
            enviar_a: document.getElementById('enviar_a').value.trim(),
            fecha_pedido: document.getElementById('fecha_pedido').value,
            solicitante: document.getElementById('solicitante').value.trim(),
            fecha_entrega: document.getElementById('fecha_entrega').value,
            envio: document.getElementById('envio').value.trim(),
            referencia: document.getElementById('referencia').value.trim(),
            departamento: document.getElementById('departamento').value.trim(),
            terminos: document.getElementById('terminos').value,
            comentarios: document.getElementById('comentarios').value.trim(),
            items,
            iva: ivaAmount,
            total: totalValue
        };

        try {
            const response = await fetch(ORDERS_ENDPOINTS.save, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            if (!response.ok || !result.ok) {
                throw new Error(result.error || 'No se pudo guardar');
            }

            const savedOrder = result.order;
            closeModal();
            await loadOrders();
            await downloadPdfFromOrder(savedOrder);
        } catch (error) {
            alert(error.message);
        } finally {
            saveOrderBtn.disabled = false;
            saveOrderBtn.innerHTML = '<i data-lucide="save"></i> Guardar y generar PDF';
            lucide.createIcons();
        }
    }

    async function downloadSavedPdf(id) {
        try {
            const response = await fetch(`${ORDERS_ENDPOINTS.get}?id=${id}`, { credentials: 'same-origin' });
            const payload = await response.json();
            if (!response.ok || !payload.ok) {
                throw new Error(payload.error || 'No se pudo obtener la orden');
            }
            await downloadPdfFromOrder(payload.order);
        } catch (error) {
            alert(error.message);
        }
    }

    document.getElementById('newOrderBtn').addEventListener('click', (event) => openModal(null, event.currentTarget));
    document.getElementById('closeOrderModalBtn').addEventListener('click', closeModal);
    document.getElementById('cancelOrderBtn').addEventListener('click', closeModal);
    document.getElementById('addLineBtn').addEventListener('click', () => addLine(defaultLine({ unit: 'PZA' })));
    document.getElementById('generatePdfOnlyBtn').addEventListener('click', async () => {
        const items = collectItems();
        if (!items.length) {
            alert('Agrega al menos una partida válida.');
            return;
        }

        const subtotal = calculateSubtotal(items);
        const ivaRate = Number(document.getElementById('iva').value || 0);
        const ivaAmount = calculateIvaAmount(subtotal, ivaRate);
        const totalValue = Number((subtotal + ivaAmount).toFixed(2));

        const tempOrder = {
            id: Number(document.getElementById('orderId').value || 0),
            folio: document.getElementById('folio').value.trim(),
            para_nombre: document.getElementById('para_nombre').value.trim(),
            para_referencia: document.getElementById('para_referencia').value.trim(),
            enviar_a: document.getElementById('enviar_a').value.trim(),
            fecha_pedido: document.getElementById('fecha_pedido').value,
            solicitante: document.getElementById('solicitante').value.trim(),
            fecha_entrega: document.getElementById('fecha_entrega').value,
            envio: document.getElementById('envio').value.trim(),
            referencia: document.getElementById('referencia').value.trim(),
            departamento: document.getElementById('departamento').value.trim(),
            terminos: document.getElementById('terminos').value,
            comentarios: document.getElementById('comentarios').value.trim(),
            items,
            iva: ivaAmount,
            total: totalValue,
            created_by_name: SESSION_USER_NAME,
            created_at: new Date().toISOString()
        };
        await downloadPdfFromOrder(tempOrder, `${tempOrder.folio || 'orden-compra'}_borrador.pdf`);
    });

    orderForm.addEventListener('submit', (event) => {
        event.preventDefault();
        saveOrderAndPdf();
    });

    filterSearch.addEventListener('input', renderOrders);
    filterFrom.addEventListener('change', renderOrders);
    filterTo.addEventListener('change', renderOrders);
    document.getElementById('clearFiltersBtn').addEventListener('click', () => {
        filterSearch.value = '';
        filterFrom.value = '';
        filterTo.value = '';
        renderOrders();
    });

    ['para_nombre', 'fecha_pedido', 'solicitante', 'fecha_entrega', 'envio', 'referencia', 'departamento', 'terminos', 'comentarios', 'iva', 'total']
        .forEach((id) => {
            const field = document.getElementById(id);
            field.addEventListener('input', updateSummaryPreview);
            field.addEventListener('change', updateSummaryPreview);
        });

    orderModal.addEventListener('click', (event) => {
        if (event.target === orderModal) {
            closeModal();
        }
    });

    document.getElementById('closeOrderDetailModalBtn').addEventListener('click', closeDetailModal);
    document.getElementById('closeOrderDetailBtn').addEventListener('click', closeDetailModal);
    document.getElementById('orderDetailModal').addEventListener('click', (event) => {
        if (event.target === orderDetailModal) {
            closeDetailModal();
        }
    });

    setTodayDefaults();
    addLine(defaultLine({ unit: 'PZA' }));
    updateSummaryPreview();
    loadOrders();
    lucide.createIcons();

    window.editOrder = editOrder;
    window.deleteOrder = deleteOrder;
    window.downloadSavedPdf = downloadSavedPdf;
    window.viewOrder = viewOrder;
</script>
</body>
</html>