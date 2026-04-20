<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta Mezcla - <?= date('d/m/Y', strtotime($output['created_at'])) ?></title>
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
            border-bottom: 3px solid #e74c3c;
            padding-bottom: 5mm;
            margin-bottom: 5mm;
        }
        
        .etiqueta-header h1 {
            font-size: 14pt;
            margin-bottom: 2mm;
            color: #e74c3c;
            font-weight: bold;
        }
        
        .etiqueta-header .cantidad-box {
            font-size: 20pt;
            font-weight: bold;
            background: #e74c3c;
            color: white;
            padding: 3mm;
            border-radius: 3mm;
            display: inline-block;
        }
        
        .info-section {
            background: #ecf0f1;
            padding: 3mm;
            border-radius: 2mm;
            margin-bottom: 3mm;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 1.5mm 0;
            border-bottom: 1px solid #bdc3c7;
            font-size: 9pt;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            color: #7f8c8d;
        }
        
        .info-value {
            color: #2c3e50;
            font-weight: bold;
        }
        
        .mezcla-section {
            background: #fff3cd;
            padding: 3mm;
            border-radius: 2mm;
            margin-bottom: 3mm;
            border-left: 3px solid #ffc107;
        }
        
        .mezcla-section h3 {
            font-size: 10pt;
            color: #856404;
            margin-bottom: 2mm;
            text-align: center;
        }
        
        .mezcla-item {
            display: grid;
            grid-template-columns: 60px 1fr 50px;
            gap: 2mm;
            padding: 2mm;
            background: white;
            border-radius: 2mm;
            margin-bottom: 2mm;
            font-size: 8pt;
        }
        
        .mezcla-item:last-child {
            margin-bottom: 0;
        }
        
        .mezcla-tipo {
            font-weight: bold;
            color: #333;
        }
        
        .mezcla-serial {
            color: #666;
            font-size: 7pt;
        }
        
        .mezcla-pct {
            text-align: right;
            font-weight: bold;
            color: #e74c3c;
            font-size: 9pt;
        }
        
        .qr-section {
            text-align: center;
            margin: 3mm 0;
        }
        
        #qr-canvas {
            max-width: 4cm;
            height: auto;
        }
        
        .footer {
            text-align: center;
            font-size: 7pt;
            color: #7f8c8d;
            border-top: 2px solid #2c3e50;
            padding-top: 2mm;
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
        <h1>🔥 MEZCLA EXTRUSIÓN</h1>
        <div class="cantidad-box"><?= number_format($output['cantidad_generada'], 2) ?> kg</div>
    </div>
    
    <div class="info-section">
        <?php if (!empty($output['orden_codigo'])): ?>
        <div class="info-row">
            <span class="info-label">Orden:</span>
            <span class="info-value"><?= htmlspecialchars($output['orden_codigo']) ?></span>
        </div>
        <?php endif; ?>
        <?php if (!empty($output['producto'])): ?>
        <div class="info-row">
            <span class="info-label">Producto:</span>
            <span class="info-value"><?= htmlspecialchars(substr($output['producto'], 0, 25)) ?></span>
        </div>
        <?php endif; ?>
        <div class="info-row">
            <span class="info-label">Operación:</span>
            <span class="info-value"><?= htmlspecialchars($output['nombre_operacion']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Fecha:</span>
            <span class="info-value"><?= date('d/m/Y H:i', strtotime($output['created_at'])) ?></span>
        </div>
    </div>
    
    <div class="mezcla-section">
        <h3>Composición de Materiales</h3>
        <?php foreach ($mezcla as $item): ?>
        <div class="mezcla-item">
            <div class="mezcla-tipo"><?= htmlspecialchars($item['tipo_material']) ?></div>
            <div class="mezcla-serial">
                Serial: <?= htmlspecialchars($item['serial']) ?><br>
                <span style="color: #999;"><?= number_format($item['cantidad_consumida'], 2) ?> kg</span>
            </div>
            <div class="mezcla-pct"><?= number_format($item['porcentaje'], 1) ?>%</div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="qr-section">
        <canvas id="qr-canvas"></canvas>
    </div>
    
    <div class="footer">
        <p>Etiqueta de Mezcla #<?= $output_id ?></p>
        <p>Impreso: <?= date('d/m/Y H:i') ?></p>
    </div>
    
    <script>
        // Generar código QR con información de la mezcla
        const qrData = "OUTPUT:<?= $output_id ?>|CANTIDAD:<?= $output['cantidad_generada'] ?>|MEZCLA:<?php 
            echo implode(',', array_map(function($item) {
                return $item['tipo_material'] . ':' . $item['porcentaje'] . '%';
            }, $mezcla));
        ?>";
        
        const qr = qrcode(0, 'M');
        qr.addData(qrData);
        qr.make();
        
        const canvas = document.getElementById('qr-canvas');
        const size = 150;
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
