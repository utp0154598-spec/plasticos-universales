<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}
?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>

<?php $mainCssVersion = max((int) (@filemtime(__DIR__ . '/../../assets/css/main.css') ?: 0), (int) (@filemtime(__DIR__ . '/../../public/assets/css/main.css') ?: 0)); if ($mainCssVersion <= 0) { $mainCssVersion = time(); } ?>

<link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= $mainCssVersion ?>">
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    .concentrado-main {
        max-width: 100%;
        margin: 0 auto;
        padding: 1.25rem 1rem 2rem;
        background:
            radial-gradient(circle at top left, rgba(31, 99, 146, 0.08), transparent 26%),
            radial-gradient(circle at top right, rgba(0, 208, 148, 0.08), transparent 22%),
            #f4f7fb;
    }

    .concentrado-shell {
        background: rgba(255, 255, 255, 0.92);
        border-radius: 28px;
        box-shadow: 0 18px 42px rgba(10, 35, 66, 0.08);
        padding: 1.15rem;
        border: 1px solid rgba(213, 226, 236, 0.9);
        backdrop-filter: blur(6px);
    }

    .concentrado-hero {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 0.5rem 0 1rem;
    }

    .concentrado-hero h1 {
        margin: 0;
        font-size: clamp(1.6rem, 3vw, 2.35rem);
        color: #1a2c3e;
        font-weight: 800;
        letter-spacing: -0.8px;
    }

    .concentrado-hero p {
        margin: 0.35rem 0 0;
        color: #6f8eaa;
        font-size: 0.98rem;
    }

    .concentrado-hero-card {
        background: linear-gradient(135deg, #f3fbff 0%, #eef9f4 100%);
        border: 1px solid #dce5ec;
        border-radius: 20px;
        padding: 0.9rem 1.05rem;
        color: #285f82;
        box-shadow: 0 10px 24px rgba(31,99,146,0.06);
        font-size: 0.92rem;
        font-weight: 600;
        max-width: 420px;
    }

    .concentrado-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.85rem;
        margin: 0.5rem 0 1rem;
    }

    .concentrado-stat {
        background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        border: 1px solid #dce5ec;
        border-radius: 20px;
        padding: 0.95rem 1rem;
        box-shadow: 0 8px 18px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
    }

    .concentrado-stat::after {
        content: '';
        position: absolute;
        inset: auto -30px -30px auto;
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(31, 99, 146, 0.08), transparent 70%);
        pointer-events: none;
    }

    .concentrado-stat-label {
        font-size: 0.76rem;
        color: #6f8eaa;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 0.3rem;
        font-weight: 700;
    }

    .concentrado-stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #1a2c3e;
        line-height: 1;
    }

    .concentrado-stat-value.accent {
        color: #1f6392;
    }

    .concentrado-stat:nth-child(2) .concentrado-stat-value,
    .concentrado-stat:nth-child(3) .concentrado-stat-value {
        color: #00a882;
    }

    .concentrado-tools {
        display: grid;
        grid-template-columns: minmax(240px, 1fr) 170px 170px;
        gap: 0.8rem;
        align-items: center;
        margin-top: 0.25rem;
    }

    .concentrado-search,
    .concentrado-toggle {
        border: 1px solid #bdd4e4;
        border-radius: 18px;
        background: #fff;
        padding: 0.8rem 0.95rem;
        box-shadow: 0 8px 18px rgba(10, 35, 66, 0.03);
    }

    .concentrado-search input {
        width: 100%;
        border: none;
        outline: none;
        font: inherit;
        color: #1a2c3e;
    }

    .concentrado-toggle {
        display: flex;
        gap: 0.55rem;
        align-items: center;
        font-size: 0.88rem;
        color: #285f82;
        font-weight: 600;
    }

    .concentrado-toggle input {
        width: 16px;
        height: 16px;
        accent-color: #1f6392;
    }

    .concentrado-mini-actions {
        display: flex;
        gap: 0.55rem;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .concentrado-topbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 1.25rem;
        align-items: center;
        border-bottom: 2px solid #dce5ec;
        padding-bottom: 14px;
    }

    .concentrado-topbar .btn {
        background: linear-gradient(180deg, #1f6392 0%, #18507a 100%);
        border: none;
        color: white;
        padding: 9px 18px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: 0.15s;
        box-shadow: 0 10px 20px rgba(31, 99, 146, 0.18);
    }

    .concentrado-topbar .btn:hover {
        background: linear-gradient(180deg, #1a587f 0%, #113e5d 100%);
        transform: translateY(-1px);
    }

    .concentrado-topbar .btn-outline {
        background: white;
        color: #1f6392;
        border: 1px solid #bdd4e4;
    }

    .concentrado-topbar .btn-outline:hover {
        background: #eef4fa;
    }

    .concentrado-badge {
        background: linear-gradient(135deg, #eef2fa 0%, #e8fbf4 100%);
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 500;
        color: #2c6280;
        border: 1px solid #d8e5ee;
    }

    .concentrado-table-wrap {
        overflow-x: auto;
        border-radius: 22px;
        border: 1px solid #dce5ec;
        background: white;
        margin-top: 10px;
        box-shadow: 0 10px 24px rgba(10, 35, 66, 0.05);
    }

    .concentrado-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        min-width: 1220px;
    }

    .concentrado-table th, .concentrado-table td {
        border: 1px solid #cfdfed;
        padding: 9px 7px;
        vertical-align: middle;
    }

    .concentrado-table th {
        background: linear-gradient(180deg, #f4f8fc 0%, #eef4f9 100%);
        font-weight: 700;
        text-align: center;
        position: sticky;
        top: 0;
        font-size: 11px;
        letter-spacing: 0.3px;
        z-index: 1;
    }

    .concentrado-table tbody tr:nth-child(4n + 1) td {
        background: #fcfeff;
    }

    .concentrado-table tbody tr:hover td {
        background: #f5fbff;
    }

    .concentrado-data-row {
        cursor: pointer;
    }

    .concentrado-data-row td:last-child,
    .concentrado-data-row td input,
    .concentrado-data-row td button {
        cursor: default;
    }

    .concentrado-table td input {
        width: 100%;
        border: 1px solid #cbdde9;
        border-radius: 10px;
        padding: 6px 8px;
        font-size: 11px;
        font-family: inherit;
        background: white;
        transition: 0.1s;
    }

    .concentrado-table td input:focus {
        border-color: #1f6392;
        outline: none;
        box-shadow: 0 0 0 2px rgba(31,99,146,0.2);
    }

    .concentrado-readonly {
        background: #f9fbfd;
        font-weight: 600;
        color: #0c4e6e;
        text-align: center;
    }

    .concentrado-saldo-positive {
        background: #e6f4ea;
        font-weight: 600;
    }

    .concentrado-saldo-negative {
        background: #ffe6e5;
        color: #b91c1c;
    }

    .concentrado-summary {
        margin-top: 32px;
        background: linear-gradient(180deg, #f8fafd 0%, #f4f8fc 100%);
        border-radius: 22px;
        padding: 16px 20px;
        border: 1px solid #cfe0ed;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
    }

    .concentrado-summary-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 12px;
        display: flex;
        gap: 16px;
        align-items: baseline;
        flex-wrap: wrap;
    }

    .concentrado-summary-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .concentrado-summary-table th, .concentrado-summary-table td {
        border-bottom: 1px solid #d4e2ef;
        padding: 8px 8px;
        text-align: left;
    }

    .concentrado-summary-table thead th {
        background: #eef4fa;
        position: sticky;
        top: 0;
    }

    .concentrado-footer {
        text-align: center;
        font-size: 11px;
        margin-top: 24px;
        color: #6f8eaa;
    }

    .concentrado-delete-btn {
        background: none;
        border: none;
        font-size: 18px;
        cursor: pointer;
        color: #b91c1c;
        font-weight: bold;
        padding: 0 6px;
    }

    .concentrado-row-actions {
        display: flex;
        gap: 0.45rem;
        align-items: center;
        justify-content: center;
    }

    .concentrado-action-btn {
        border: 1px solid #bdd4e4;
        background: linear-gradient(180deg, #ffffff 0%, #f6fbff 100%);
        color: #1f6392;
        border-radius: 999px;
        padding: 0.35rem 0.7rem;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 5px 10px rgba(10, 35, 66, 0.04);
    }

    .concentrado-action-btn:hover {
        background: #eef4fa;
    }

    .concentrado-row-details td {
        background: #f7fbfe;
        padding: 0;
    }

    .concentrado-details-panel {
        border-top: 1px solid #dce5ec;
        padding: 1rem;
    }

    .concentrado-details-head {
        display: flex;
        justify-content: space-between;
        gap: 0.75rem;
        align-items: center;
        margin-bottom: 0.8rem;
        flex-wrap: wrap;
    }

    .concentrado-details-title {
        font-weight: 800;
        color: #1a2c3e;
    }

    .concentrado-delivery-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.7rem;
    }

    .concentrado-delivery-item {
        background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        border: 1px solid #dce5ec;
        border-radius: 16px;
        padding: 0.75rem;
        box-shadow: 0 6px 12px rgba(0,0,0,0.03);
    }

    .concentrado-delivery-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #6f8eaa;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.45rem;
    }

    .concentrado-delivery-item input {
        width: 100%;
        border: 1px solid #cbdde9;
        border-radius: 10px;
        padding: 0.58rem 0.68rem;
        font-size: 11px;
        font-family: inherit;
        background: white;
        margin-bottom: 0.45rem;
    }

    .concentrado-delivery-item input:last-child {
        margin-bottom: 0;
    }

    .concentrado-delivery-item input:focus {
        border-color: #1f6392;
        outline: none;
        box-shadow: 0 0 0 2px rgba(31,99,146,0.2);
    }

    .concentrado-details-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.6rem;
        margin-bottom: 0.8rem;
    }

    .concentrado-details-chip {
        background: #fff;
        border: 1px solid #dce5ec;
        border-radius: 999px;
        padding: 0.55rem 0.8rem;
        font-size: 12px;
        color: #285f82;
        font-weight: 700;
        text-align: center;
    }

    .concentrado-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(13, 30, 46, 0.58);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        z-index: 9999;
        backdrop-filter: blur(3px);
    }

    .concentrado-modal-backdrop.is-open {
        display: flex;
    }

    .concentrado-modal {
        width: min(1120px, 100%);
        max-height: min(92vh, 900px);
        overflow: hidden;
        background: #fff;
        border-radius: 26px;
        border: 1px solid #dbe7f0;
        box-shadow: 0 28px 70px rgba(6, 23, 40, 0.28);
        display: grid;
        grid-template-rows: auto 1fr auto;
    }

    .concentrado-modal-header {
        padding: 1rem 1.1rem;
        display: flex;
        justify-content: space-between;
        gap: 0.75rem;
        align-items: flex-start;
        border-bottom: 1px solid #dce5ec;
        background: linear-gradient(180deg, #f8fbfe 0%, #ffffff 100%);
    }

    .concentrado-modal-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1a2c3e;
        margin: 0;
    }

    .concentrado-modal-subtitle {
        margin-top: 0.25rem;
        color: #6f8eaa;
        font-size: 0.9rem;
    }

    .concentrado-modal-close {
        border: 1px solid #c6d7e4;
        background: #fff;
        color: #1f6392;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        font-size: 18px;
        font-weight: 800;
        cursor: pointer;
        flex: 0 0 auto;
    }

    .concentrado-modal-close:hover {
        background: #eef4fa;
    }

    .concentrado-modal-body {
        overflow: auto;
        padding: 1rem 1.1rem 1.15rem;
        background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    }

    .concentrado-modal-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 1rem;
        align-items: start;
    }

    .concentrado-modal-panel {
        border: 1px solid #dce5ec;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 24px rgba(10, 35, 66, 0.04);
        padding: 0.95rem;
    }

    .concentrado-modal-panel h3 {
        margin: 0 0 0.8rem;
        font-size: 0.92rem;
        color: #1a2c3e;
        letter-spacing: 0.02em;
    }

    .concentrado-modal-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.7rem;
        margin-bottom: 1rem;
    }

    .concentrado-modal-meta-card {
        border: 1px solid #dce5ec;
        border-radius: 16px;
        background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        padding: 0.75rem 0.8rem;
    }

    .concentrado-modal-meta-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #6f8eaa;
        margin-bottom: 0.25rem;
    }

    .concentrado-modal-meta-value {
        font-size: 0.98rem;
        font-weight: 700;
        color: #1a2c3e;
        word-break: break-word;
    }

    .concentrado-modal-deliveries {
        display: grid;
        gap: 0.65rem;
    }

    .concentrado-modal-delivery {
        display: grid;
        grid-template-columns: 110px 1fr 110px;
        gap: 0.65rem;
        align-items: center;
        border: 1px solid #dce5ec;
        border-radius: 16px;
        padding: 0.7rem 0.8rem;
        background: #fbfdff;
    }

    .concentrado-modal-delivery strong {
        color: #1f6392;
    }

    .concentrado-modal-delivery input {
        width: 100%;
        border: 1px solid #cbdde9;
        border-radius: 10px;
        padding: 0.5rem 0.6rem;
        font-size: 12px;
        font-family: inherit;
    }

    .concentrado-modal-delivery input:focus {
        border-color: #1f6392;
        outline: none;
        box-shadow: 0 0 0 2px rgba(31,99,146,0.18);
    }

    .concentrado-delivery-remove-btn {
        border: 1px solid #efb8b8;
        background: #fff5f5;
        color: #b91c1c;
        border-radius: 999px;
        padding: 0.35rem 0.65rem;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .concentrado-delivery-remove-btn:hover {
        background: #ffe9e9;
    }

    .concentrado-delivery-add-row {
        margin-top: 0.75rem;
        display: flex;
        justify-content: flex-end;
    }

    .concentrado-delivery-add-btn {
        border: 1px solid #bdd4e4;
        background: #f4fbff;
        color: #1f6392;
        border-radius: 999px;
        padding: 0.45rem 0.8rem;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .concentrado-delivery-add-btn:hover {
        background: #e9f5ff;
    }

    .concentrado-modal-empty {
        padding: 0.9rem;
        border: 1px dashed #c6d7e4;
        border-radius: 16px;
        color: #6f8eaa;
        background: #f8fbfe;
    }

    .concentrado-modal-footer {
        padding: 0.9rem 1.1rem 1.1rem;
        border-top: 1px solid #dce5ec;
        background: #fff;
        display: flex;
        justify-content: space-between;
        gap: 0.8rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .concentrado-modal-footnote {
        color: #6f8eaa;
        font-size: 0.85rem;
    }

    .concentrado-modal-open-btn {
        border: 1px solid #bdd4e4;
        background: linear-gradient(180deg, #ffffff 0%, #f6fbff 100%);
        color: #1f6392;
        border-radius: 999px;
        padding: 0.6rem 0.95rem;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .concentrado-modal-open-btn:hover {
        background: #eef4fa;
    }

    @media (max-width: 960px) {
        .concentrado-modal-grid {
            grid-template-columns: 1fr;
        }

        .concentrado-modal-delivery {
            grid-template-columns: 1fr;
        }

        .concentrado-modal-meta {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 760px) {
        .concentrado-main {
            padding: 0.75rem;
        }

        .concentrado-shell {
            padding: 0.9rem;
        }

        .concentrado-stats,
        .concentrado-tools {
            grid-template-columns: 1fr;
        }

        .concentrado-mini-actions {
            justify-content: stretch;
        }

        .concentrado-mini-actions .btn,
        .concentrado-tools > * {
            width: 100%;
        }

        .concentrado-topbar .btn {
            padding: 6px 12px;
            font-size: 11px;
        }

        .concentrado-delivery-grid,
        .concentrado-details-summary {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="concentrado-main">
    <div class="concentrado-shell">
        <div class="concentrado-hero">
            <div>
                <h1>Concentrado NB</h1>
                <p>Registro editable de órdenes, entregas, saldos y exportación de datos.</p>
            </div>
            <div class="concentrado-hero-card">
                Usa el buscador para ubicar O.C., materiales o descripciones al instante.
            </div>
        </div>

        <div class="concentrado-stats">
            <div class="concentrado-stat">
                <div class="concentrado-stat-label">Filas activas</div>
                <div class="concentrado-stat-value" id="statRows">0</div>
            </div>
            <div class="concentrado-stat">
                <div class="concentrado-stat-label">Saldos pendientes</div>
                <div class="concentrado-stat-value accent" id="statPending">0</div>
            </div>
            <div class="concentrado-stat">
                <div class="concentrado-stat-label">Total por entregar</div>
                <div class="concentrado-stat-value accent" id="statPendingAmount">0</div>
            </div>
            <div class="concentrado-stat">
                <div class="concentrado-stat-label">Entregados</div>
                <div class="concentrado-stat-value" id="statDelivered">0</div>
            </div>
        </div>

        <div class="concentrado-topbar">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/ventas" class="btn btn-outline"><i data-lucide="arrow-left" style="width:14px;"></i> Regresar</a>
            <div class="concentrado-mini-actions">
                <button id="addRowBtn" type="button" class="btn">➕ Nueva OC / Ítem</button>
                <button id="saveLocalBtn" type="button" class="btn btn-outline">💾 Guardar</button>
                <button id="loadLocalBtn" type="button" class="btn btn-outline">📂 Cargar</button>
                <button id="exportCsvBtn" type="button" class="btn btn-outline">📎 CSV</button>
            </div>
            <div class="concentrado-badge">📌 Edita Factura/Referencia y entregas; el saldo se recalcula en vivo</div>
        </div>

        <div class="concentrado-tools">
            <div class="concentrado-search">
                <input id="searchInput" type="text" placeholder="Buscar por O.C, material, descripción u observación">
            </div>
            <label class="concentrado-toggle" for="pendingOnlyToggle">
                <input id="pendingOnlyToggle" type="checkbox">
                <span>Sólo pendientes</span>
            </label>
            <div class="concentrado-toggle" style="justify-content: center;">
                <span id="visibleCount">Mostrando 0 de 0 filas</span>
            </div>
        </div>

        <div class="concentrado-table-wrap">
            <table class="concentrado-table" id="mainTable">
                <thead>
                    <tr>
                        <th>O.C</th><th>ITEM</th><th>MATERIAL</th><th>DESCRIPCION</th><th>CANTIDAD</th><th>ENTREGADO TOTAL</th><th>SALDO</th><th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="tableBody"></tbody>
            </table>
        </div>

        <div class="concentrado-summary" id="summaryPanel">
            <div class="concentrado-summary-title">
                <span>📋 SALDOS PENDIENTES (Por entregar) - Actualizado automáticamente</span>
                <span style="font-size:11px; font-weight:normal;">&nbsp;coincide con Hoja4 del Excel</span>
            </div>
            <div id="dynamicSummary"></div>
        </div>

        <footer class="concentrado-footer">✅ Celdas editables: cualquier cantidad en ENT (entrega) recalcula suma y saldo. Puedes agregar nuevas filas, modificar OC, materiales y registrar todas las entregas.</footer>
    </div>
</main>

<div id="rowDetailModal" class="concentrado-modal-backdrop" aria-hidden="true" inert>
    <div class="concentrado-modal" role="dialog" aria-modal="true" aria-labelledby="rowDetailModalTitle">
        <div class="concentrado-modal-header">
            <div>
                <h2 class="concentrado-modal-title" id="rowDetailModalTitle">Detalle de la fila</h2>
                <div class="concentrado-modal-subtitle" id="rowDetailModalSubtitle">Facturas / referencias, entregas, saldo y observación</div>
            </div>
            <button type="button" class="concentrado-modal-close" id="closeRowDetailModal" aria-label="Cerrar">×</button>
        </div>
        <div class="concentrado-modal-body" id="rowDetailModalBody"></div>
        <div class="concentrado-modal-footer">
            <div class="concentrado-modal-footnote">Haz clic fuera del modal o presiona ESC para cerrarlo.</div>
        </div>
    </div>
</div>

<script>
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }

    function buildInitialRows() {
        return [
            { oc:"74505", item:"10", material:"PLF 0006", descripcion:"POLIFOAM 1/16 51X31", cantidad:12000, precio:0.4, entregas:[[108,2738],[123,2000],[126,2000],[127,2000],[139,1000],[145,1500],[161,762],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74505", item:"20", material:"PLF0012", descripcion:"POLIFOAM 114X35.2C CM 1/16", cantidad:4000, precio:1.2, entregas:[[113,2000],[115,2000],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74505", item:"30", material:"PLF0021", descripcion:"SEP POLIFOAM 1/8 190X120 CM BLANCO", cantidad:4000, precio:13.14, entregas:[[123,1000],[126,1000],[135,800],[139,800],[161,400],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74505", item:"40", material:"PLF0030", descripcion:"SEP POLIFOAM 1/16 BLANCO 69X48 CM", cantidad:8500, precio:1.06, entregas:[[131,4000],[242,4500],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74573", item:"10", material:"PLF0003", descripcion:"POLIFOAM 1/16 56X56", cantidad:41770, precio:1.18, entregas:[[105,1500],[106,5000],[107,4400],[116,2000],[118,2000],[119,2000],[121,2000],[124,2000],[128,2000],[129,2000],[136,3000],[137,2000],[146,3000],[148,2000],[151,2500],[153,2500],[162,1870]], obs:"", multiEntrega:true },
            { oc:"74573", item:"20", material:"PLF 0006", descripcion:"POLIFOAM 1/16 51X31", cantidad:15062, precio:0.4, entregas:[[105,9600],[106,5000],[107,462],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74623", item:"10", material:"PLF0003", descripcion:"POLIFOAM 1/16 56X56", cantidad:20000, precio:1.18, entregas:[[157,2500],[158,2500],[163,2000],[165,2000],[169,2500],[170,2000],[171,2000],[175,2000],[184,2000],[200,500]], obs:"" },
            { oc:"74623", item:"20", material:"PLF 0006", descripcion:"POLIFOAM 1/16 51X31", cantidad:7000, precio:0.4, entregas:[[150,500],[154,500],[157,500],[158,500],[160,1000],[163,1000],[165,1000],[169,2000],[null,null],[null,null]], obs:"" },
            { oc:"74623", item:"30", material:"PLF0008", descripcion:"POLIFOAM NB 1/8 113X86", cantidad:2000, precio:3.57, entregas:[[114,500],[165,500],[170,500],[175,500],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74623", item:"40", material:"PLF0009", descripcion:"POLIFOAM 220X90 CM 1/16", cantidad:1000, precio:6.99, entregas:[[175,530],[184,470],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74623", item:"50", material:"PLF0011", descripcion:"POLIFOAM 70X60 REF GOLF A7 1/8", cantidad:2000, precio:0.91, entregas:[[134,500],[319,1000],[357,500],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"74623", item:"60", material:"PLF0012", descripcion:"POLIFOAM 114X35.2 CM 1/16", cantidad:14000, precio:1.2, entregas:[[120,2500],[125,1000],[130,2500],[138,1000],[149,1500],[154,1500],[158,1000],[160,2000],[163,1000],[null,null]], obs:"" },
            { oc:"74623", item:"90", material:"PLF0021", descripcion:"SEP POLIFOAM 1/8 190X120 CM BLANCO", cantidad:7000, precio:13.14, entregas:[[144,800],[149,800],[150,700],[154,700],[157,700],[158,700],[163,500],[165,500],[184,700],[185,700],[189,200]], obs:"" },
            { oc:"75415", item:"10", material:"PLF0003", descripcion:"POLIFOAM 1/16 56X56", cantidad:10000, precio:1.18, entregas:[[188,1500],[191,1500],[201,3000],[204,1000],[205,3000],[210,1500],[211,1500],[null,null],[null,null],[null,null]], obs:"3000 ref 75726" },
            { oc:"75415", item:"20", material:"PLF0006", descripcion:"POLIFOAM 1/16 51X31", cantidad:5000, precio:0.4, entregas:[[212,1500],[224,1500],[233,1000],[291,1000],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"75726", item:"10", material:"PLF0003", descripcion:"POLIFOAM 1/16 56X56", cantidad:12000, precio:1.18, entregas:[[218,1500],[220,1500],[222,2500],[225,1500],[226,1000],[229,1600],[232,1400],[246,1000],[null,null],[null,null]], obs:"SUST 211" },
            { oc:"75726", item:"20", material:"PLF0006", descripcion:"POLIFOAM 1/16 51X31", cantidad:6000, precio:0.4, entregas:[[260,1500],[268,1500],[292,1000],[301,1000],[303,1000],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"76378", item:"10", material:"PLF0003", descripcion:"POLIFOAM 1/16 56X56", cantidad:10000, precio:1.18, entregas:[[334,100],[340,1500],[341,1500],[343,1500],[346,1500],[348,1500],[350,2400],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"76378", item:"40", material:"PLF0012", descripcion:"POLIFOAM 114X35.2 CM 1/16", cantidad:12000, precio:1.2, entregas:[[331,3000],[334,2000],[341,2000],[344,1500],[358,1500],[356,1000],[351,1000],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"76415", item:"10", material:"BPE0033", descripcion:"BOLSA POLIET DUALM 24X4 CM C.150", cantidad:40000, precio:0.12, entregas:[[339,20000],[347,20000],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"76415", item:"20", material:"PLF0006", descripcion:"POLIFOAM 1/16 51X31", cantidad:5000, precio:0.4, entregas:[[373,3000],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
            { oc:"79099", item:"10", material:"BPE0033", descripcion:"BOLSA POLIET DUALM 24X4 C.150 TESLA", cantidad:20000, precio:0.12, entregas:[[543,9000],[546,7900],[558,3100],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null],[null,null]], obs:"" },
        ];
    }

    function normalizeEntregas(entregasArray) {
        const source = Array.isArray(entregasArray) ? entregasArray : [];
        const pairs = source.map((pair) => {
            const ref = pair && pair[0] !== undefined ? String(pair[0]).trim() : '';
            const qty = Math.max(0, parseFloat(pair && pair[1] !== undefined ? pair[1] : 0) || 0);
            return [ref, qty];
        });

        while (pairs.length > 1) {
            const last = pairs[pairs.length - 1];
            if (last[0] === '' && last[1] === 0) {
                pairs.pop();
                continue;
            }
            break;
        }

        if (pairs.length === 0) {
            return [["", 0]];
        }

        return pairs;
    }

    function calcularSumaEntregas(entregas) {
        let total = 0;
        for (let i = 0; i < entregas.length; i++) {
            let entregaVal = parseFloat(entregas[i][1]);
            if (!isNaN(entregaVal) && entregaVal > 0) total += entregaVal;
        }
        return total;
    }

    function calcularSaldo(cantidad, sumaEntregas) {
        let saldo = parseFloat(cantidad) - sumaEntregas;
        return isNaN(saldo) ? 0 : saldo;
    }

    let rowsData = [];
    let refreshScheduled = false;
    let activeDetailRowUid = null;
    let lastFocusedBeforeModal = null;
    let activeFilters = {
        search: '',
        pendingOnly: false,
    };

    function normalizeText(value) {
        return String(value ?? '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    function getVisibleRows() {
        const term = normalizeText(activeFilters.search);
        return rowsData.filter((row) => {
            const entregasNorm = normalizeEntregas(row.entregas);
            const sumaEnt = calcularSumaEntregas(entregasNorm);
            const saldo = calcularSaldo(row.cantidad, sumaEnt);
            if (activeFilters.pendingOnly && saldo <= 0.001) {
                return false;
            }

            if (!term) {
                return true;
            }

            const haystack = normalizeText([
                row.oc,
                row.item,
                row.material,
                row.descripcion,
                row.obs,
                row.precio,
                row.cantidad,
                ...entregasNorm.flat(),
            ].join(' '));

            return haystack.includes(term);
        });
    }

    function updateStats() {
        const filteredRows = getVisibleRows();
        const renderedRows = filteredRows.slice(-5);
        let pendingCount = 0;
        let pendingAmount = 0;
        let deliveredAmount = 0;

        rowsData.forEach((row) => {
            const entregasNorm = normalizeEntregas(row.entregas);
            const sumaEnt = calcularSumaEntregas(entregasNorm);
            const saldo = calcularSaldo(row.cantidad, sumaEnt);
            deliveredAmount += sumaEnt;
            if (saldo > 0.001) {
                pendingCount += 1;
                pendingAmount += saldo;
            }
        });

        document.getElementById('statRows').textContent = String(filteredRows.length);
        document.getElementById('statPending').textContent = String(pendingCount);
        document.getElementById('statPendingAmount').textContent = pendingAmount.toLocaleString();
        document.getElementById('statDelivered').textContent = deliveredAmount.toLocaleString();
        document.getElementById('visibleCount').textContent = `Mostrando ${renderedRows.length} de ${filteredRows.length} filas (5 recientes)`;
    }

    function scheduleRefresh() {
        if (refreshScheduled) {
            return;
        }

        refreshScheduled = true;
        window.requestAnimationFrame(() => {
            refreshScheduled = false;
            refreshTable();
        });
    }

    function refreshTable() {
        const tbody = document.getElementById('tableBody');
        const filteredRows = getVisibleRows();
        const rowsToRender = filteredRows.slice(-5).reverse();
        const fragment = document.createDocumentFragment();
        tbody.innerHTML = '';
        for (let renderIdx = 0; renderIdx < rowsToRender.length; renderIdx++) {
            const row = rowsToRender[renderIdx];
            const idx = rowsData.findIndex((item) => item._uid === row._uid);
            if (idx < 0) {
                continue;
            }
            const entregasNorm = normalizeEntregas(row.entregas);
            const sumaEnt = calcularSumaEntregas(entregasNorm);
            const saldo = calcularSaldo(row.cantidad, sumaEnt);
            row.sumaCalculada = sumaEnt;
            row.saldoCalculado = saldo;

            const tr = document.createElement('tr');
            tr.className = 'concentrado-data-row';
            tr.dataset.uid = row._uid;
            const fields = ['oc','item','material','descripcion','cantidad'];
            fields.forEach(f => {
                const td = document.createElement('td');
                const input = document.createElement('input');
                input.type = (f === 'cantidad' || f === 'precio') ? 'number' : 'text';
                input.step = '1';
                input.value = row[f];
                input.addEventListener('change', (function(index, fieldName) {
                    return function(e) {
                        let newVal = e.target.value;
                        if (fieldName === 'cantidad') newVal = parseFloat(newVal) || 0;
                        rowsData[index][fieldName] = newVal;
                        scheduleRefresh();
                    };
                })(idx, f));
                td.appendChild(input);
                tr.appendChild(td);
            });

            const tdSuma = document.createElement('td');
            tdSuma.className = 'concentrado-readonly';
            tdSuma.innerText = sumaEnt.toLocaleString();
            tr.appendChild(tdSuma);

            const tdSaldo = document.createElement('td');
            tdSaldo.className = 'concentrado-readonly ' + (saldo > 0 ? 'concentrado-saldo-positive' : (saldo < 0 ? 'concentrado-saldo-negative' : ''));
            tdSaldo.innerText = saldo.toLocaleString();
            tr.appendChild(tdSaldo);

            const tdActions = document.createElement('td');
            const actionsWrap = document.createElement('div');
            actionsWrap.className = 'concentrado-row-actions';

            const obsBtn = document.createElement('button');
            obsBtn.type = 'button';
            obsBtn.className = 'concentrado-action-btn';
            obsBtn.textContent = row.obs ? 'Nota ✓' : 'Nota';
            obsBtn.title = row.obs || 'Sin nota';

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.innerText = '🗑️';
            delBtn.className = 'concentrado-delete-btn';
            delBtn.addEventListener('click', (function(rIdx) {
                return function() {
                    if(confirm('¿Eliminar esta línea permanentemente?')) {
                        rowsData.splice(rIdx,1);
                        scheduleRefresh();
                    }
                };
            })(idx));

            actionsWrap.appendChild(obsBtn);
            actionsWrap.appendChild(delBtn);
            tdActions.appendChild(actionsWrap);
            tr.appendChild(tdActions);

            tr.addEventListener('click', function (event) {
                if (event.target.closest('input, button, a, select, textarea, label')) {
                    return;
                }
                openRowDetailModal(row._uid, tr);
            });
            fragment.appendChild(tr);
        }
        tbody.appendChild(fragment);
        updateSummaryPanel();
        updateStats();
        syncDetailModalAfterRefresh();
    }

    function updateSummaryPanel() {
        const pending = [];
        rowsData.forEach(row => {
            const entregasNorm = normalizeEntregas(row.entregas);
            const sumaEnt = calcularSumaEntregas(entregasNorm);
            const saldo = calcularSaldo(row.cantidad, sumaEnt);
            if (saldo > 0.001) {
                pending.push({
                    oc: row.oc,
                    material: row.material,
                    descripcion: row.descripcion.substring(0,50),
                    cantidadOriginal: row.cantidad,
                    porEntregar: saldo
                });
            }
        });
        const summaryDiv = document.getElementById('dynamicSummary');
        if (pending.length === 0) {
            summaryDiv.innerHTML = '<p style="padding:12px;">✅ No hay saldos pendientes. Todo entregado.</p>';
            return;
        }
        let html = '<table class="concentrado-summary-table"><thead><tr><th>OC</th><th>MATERIAL</th><th>DESCRIPCIÓN</th><th>CANT. ORIGEN</th><th>POR ENTREGAR</th></tr></thead><tbody>';
        pending.forEach(p => {
            html += `<tr><td>${p.oc}</td><td>${p.material}</td><td>${p.descripcion}</td><td>${p.cantidadOriginal}</td><td style="font-weight:bold;">${p.porEntregar.toLocaleString()}</td></tr>`;
        });
        html += '</tbody></table>';
        summaryDiv.innerHTML = html;
    }

    function addNewRow() {
        const newRow = {
            _uid: createUid(),
            oc: "NUEVA", item: "10", material: "CODIGO", descripcion: "DESCRIPCION", cantidad: 0, precio: 0,
            entregas: [["", 0]],
            obs: ""
        };
        rowsData.push(newRow);
        scheduleRefresh();
    }

    function saveToLocal() {
        const toStore = rowsData.map(row => ({
            _uid: row._uid,
            oc: row.oc, item: row.item, material: row.material, descripcion: row.descripcion,
            cantidad: row.cantidad, precio: row.precio, entregas: row.entregas, obs: row.obs
        }));
        localStorage.setItem('concentradoNB_data', JSON.stringify(toStore));
        alert('Datos guardados en el navegador ✅');
    }

    function loadFromLocal() {
        const stored = localStorage.getItem('concentradoNB_data');
        if (stored) {
            try {
                const parsed = JSON.parse(stored);
                if (Array.isArray(parsed)) {
                    rowsData = parsed;
                    rowsData.forEach((row) => {
                        row._uid = row._uid || createUid();
                        row.entregas = normalizeEntregas(row.entregas || []);
                    });
                    scheduleRefresh();
                    alert('Datos cargados correctamente');
                    return;
                }
            } catch(e) {}
        }
        alert('No hay datos guardados o están corruptos. Se mantiene la información actual.');
    }

    function exportToCSV() {
        let csvRows = [];
        let headers = ['O.C','ITEM','MATERIAL','DESCRIPCION','CANTIDAD','PRECIO'];
        const maxEntregas = rowsData.reduce((max, row) => Math.max(max, normalizeEntregas(row.entregas).length), 1);
        for (let i=1;i<=maxEntregas;i++) { headers.push(`FACREF${i}`,`ENT${i}`); }
        headers.push('SUMA ENTREGA','SALDO','OBS');
        csvRows.push(headers.join(','));
        for (let row of rowsData) {
            const entregasNorm = normalizeEntregas(row.entregas);
            const sumaEnt = calcularSumaEntregas(entregasNorm);
            const saldo = calcularSaldo(row.cantidad, sumaEnt);
            let rowCells = [
                `"${row.oc}"`, `"${row.item}"`, `"${row.material}"`, `"${row.descripcion}"`, row.cantidad, row.precio
            ];
            for (let i = 0; i < maxEntregas; i++) {
                const p = entregasNorm[i] || ["", 0];
                rowCells.push(`"${p[0] || ''}"`, p[1]);
            }
            rowCells.push(sumaEnt, saldo, `"${row.obs || ''}"`);
            csvRows.push(rowCells.join(','));
        }
        const blob = new Blob([csvRows.join('\n')], {type: 'text/csv;charset=utf-8;'});
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.href = url;
        link.setAttribute('download','concentrado_nb_export.csv');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    function prepareInitialData() {
        const raw = buildInitialRows();
        rowsData = [];
        for (let r of raw) {
            r.entregas = normalizeEntregas(r.entregas || []);
            rowsData.push({ ...r, _uid: createUid() });
        }
        scheduleRefresh();
    }

    function createUid() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }
        return `uid-${Date.now()}-${Math.random().toString(16).slice(2)}`;
    }

    function getRowByUid(uid) {
        return rowsData.find((row) => row._uid === uid) || null;
    }

    function renderRowDetailModal(row) {
        const entregasNorm = normalizeEntregas(row.entregas);
        const sumaEnt = calcularSumaEntregas(entregasNorm);
        const saldo = calcularSaldo(row.cantidad, sumaEnt);
        const deliveriesHtml = entregasNorm
            .map((pair, index) => {
                return `
                    <div class="concentrado-modal-delivery">
                        <strong>Entrega ${index + 1}</strong>
                        <input type="text" data-entrega-fac="${index}" placeholder="Factura / Referencia" value="${escapeAttr(pair[0] || '')}">
                        <div style="display:flex; gap:0.45rem; align-items:center; justify-content:flex-end;">
                            <input type="number" data-entrega-cant="${index}" min="0" step="1" value="${Number(pair[1] || 0)}" style="text-align:right; max-width:120px;">
                            <button type="button" class="concentrado-delivery-remove-btn" data-entrega-remove="${index}" title="Quitar entrega">−</button>
                        </div>
                    </div>
                `;
            })
            .join('');

        const detailBody = document.getElementById('rowDetailModalBody');
        const subtitle = document.getElementById('rowDetailModalSubtitle');
        const title = document.getElementById('rowDetailModalTitle');

        title.textContent = `Detalle O.C ${row.oc} / Item ${row.item}`;
        subtitle.textContent = `${row.material} · ${row.descripcion}`;

        detailBody.innerHTML = `
            <div class="concentrado-modal-grid">
                <section class="concentrado-modal-panel">
                    <h3>Información principal</h3>
                    <div class="concentrado-modal-meta">
                        <div class="concentrado-modal-meta-card">
                            <span class="concentrado-modal-meta-label">O.C</span>
                            <div class="concentrado-modal-meta-value">${escapeHtml(row.oc)}</div>
                        </div>
                        <div class="concentrado-modal-meta-card">
                            <span class="concentrado-modal-meta-label">ITEM</span>
                            <div class="concentrado-modal-meta-value">${escapeHtml(row.item)}</div>
                        </div>
                        <div class="concentrado-modal-meta-card">
                            <span class="concentrado-modal-meta-label">Material</span>
                            <div class="concentrado-modal-meta-value">${escapeHtml(row.material)}</div>
                        </div>
                        <div class="concentrado-modal-meta-card">
                            <span class="concentrado-modal-meta-label">Cantidad</span>
                            <div class="concentrado-modal-meta-value">${Number(row.cantidad || 0).toLocaleString()}</div>
                        </div>
                        <div class="concentrado-modal-meta-card">
                            <span class="concentrado-modal-meta-label">Precio</span>
                            <div class="concentrado-modal-meta-value">${Number(row.precio || 0).toLocaleString()}</div>
                        </div>
                        <div class="concentrado-modal-meta-card">
                            <span class="concentrado-modal-meta-label">Saldo</span>
                            <div class="concentrado-modal-meta-value">${saldo.toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="concentrado-modal-panel" style="padding:0; border:none; box-shadow:none; margin-bottom:0;">
                        <h3 style="margin-bottom:0.55rem;">Descripción</h3>
                        <div style="color:#285f82; line-height:1.5;">${escapeHtml(row.descripcion || '')}</div>
                    </div>
                    <div class="concentrado-modal-panel" style="padding:0; border:none; box-shadow:none; margin-top:0.9rem;">
                        <h3 style="margin-bottom:0.55rem;">Observación</h3>
                        <div style="color:#285f82; line-height:1.5;">${escapeHtml(row.obs || 'Sin observación')}</div>
                    </div>
                </section>
                <section class="concentrado-modal-panel">
                    <h3>Entregas registradas (Factura / Referencia + Cantidad)</h3>
                    <div class="concentrado-modal-deliveries">
                        ${deliveriesHtml || '<div class="concentrado-modal-empty">No hay entregas registradas todavía.</div>'}
                    </div>
                    <div class="concentrado-delivery-add-row">
                        <button type="button" class="concentrado-delivery-add-btn" id="addEntregaBtn">+ Agregar entrega</button>
                    </div>
                </section>
            </div>
        `;

        detailBody.querySelectorAll('[data-entrega-fac]').forEach((input) => {
            input.addEventListener('change', function (event) {
                const pairIdx = parseInt(event.target.getAttribute('data-entrega-fac'), 10);
                const targetRow = getRowByUid(activeDetailRowUid);
                if (!targetRow || Number.isNaN(pairIdx)) {
                    return;
                }
                targetRow.entregas[pairIdx][0] = event.target.value;
                targetRow.entregas = normalizeEntregas(targetRow.entregas);
                scheduleRefresh();
                renderRowDetailModal(targetRow);
            });
        });

        detailBody.querySelectorAll('[data-entrega-cant]').forEach((input) => {
            input.addEventListener('change', function (event) {
                const pairIdx = parseInt(event.target.getAttribute('data-entrega-cant'), 10);
                const targetRow = getRowByUid(activeDetailRowUid);
                if (!targetRow || Number.isNaN(pairIdx)) {
                    return;
                }
                let qty = parseFloat(event.target.value) || 0;
                if (qty < 0) qty = 0;
                targetRow.entregas[pairIdx][1] = qty;
                targetRow.entregas = normalizeEntregas(targetRow.entregas);
                scheduleRefresh();
                renderRowDetailModal(targetRow);
            });
        });

        detailBody.querySelectorAll('[data-entrega-remove]').forEach((button) => {
            button.addEventListener('click', function (event) {
                const pairIdx = parseInt(event.currentTarget.getAttribute('data-entrega-remove'), 10);
                const targetRow = getRowByUid(activeDetailRowUid);
                if (!targetRow || Number.isNaN(pairIdx)) {
                    return;
                }

                targetRow.entregas.splice(pairIdx, 1);
                targetRow.entregas = normalizeEntregas(targetRow.entregas);
                scheduleRefresh();
                renderRowDetailModal(targetRow);
            });
        });

        const addEntregaBtn = detailBody.querySelector('#addEntregaBtn');
        if (addEntregaBtn) {
            addEntregaBtn.addEventListener('click', function () {
                const targetRow = getRowByUid(activeDetailRowUid);
                if (!targetRow) {
                    return;
                }
                targetRow.entregas.push(["", 0]);
                targetRow.entregas = normalizeEntregas(targetRow.entregas);
                scheduleRefresh();
                renderRowDetailModal(targetRow);
            });
        }
    }

    function openRowDetailModal(uid, triggerElement) {
        const row = getRowByUid(uid);
        if (!row) {
            return;
        }

        activeDetailRowUid = uid;
        lastFocusedBeforeModal = triggerElement || document.activeElement;
        renderRowDetailModal(row);
        const modal = document.getElementById('rowDetailModal');
        modal.classList.add('is-open');
        modal.removeAttribute('inert');
        modal.setAttribute('aria-hidden', 'false');

        const closeButton = document.getElementById('closeRowDetailModal');
        if (closeButton) {
            closeButton.focus();
        }
    }

    function closeRowDetailModal() {
        const modal = document.getElementById('rowDetailModal');

        const activeElement = document.activeElement;
        if (activeElement && modal.contains(activeElement) && typeof activeElement.blur === 'function') {
            activeElement.blur();
        }

        modal.classList.remove('is-open');
        modal.setAttribute('inert', '');
        modal.setAttribute('aria-hidden', 'true');

        if (lastFocusedBeforeModal && document.contains(lastFocusedBeforeModal) && typeof lastFocusedBeforeModal.focus === 'function') {
            lastFocusedBeforeModal.focus();
        }
    }

    function syncDetailModalAfterRefresh() {
        if (!activeDetailRowUid) {
            return;
        }

        const modal = document.getElementById('rowDetailModal');
        if (!modal.classList.contains('is-open')) {
            return;
        }

        const row = getRowByUid(activeDetailRowUid);
        if (!row) {
            closeRowDetailModal();
            activeDetailRowUid = null;
            return;
        }

        renderRowDetailModal(row);
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function escapeAttr(value) {
        return escapeHtml(value).replace(/`/g, '&#96;');
    }

    document.getElementById('addRowBtn').addEventListener('click', addNewRow);
    document.getElementById('saveLocalBtn').addEventListener('click', saveToLocal);
    document.getElementById('loadLocalBtn').addEventListener('click', loadFromLocal);
    document.getElementById('exportCsvBtn').addEventListener('click', exportToCSV);

    document.getElementById('searchInput').addEventListener('input', function (event) {
        activeFilters.search = event.target.value;
        scheduleRefresh();
    });

    document.getElementById('pendingOnlyToggle').addEventListener('change', function (event) {
        activeFilters.pendingOnly = event.target.checked;
        scheduleRefresh();
    });

    document.getElementById('closeRowDetailModal').addEventListener('click', function () {
        closeRowDetailModal();
    });

    document.getElementById('rowDetailModal').addEventListener('click', function (event) {
        if (event.target.id === 'rowDetailModal') {
            closeRowDetailModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeRowDetailModal();
        }
    });

    prepareInitialData();
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>