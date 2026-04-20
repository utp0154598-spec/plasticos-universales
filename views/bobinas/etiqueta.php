<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <?php
        require_once __DIR__ . '/../../app/models/LabelConfigModel.php';
        $labelConfigModel = new LabelConfigModel();
        $labelConfig = $labelConfigModel->getBobinaConfig();
        if (isset($_GET['preview']) && $_GET['preview'] === '1') {
            $allowed = array_keys($labelConfigModel->getBobinaFieldDefinitions());
            $previewFields = is_array($_GET['fields'] ?? null) ? $_GET['fields'] : ($labelConfig['fields'] ?? []);
            $previewFields = array_values(array_unique(array_filter(array_map('strval', $previewFields), function ($f) use ($allowed) {
                return in_array($f, $allowed, true);
            })));
            if (count($previewFields) === 0) {
                $previewFields = $labelConfig['fields'] ?? [];
            }

            $labelConfig['width_cm'] = isset($_GET['width_cm']) ? (float)$_GET['width_cm'] : (float)($labelConfig['width_cm'] ?? 10);
            $labelConfig['height_cm'] = isset($_GET['height_cm']) ? (float)$_GET['height_cm'] : (float)($labelConfig['height_cm'] ?? 15);
            $labelConfig['width_cm'] = max(4.0, min(30.0, (float)$labelConfig['width_cm']));
            $labelConfig['height_cm'] = max(4.0, min(30.0, (float)$labelConfig['height_cm']));
            $labelConfig['title'] = substr(trim((string)($_GET['title'] ?? ($labelConfig['title'] ?? 'ETIQUETA BOBINA'))), 0, 60);
            $labelConfig['subtitle'] = substr(trim((string)($_GET['subtitle'] ?? ($labelConfig['subtitle'] ?? 'EXTRUSION'))), 0, 80);
            $labelConfig['fields'] = $previewFields;
        }

        $fieldVisibility = $labelConfig['fields'] ?? [];
        $showField = function ($key) use ($fieldVisibility) {
            return in_array($key, $fieldVisibility, true);
        };

        $pageWidthCm = (float)($labelConfig['width_cm'] ?? 10);
        $pageHeightCm = (float)($labelConfig['height_cm'] ?? 15);
        $labelTitle = trim((string)($labelConfig['title'] ?? 'ETIQUETA BOBINA'));
        $labelSubtitle = trim((string)($labelConfig['subtitle'] ?? 'EXTRUSION'));
        if ($labelTitle === '') $labelTitle = 'ETIQUETA BOBINA';
        if ($labelSubtitle === '') $labelSubtitle = 'EXTRUSION';
    ?>
    <title>Etiqueta Bobina - <?= htmlspecialchars($bobina['codigo_bobina']) ?></title>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <style>
        @page {
            size: <?= $pageWidthCm ?>cm <?= $pageHeightCm ?>cm;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: <?= $pageWidthCm ?>cm;
            height: <?= $pageHeightCm ?>cm;
            padding: 8mm;
            font-family: 'Arial', sans-serif;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .etiqueta-header {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 5mm;
            margin-bottom: 5mm;
        }

        .etiqueta-header h1 {
            font-size: 18pt;
            margin-bottom: 2mm;
            color: #333;
        }

        .etiqueta-header .codigo {
            font-size: 14pt;
            font-weight: bold;
            background: #f0f0f0;
            padding: 3mm;
            border-radius: 3mm;
            display: inline-block;
        }

        .qr-section {
            text-align: center;
            margin: 5mm 0;
        }

        #qr-canvas {
            max-width: 5cm;
            height: auto;
        }

        .info-section {
            background: #f8f8f8;
            padding: 4mm;
            border-radius: 2mm;
            margin-bottom: 3mm;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 2mm 0;
            border-bottom: 1px solid #ddd;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 9pt;
        }

        .info-value {
            color: #333;
            font-weight: bold;
            font-size: 9pt;
        }

        .specs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2mm;
            margin-bottom: 3mm;
        }

        .spec-box {
            background: #e7f5e9;
            padding: 3mm;
            border-radius: 2mm;
            text-align: center;
            border-left: 3px solid #28a745;
        }

        .spec-label {
            font-size: 8pt;
            color: #666;
            margin-bottom: 1mm;
        }

        .spec-value {
            font-size: 12pt;
            font-weight: bold;
            color: #28a745;
        }

        .calidad-badge {
            display: inline-block;
            padding: 2mm 4mm;
            border-radius: 3mm;
            font-weight: bold;
            font-size: 11pt;
        }

        .calidad-a { background: #28a745; color: white; }
        .calidad-b { background: #ffc107; color: #333; }
        .calidad-c { background: #ff8c00; color: white; }
        .calidad-rechazo { background: #dc3545; color: white; }

        .footer {
            text-align: center;
            font-size: 8pt;
            color: #666;
            border-top: 2px solid #333;
            padding-top: 3mm;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        .btn-print {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
            z-index: 1000;
        }

        .btn-close {
            position: fixed;
            top: 10px;
            right: 120px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="btn-print no-print">🖨️ Imprimir</button>
    <button onclick="window.close()" class="btn-close no-print">❌ Cerrar</button>

    <div class="etiqueta-header">
        <h1><?= htmlspecialchars($labelTitle) ?></h1>
        <?php if ($showField('serial_code')): ?>
            <div class="codigo"><?= htmlspecialchars($bobina['codigo_bobina']) ?></div>
        <?php endif; ?>
        <div style="margin-top: 2mm; font-size: 10pt; color: #555; font-weight: 600;"><?= htmlspecialchars($labelSubtitle) ?></div>
    </div>

    <div class="qr-section">
        <canvas id="qr-canvas"></canvas>
    </div>

    <!-- INFORMACIÓN SIMPLIFICADA PARA IMPRESIÓN -->
    <div class="info-section">
        <?php if ($showField('material')): ?>
        <div class="info-row">
            <span class="info-label">📦 Material:</span>
            <span class="info-value"><?= htmlspecialchars($bobina['producto'] ?? 'HDPE/LDPE') ?></span>
        </div>
        <?php endif; ?>
        
        <div class="info-row">
            <span class="info-label">� Ancho:</span>
            <span class="info-value"><?= htmlspecialchars($bobina['ancho_mm'] ?? $bobina['ancho'] ?? 'N/A') ?> mm</span>
        </div>

        <?php if ($showField('ancho')): ?>
        <div class="info-row">
            <span class="info-label">⚖️ Peso:</span>
            <span class="info-value"><?= number_format($bobina['peso_kg'] ?? 0, 2) ?> kg</span>
        </div>
        <?php endif; ?>

        <?php if ($showField('peso')): ?>

        <div class="info-row">
            <span class="info-label">📏 Calibre:</span>
            <span class="info-value"><?= htmlspecialchars($bobina['calibre_micras'] ?? $bobina['calibre'] ?? 'N/A') ?> µm</span>
        <?php endif; ?>
        </div>
        <?php if ($showField('calibre')): ?>

        <div class="info-row">
            <span class="info-label">📅 Fecha Salida:</span>
            <span class="info-value"><?= !empty($bobina['fecha_produccion']) ? date('d/m/Y', strtotime($bobina['fecha_produccion'])) : date('d/m/Y') ?></span>
        <?php endif; ?>
        </div>
        <?php if ($showField('fecha')): ?>
        
        <div class="info-row">
            <span class="info-label">⏰ Hora:</span>
            <span class="info-value"><?= !empty($bobina['hora_produccion']) ? date('H:i', strtotime($bobina['hora_produccion'])) : date('H:i') ?></span>
        <?php endif; ?>
        </div>
        <?php if ($showField('hora')): ?>
            <span class="info-label">🏷️ Serial/Costal:</span>
            <span class="info-value"><?= htmlspecialchars($bobina['origen_costal'] ?? 'Ver QR') ?></span>
        </div>
    </div>
        <?php endif; ?>

        <?php if ($showField('origen')): ?>
        <div class="info-row">

    <div class="footer">
        Escanea el QR para ver información completa<br>
        <?php endif; ?>
        <?= date('d/m/Y H:i') ?>
    </div>

    <script>
        // Generar QR Code con URL de trazabilidad
        const qrCodeText = "<?= $GLOBALS['full_url'] ?>index.php?action=verBobina&codigo=<?= urlencode($bobina['codigo_bobina']) ?>";
        
        const typeNumber = 0; // Auto
        const errorCorrectionLevel = 'M';
        const qr = qrcode(typeNumber, errorCorrectionLevel);
        qr.addData(qrCodeText);
        qr.make();
        
        const canvas = document.getElementById('qr-canvas');
        const ctx = canvas.getContext('2d');
        const cellSize = 8;
        const margin = cellSize * 2;
        const moduleCount = qr.getModuleCount();
        const canvasSize = moduleCount * cellSize + margin * 2;
        
        canvas.width = canvasSize;
        canvas.height = canvasSize;
        
        // Fondo blanco
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, canvasSize, canvasSize);
        
        // Dibujar QR
        ctx.fillStyle = '#000000';
        for (let row = 0; row < moduleCount; row++) {
            for (let col = 0; col < moduleCount; col++) {
                if (qr.isDark(row, col)) {
                    ctx.fillRect(
                        col * cellSize + margin,
                        row * cellSize + margin,
                        cellSize,
                        cellSize
                    );
                }
            }
        }
    </script>
</body>
</html>
