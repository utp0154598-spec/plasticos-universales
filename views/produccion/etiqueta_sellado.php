<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta Sellado</title>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <style>
        @page { size: 10cm 16cm; margin: 0; }

        /* Oculta cabeceras globales para esta vista de impresión */
        .app-header,
        .production-nav-container {
            display: none !important;
        }

        body {
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #eef4fb 0%, #e6edf6 40%, #dde6f1 100%);
            margin: 0;
            padding: 16px;
            min-height: 100vh;
        }

        .etiqueta-page {
            max-width: 420px;
            margin: 12px auto 28px;
        }

        .action-bar {
            position: sticky;
            top: 10px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            z-index: 9999;
            margin-bottom: 12px;
        }

        .action-bar button {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-imprimir { background: #28a745; color: white; }
        .btn-cerrar   { background: #6c757d; color: white; }

        .etiqueta {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(23, 47, 79, 0.16);
            border: 1px solid #dbe6f3;
            width: 100%;
        }

        .etiqueta-top {
            background: linear-gradient(135deg, #1a3a5c 0%, #2c6fad 100%);
            color: white;
            padding: 12px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .etiqueta-top .empresa {
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .etiqueta-top .tipo-etiqueta {
            font-size: 8pt;
            background: rgba(255,255,255,0.2);
            padding: 3px 8px;
            border-radius: 12px;
        }

        .cliente-banda {
            background: #e8f4fd;
            border-left: 5px solid #2c6fad;
            padding: 8px 14px;
        }

        .cliente-banda .label { font-size: 7pt; color: #6b7280; text-transform: uppercase; font-weight: bold; }
        .cliente-banda .valor { font-size: 13pt; font-weight: bold; color: #1a3a5c; }

        .qr-datos {
            display: flex;
            padding: 10px 14px;
            gap: 10px;
            align-items: flex-start;
        }

        .qr-wrap {
            flex-shrink: 0;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            padding: 4px;
        }

        #qr-canvas { display: block; width: 80px; height: 80px; }

        .datos-clave { flex: 1; display: flex; flex-direction: column; gap: 4px; }
        .dato-item { display: flex; flex-direction: column; }
        .dato-item .dk-label { font-size: 6.5pt; color: #9ca3af; text-transform: uppercase; font-weight: bold; line-height: 1; }
        .dato-item .dk-valor { font-size: 9pt; font-weight: bold; color: #111827; line-height: 1.2; }

        .divider { height: 1px; background: #e5e7eb; margin: 0 14px; }

        .specs { padding: 8px 14px; }
        .specs-title { font-size: 7pt; text-transform: uppercase; color: #6b7280; font-weight: bold; margin-bottom: 6px; }
        .specs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 8px;
        }
        .spec-cell { display: flex; justify-content: space-between; padding: 4px 6px; background: #f9fafb; border-radius: 4px; }
        .spec-cell .sc-label { font-size: 7pt; color: #6b7280; }
        .spec-cell .sc-valor { font-size: 7.5pt; font-weight: bold; color: #111827; }

        .cantidad-box {
            margin: 8px 14px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
            border-radius: 8px;
            padding: 8px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cantidad-box .cb-label { font-size: 8pt; opacity: 0.85; }
        .cantidad-box .cb-valor { font-size: 20pt; font-weight: bold; line-height: 1; }
        .cantidad-box .cb-unidad { font-size: 9pt; opacity: 0.9; }

        .aditivos-box {
            margin: 0 14px 8px;
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            border-radius: 0 6px 6px 0;
            padding: 6px 10px;
        }
        .aditivos-box .ad-label { font-size: 6.5pt; color: #92400e; text-transform: uppercase; font-weight: bold; }
        .aditivos-box .ad-valor { font-size: 7.5pt; color: #78350f; }

        .etiqueta-footer {
            background: #1a3a5c;
            color: rgba(255,255,255,0.7);
            text-align: center;
            font-size: 6.5pt;
            padding: 5px 14px;
        }

        @media (max-width: 520px) {
            body { padding: 10px; }
            .etiqueta-page { max-width: 100%; margin: 8px auto 20px; }
            .action-bar button { font-size: 12px; padding: 7px 12px; }
        }

        @media print {
            html, body {
                width: 10cm;
                background: white;
                padding: 0;
                margin: 0;
            }

            .app-header,
            .production-nav-container,
            .action-bar {
                display: none !important;
            }

            .etiqueta-page {
                width: 10cm;
                margin: 0;
            }

            .etiqueta {
                box-shadow: none;
                border: 1px solid #ccc;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<div class="etiqueta-page">

<div class="action-bar no-print">
    <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir</button>
    <button class="btn-cerrar"   onclick="window.history.back()">← Volver</button>
</div>

<?php
    $cantidad   = $output['cantidad_producida'] ?? 0;
    $unidad     = strtoupper($output['unidad_medida'] ?? 'PZAS');
    $esKg       = ($unidad === 'KG' || $unidad === 'KGS');
    $cantFmt    = $esKg ? number_format((float)$cantidad, 2) : number_format((int)$cantidad);
    $unidadLbl  = $esKg ? 'kg' : 'pzs';
    $outputId   = $output['operation_output_id'] ?? '';
    $baseUrl    = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
                  . '://' . $_SERVER['HTTP_HOST'];
    $qrUrl      = $baseUrl . '/index.php?action=verEtiquetaSellado&id=' . $outputId;
?>

<div class="etiqueta">

    <!-- Cabecera -->
    <div class="etiqueta-top">
        <div class="empresa">Plásticos Universales</div>
        <div class="tipo-etiqueta">SELLADO</div>
    </div>

    <!-- Cliente -->
    <div class="cliente-banda">
        <div class="label">👤 Cliente</div>
        <div class="valor"><?= htmlspecialchars($output['cliente_nombre'] ?? 'Sin cliente') ?></div>
    </div>

    <!-- QR + datos rápidos -->
    <div class="qr-datos">
        <div class="qr-wrap">
            <canvas id="qr-canvas"></canvas>
        </div>
        <div class="datos-clave">
            <div class="dato-item">
                <span class="dk-label">📋 Orden</span>
                <span class="dk-valor"><?= htmlspecialchars($output['orden_codigo'] ?? '-') ?></span>
            </div>
            <div class="dato-item">
                <span class="dk-label">📦 Producto</span>
                <span class="dk-valor"><?= htmlspecialchars($output['producto'] ?? '-') ?></span>
            </div>
            <div class="dato-item">
                <span class="dk-label">📏 Medidas/Corte</span>
                <span class="dk-valor"><?= htmlspecialchars($output['medida'] ?? '-') ?></span>
            </div>
            <div class="dato-item">
                <span class="dk-label">📅 Fecha</span>
                <span class="dk-valor"><?= !empty($output['created_at']) ? date('d/m/Y', strtotime($output['created_at'])) : date('d/m/Y') ?></span>
            </div>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Especificaciones -->
    <div class="specs">
        <div class="specs-title">Especificaciones</div>
        <div class="specs-grid">
            <?php if (!empty($output['ancho'])): ?>
            <div class="spec-cell">
                <span class="sc-label">Ancho</span>
                <span class="sc-valor"><?= number_format((float)$output['ancho'], 1) ?> cm</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($output['calibre'])): ?>
            <div class="spec-cell">
                <span class="sc-label">Calibre</span>
                <span class="sc-valor"><?= number_format((float)$output['calibre'], 0) ?> µ</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($output['espesor'])): ?>
            <div class="spec-cell">
                <span class="sc-label">Espesor</span>
                <span class="sc-valor"><?= number_format((float)$output['espesor'], 2) ?> mm</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($output['piezas_por_paquete'])): ?>
            <div class="spec-cell">
                <span class="sc-label">Pzs/paquete</span>
                <span class="sc-valor"><?= number_format((int)$output['piezas_por_paquete']) ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Cantidad producida -->
    <div class="cantidad-box">
        <div class="cb-label">Cantidad producida</div>
        <div>
            <span class="cb-valor"><?= $cantFmt ?></span>
            <span class="cb-unidad"> <?= $unidadLbl ?></span>
        </div>
    </div>

    <!-- Aditivos -->
    <?php if (!empty($output['aditivos'])): ?>
    <div class="aditivos-box">
        <div class="ad-label">Aditivos</div>
        <div class="ad-valor"><?= htmlspecialchars($output['aditivos']) ?></div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="etiqueta-footer">
        <?= date('d/m/Y H:i') ?> &nbsp;|&nbsp; ID: <?= $outputId ?>
    </div>

</div>

<script>
    const qrUrl = <?= json_encode($qrUrl) ?>;
    const qr = qrcode(0, 'M');
    qr.addData(qrUrl);
    qr.make();

    const canvas = document.getElementById('qr-canvas');
    const ctx = canvas.getContext('2d');
    const cell = 4;
    const mod  = qr.getModuleCount();
    const size = mod * cell;
    canvas.width  = size;
    canvas.height = size;
    canvas.style.width  = '80px';
    canvas.style.height = '80px';

    ctx.fillStyle = '#fff';
    ctx.fillRect(0, 0, size, size);
    ctx.fillStyle = '#000';
    for (let r = 0; r < mod; r++) {
        for (let c = 0; c < mod; c++) {
            if (qr.isDark(r, c)) ctx.fillRect(c * cell, r * cell, cell, cell);
        }
    }
</script>

</div>
</body>
</html>
