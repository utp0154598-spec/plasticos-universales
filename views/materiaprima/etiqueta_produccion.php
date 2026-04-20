<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta Materia Prima - <?= htmlspecialchars($costal['serial'] ?? '') ?></title>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        @page {
            size: 10cm 15cm;
            margin: 0;
        }
        
        body {
            width: 10cm;
            height: 15cm;
            padding: 8mm;
            font-family: 'Arial', sans-serif;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .etiqueta-header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 5mm;
            margin-bottom: 5mm;
        }
        
        .etiqueta-header h1 {
            font-size: 16pt;
            margin-bottom: 2mm;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .etiqueta-header .serial-box {
            font-size: 24pt;
            font-weight: bold;
            background: #3498db;
            color: white;
            padding: 4mm;
            border-radius: 3mm;
            display: inline-block;
            letter-spacing: 2px;
        }
        
        .info-section {
            background: #ecf0f1;
            padding: 4mm;
            border-radius: 2mm;
            margin-bottom: 3mm;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 2mm 0;
            border-bottom: 1px solid #bdc3c7;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            color: #7f8c8d;
            font-size: 10pt;
        }
        
        .info-value {
            color: #2c3e50;
            font-weight: bold;
            font-size: 11pt;
        }
        
        .material-badge {
            background: #27ae60;
            color: white;
            padding: 2mm 4mm;
            border-radius: 2mm;
            font-size: 11pt;
            font-weight: bold;
            display: inline-block;
            margin-top: 2mm;
        }
        
        .qr-section {
            text-align: center;
            margin: 5mm 0;
        }
        
        #qr-canvas {
            max-width: 5cm;
            height: auto;
        }
        
        .footer {
            text-align: center;
            font-size: 8pt;
            color: #7f8c8d;
            border-top: 2px solid #2c3e50;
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
    </style>
</head>
<body>
    <div class="etiqueta-header">
        <h1>MATERIA PRIMA</h1>
        <div class="serial-box"><?= htmlspecialchars($costal['serial']) ?></div>
    </div>
    
    <div class="info-section">
        <div class="info-row">
            <span class="info-label">MATERIAL:</span>
            <span class="info-value"><?= htmlspecialchars($costal['tipo_material']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">DESCRIPCIÓN:</span>
            <span class="info-value"><?= htmlspecialchars($costal['descripcion']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">PESO INICIAL:</span>
            <span class="info-value"><?= number_format($costal['peso_inicial'], 2) ?> kg</span>
        </div>
        <div class="info-row">
            <span class="info-label">PESO DISPONIBLE:</span>
            <span class="info-value"><?= number_format($costal['peso_disponible'], 2) ?> kg</span>
        </div>
        <?php if (!empty($costal['proveedor_nombre'])): ?>
        <div class="info-row">
            <span class="info-label">PROVEEDOR:</span>
            <span class="info-value"><?= htmlspecialchars($costal['proveedor_nombre']) ?></span>
        </div>
        <?php endif; ?>
        <?php if (!empty($costal['lote_proveedor'])): ?>
        <div class="info-row">
            <span class="info-label">LOTE:</span>
            <span class="info-value"><?= htmlspecialchars($costal['lote_proveedor']) ?></span>
        </div>
        <?php endif; ?>
        <div class="info-row">
            <span class="info-label">FECHA RECEPCIÓN:</span>
            <span class="info-value"><?= date('d/m/Y', strtotime($costal['fecha_recepcion'])) ?></span>
        </div>
    </div>
    
    <div class="qr-section">
        <canvas id="qr-canvas"></canvas>
    </div>
    
    <div class="footer">
        <p>Impreso: <?= date('d/m/Y H:i') ?></p>
        <p>Sistema de Producción</p>
    </div>
    
    <script>
        // Generar código QR con URL de trazabilidad
        const qrData = "<?= $GLOBALS['full_url'] ?>index.php?action=verCostal&serial=<?= urlencode($costal['serial']) ?>";
        const qr = qrcode(0, 'M');
        qr.addData(qrData);
        qr.make();
        
        const canvas = document.getElementById('qr-canvas');
        const size = 180;
        canvas.width = size;
        canvas.height = size;
        
        const ctx = canvas.getContext('2d');
        const cellSize = size / qr.getModuleCount();
        
        for (let row = 0; row < qr.getModuleCount(); row++) {
            for (let col = 0; col < qr.getModuleCount(); col++) {
                ctx.fillStyle = qr.isDark(row, col) ? '#000' : '#fff';
                ctx.fillRect(col * cellSize, row * cellSize, cellSize, cellSize);
            }
        }
        
        // Auto-imprimir después de 1 segundo
        setTimeout(() => {
            window.print();
        }, 1000);
    </script>
</body>
</html>
