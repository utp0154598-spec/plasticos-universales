<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<?php 
// No incluir header/footer para etiqueta de impresión limpia

// Construir URL dinámica si qr_data es solo un operation_id
if (!empty($etiqueta['qr_data']) && is_numeric($etiqueta['qr_data'])) {
    require_once __DIR__ . '/../../helpers/helpers.php';
    $etiqueta['qr_data'] = get_dynamic_url('index.php?action=verQR&op=' . $etiqueta['qr_data']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta - <?= htmlspecialchars($etiqueta['codigo'] ?? '') ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        @page {
            size: A4;
            margin: 3mm;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: white;
            padding: 0;
            margin: 0;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }
        
        .etiqueta {
            width: 100%;
            max-width: 100%;
            padding: 2mm;
            margin: 0;
            background: white;
            color: #333;
            page-break-after: avoid;
            page-break-inside: avoid;
            overflow: hidden;
            box-sizing: border-box;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 3px;
            margin-bottom: 5px;
        }
        
        .header h1 {
            font-size: 18px;
            margin-bottom: 2px;
            color: #333;
        }
        
        .header p {
            font-size: 10px;
            color: #666;
        }
        
        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2px;
            margin-bottom: 3px;
            box-sizing: border-box;
            overflow: hidden;
        }
        
        .section {
            border: 1px solid #ccc;
            padding: 2px;
            border-radius: 0px;
            page-break-inside: avoid;
            overflow: hidden;
            box-sizing: border-box;
            min-width: 0;
        }
        
        .section h3 {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 3px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 1px;
        }
        
        .field {
            margin-bottom: 1px;
            font-size: 9px;
            overflow: hidden;
            box-sizing: border-box;
        }
        
        .field label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 0px;
        }
        
        .field value {
            color: #333;
            font-size: 10px;
            display: block;
            max-height: 30px;
            overflow: hidden;
            text-overflow: ellipsis;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }
        
        .field value.truncated {
            max-height: 20px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .qr-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3px;
            border: 1px solid #ddd;
            border-radius: 2px;
            margin-bottom: 5px;
            background: #fafafa;
            min-height: 70px;
        }
        
        .qr-section img {
            max-width: 60px;
            height: 60px;
            width: 60px;
            display: block;
            object-fit: contain;
        }
        
        .footer {
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 2px;
            margin-top: 5px;
            font-size: 8px;
        }
        
        .footer p {
            margin: 0px 0;
        }
        
        .alert {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 10px;
            border-radius: 3px;
            margin-bottom: 15px;
        }
        
        .btn-container {
            text-align: center;
            margin: 20px 0;
            display: print-none;
        }
        
        .btn {
            background: #2c5f8d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin: 0 5px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        @media print {
            html, body {
                margin: 0;
                padding: 0;
                width: 100%;
                height: 100%;
            }
            
            .btn-container {
                display: none !important;
            }
            
            .etiqueta {
                margin: 0;
                padding: 5mm;
                page-break-after: avoid;
                page-break-inside: avoid;
                page-break-before: avoid;
            }
            
            .optional-section {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="btn-container">
        <button class="btn" onclick="window.print()">🖨️ Imprimir</button>
        <a href="javascript:history.back()" class="btn">← Volver</a>
    </div>

    <?php if (!$etiqueta || !$etiqueta['material_disponible']): ?>
        <div class="alert">
            ⚠️ No se puede generar la etiqueta. El material no está disponible para esta orden.
        </div>
    <?php else: ?>
        <div class="etiqueta">
            <div class="header">
                <h1>ETIQUETA DE PRODUCCIÓN</h1>
                <p>Orden: <?= htmlspecialchars($etiqueta['codigo']) ?></p>
            </div>

            <div class="qr-section">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=<?= urlencode($etiqueta['qr_data'] ?? $etiqueta['codigo']) ?>" alt="QR Code">
            </div>

            <div class="content">
                <div class="section">
                    <h3>📋 Información General</h3>
                    <div class="field">
                        <label>Código:</label>
                        <value><?= htmlspecialchars($etiqueta['codigo']) ?></value>
                    </div>
                    <div class="field">
                        <label>Cliente:</label>
                        <value><?= htmlspecialchars($etiqueta['cliente_nombre'] ?? 'N/A') ?></value>
                    </div>
                    <div class="field">
                        <label>Producto:</label>
                        <value><?= htmlspecialchars($etiqueta['bag_code_descripcion'] ?? 'N/A') ?></value>
                    </div>
                </div>

                <div class="section">
                    <h3>📏 Especificaciones</h3>
                    <div class="field">
                        <label>Medida:</label>
                        <value><?= htmlspecialchars($etiqueta['medida'] ?? 'N/A') ?></value>
                    </div>
                    <div class="field">
                        <label>Cantidad:</label>
                        <value><?= number_format($etiqueta['cantidad_planeada'] ?? 0) ?> unid.</value>
                    </div>
                    <div class="field">
                        <label>Proceso:</label>
                        <value><?= htmlspecialchars($etiqueta['tipo_proceso'] ?? 'N/A') ?></value>
                    </div>
                </div>

                <div class="section">
                    <h3>📅 Fechas</h3>
                    <div class="field">
                        <label>Fecha de Producción:</label>
                        <value><?= date('d/m/Y', strtotime($etiqueta['fecha_produccion'] ?? 'now')) ?></value>
                    </div>
                    <div class="field">
                        <label>Fecha de Entrega:</label>
                        <value><?= date('d/m/Y', strtotime($etiqueta['fecha_entrega'] ?? 'now')) ?></value>
                    </div>
                    <div class="field">
                        <label>Prioridad:</label>
                        <value><?= $etiqueta['prioridad'] === 1 ? '🔴 Alta' : ($etiqueta['prioridad'] === 2 ? '🟡 Media' : '🟢 Baja') ?></value>
                    </div>
                </div>

                <?php if (!empty($etiqueta['aditivos'])): ?>
                    <div class="section optional-section">
                        <h3>🧪 Aditivos</h3>
                        <div class="field">
                            <value><?= htmlspecialchars($etiqueta['aditivos']) ?></value>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($etiqueta['observaciones'])): ?>
                <div class="section optional-section">
                    <h3>📝 Notas</h3>
                    <div class="field">
                        <value class="truncated"><?= htmlspecialchars(substr($etiqueta['observaciones'], 0, 100)) ?></value>
                    </div>
                </div>
            <?php endif; ?>

            <div class="footer">
                <p>Generado: <?= date('d/m/Y H:i:s') ?></p>
                <p>Sistema de Trazabilidad de Producción - Plásticos</p>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>