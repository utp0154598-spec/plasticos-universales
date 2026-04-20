<?php
// Cargar configuración de etiqueta
require_once __DIR__ . '/../../app/models/LabelConfigModel.php';
$labelConfigModel = new LabelConfigModel();
$labelConfig = $labelConfigModel->getCostalConfig();

if (isset($_GET['preview']) && $_GET['preview'] === '1') {
    $previewWidth = isset($_GET['width_cm']) ? (float)$_GET['width_cm'] : (float)($labelConfig['width_cm'] ?? 10);
    $previewHeight = isset($_GET['height_cm']) ? (float)$_GET['height_cm'] : (float)($labelConfig['height_cm'] ?? 15);
    $previewWidth = max(4.0, min(30.0, $previewWidth));
    $previewHeight = max(4.0, min(30.0, $previewHeight));

    $allowedFields = array_keys($labelConfigModel->getCostalFieldDefinitions());
    $previewFields = is_array($_GET['fields'] ?? null) ? $_GET['fields'] : ($labelConfig['fields'] ?? []);
    $previewFields = array_values(array_unique(array_filter(array_map('strval', $previewFields), function ($f) use ($allowedFields) {
        return in_array($f, $allowedFields, true);
    })));
    if (count($previewFields) === 0) {
        $previewFields = $labelConfig['fields'] ?? [];
    }

    $previewUseAcronym = false;
    if (isset($_GET['use_supplier_acronym'])) {
        $previewUseAcronym = in_array($_GET['use_supplier_acronym'], ['1', 'true', 'on'], true);
    } else {
        $previewUseAcronym = !empty($labelConfig['use_supplier_acronym']);
    }

    $previewAcronym = isset($_GET['supplier_acronym']) ? strtoupper(trim((string)$_GET['supplier_acronym'])) : (string)($labelConfig['supplier_acronym'] ?? '');
    $previewAcronym = preg_replace('/[^A-Z0-9\-\s]/', '', $previewAcronym);
    $previewAcronym = substr((string)$previewAcronym, 0, 20);

    $previewTitle = isset($_GET['title']) ? trim((string)$_GET['title']) : (string)($labelConfig['title'] ?? 'ETIQUETA MASTER');
    $previewSubtitle = isset($_GET['subtitle']) ? trim((string)$_GET['subtitle']) : (string)($labelConfig['subtitle'] ?? 'MATERIA PRIMA - COSTAL');
    $previewTitle = substr($previewTitle, 0, 60);
    $previewSubtitle = substr($previewSubtitle, 0, 80);

    $labelConfig['width_cm'] = $previewWidth;
    $labelConfig['height_cm'] = $previewHeight;
    $labelConfig['fields'] = $previewFields;
    $labelConfig['use_supplier_acronym'] = $previewUseAcronym;
    $labelConfig['supplier_acronym'] = $previewAcronym;
    $labelConfig['title'] = $previewTitle;
    $labelConfig['subtitle'] = $previewSubtitle;
}

// Dimensiones configuradas (se aplican al QR, no al marco de la etiqueta)
$widthCm = (float)($labelConfig['width_cm'] ?? 10);
$heightCm = (float)($labelConfig['height_cm'] ?? 15);

// Marco fijo de la etiqueta master
$frameWidthCm = 10;
$frameHeightCm = 15;

// Tamaño visual del QR (limitado para no romper el layout)
$qrWidthCm = max(2.5, min(9.0, $widthCm));
$qrHeightCm = max(2.5, min(9.0, $heightCm));

// Escala del PNG del QR para imprimir con buena nitidez.
$qrScale = (int)max(4, min(12, round((min($qrWidthCm, $qrHeightCm) * 37.8) / 33)));
$fieldsVisibles = $labelConfig['fields'] ?? [];
$useSupplierAcronym = !empty($labelConfig['use_supplier_acronym']);
$manualSupplierAcronym = (string)($labelConfig['supplier_acronym'] ?? '');

$buildAcronym = function ($text) {
    $source = strtoupper(trim((string)$text));
    if ($source === '') {
        return '';
    }

    $clean = preg_replace('/[^A-Z0-9\s]/', ' ', $source);
    $parts = preg_split('/\s+/', trim((string)$clean));
    $parts = array_values(array_filter($parts, function ($p) {
        return $p !== '';
    }));

    if (count($parts) === 0) {
        return '';
    }

    if (count($parts) === 1) {
        return substr($parts[0], 0, 3);
    }

    $letters = '';
    foreach ($parts as $piece) {
        $letters .= substr($piece, 0, 1);
        if (strlen($letters) >= 4) {
            break;
        }
    }

    return $letters;
};

// Helper para mostrar campo
$showField = function($fieldName) use ($fieldsVisibles) {
    $aliases = [
        'lote' => 'lote_proveedor',
        'lote_proveedor' => 'lote',
    ];

    if (in_array($fieldName, $fieldsVisibles, true)) {
        return true;
    }

    if (isset($aliases[$fieldName])) {
        return in_array($aliases[$fieldName], $fieldsVisibles, true);
    }

    return false;
};

$supplierName = (string)($costal['proveedor_nombre'] ?? 'N/A');
$supplierDisplay = $supplierName;
if ($useSupplierAcronym) {
    $supplierDisplay = trim($manualSupplierAcronym);
    if ($supplierDisplay === '') {
        $supplierDisplay = $buildAcronym($supplierName);
    }
    if ($supplierDisplay === '') {
        $supplierDisplay = 'N/A';
    }
}

$labelTitle = trim((string)($labelConfig['title'] ?? 'ETIQUETA MASTER'));
$labelSubtitle = trim((string)($labelConfig['subtitle'] ?? 'MATERIA PRIMA - COSTAL'));
if ($labelTitle === '') $labelTitle = 'ETIQUETA MASTER';
if ($labelSubtitle === '') $labelSubtitle = 'MATERIA PRIMA - COSTAL';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etiqueta Master - <?= htmlspecialchars($costal['serial'] ?? $costal['codigo_master'] ?? 'N/A') ?></title>
    <style>
        @page {
            size: <?= $frameWidthCm ?>cm <?= $frameHeightCm ?>cm;
            margin: 0;
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 8px;
            width: <?= $frameWidthCm ?>cm;
            height: <?= $frameHeightCm ?>cm;
            box-sizing: border-box;
            overflow: hidden;
            background: radial-gradient(circle at top, #eef4fb 0%, #e6edf6 45%, #dde6f1 100%);
        }
        
        .etiqueta {
            border: 1px solid #dbe6f3;
            border-radius: 10px;
            padding: 8px;
            height: 100%;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: white;
            box-shadow: 0 10px 22px rgba(23, 47, 79, 0.12);
        }
        
        .header {
            text-align: center;
            border-bottom: 0;
            border-radius: 8px;
            background: linear-gradient(135deg, #1a3a5c 0%, #2c6fad 100%);
            color: white;
            padding: 7px 6px;
            margin-bottom: 6px;
        }
        
        .header h1 {
            margin: 0 0 1px 0;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        .header h2 {
            margin: 0;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: normal;
        }
        
        .material-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 0;
            font-size: 8px;
            font-weight: bold;
            color: #000;
            margin-top: 2px;
            letter-spacing: 0.5px;
            border: 2px solid #000;
        }
        
        .material-baja { background: white; border: 2px solid #000; text-decoration: underline; }
        .material-alta { background: #999; color: white; }
        .material-lineal { background: white; border: 3px dashed #000; }
        .material-aditivo { background: #ddd; border: 2px dotted #000; }
        
        .qr-section {
            text-align: center;
            margin: 8px 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        
        .qr-code {
            width: min(<?= $qrWidthCm ?>cm, calc(100% - 6px));
            height: min(<?= $qrHeightCm ?>cm, calc(100% - 6px));
            margin: 0 auto;
            flex-shrink: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-code img {
            display: block;
            width: 100%;
            height: 100%;
        }
        
        .codigo-master {
            font-size: 14px;
            font-weight: bold;
            margin: 10px 0 0 0;
            text-align: center;
            letter-spacing: 1.2px;
            background: #eef5ff;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #c9dbf2;
            position: relative;
            z-index: 2;
        }
        
        .info-section {
            margin-top: auto;
            flex-shrink: 0;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            border-bottom: 1px dotted #999;
            font-size: 10px;
            line-height: 1.25;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            width: 45%;
            padding-right: 6px;
        }
        
        .info-value {
            width: 55%;
            text-align: right;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-weight: 600;
        }
        
        .peso-disponible {
            background: white;
            padding: 3px 6px;
            border-radius: 0;
            border: 2px solid #000;
            font-weight: bold;
        }
        
        .estado-badge {
            display: inline-block;
            padding: 1px 3px;
            border-radius: 0;
            font-size: 7px;
            font-weight: bold;
            color: #000;
            border: 1px solid #000;
        }
        
        .estado-disponible { background: white; }
        .estado-en_uso { background: #ccc; }
        .estado-agotado { background: #000; color: white; }
        
        .footer {
            text-align: center;
            margin-top: 6px;
            padding-top: 4px;
            border-top: 1px solid #000;
            font-size: 9px;
            flex-shrink: 0;
        }
        
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
</head>
<body>
    <div class="no-print" style="position: fixed; top: 8px; right: 8px; z-index: 1000;">
        <button onclick="window.print()" style="padding: 8px 14px; cursor: pointer; background: #2c5f8d; color: white; border: none; border-radius: 4px; font-size: 12px; margin-bottom: 4px; display: block;">
            🖨️ Imprimir
        </button>
        <button onclick="window.close()" style="padding: 8px 14px; cursor: pointer; background: #6c757d; color: white; border: none; border-radius: 4px; font-size: 12px; display: block;">
            ✖ Cerrar
        </button>
    </div>

    <div class="etiqueta">
        <div class="header">
            <h1><?= htmlspecialchars($labelTitle) ?></h1>
            <h2><?= htmlspecialchars($labelSubtitle) ?></h2>
            <?php
                $tipo = $costal['tipo_material'] ?? '';
                $claseMaterial = 'material-' . strtolower($tipo);
                if (!in_array(strtolower($tipo), ['baja', 'alta', 'lineal', 'aditivo'])) {
                    $claseMaterial = 'material-default';
                }
                // Mapeo de patrones para B/N
                $patronesBN = [
                    'BAJA' => '[BAJA DEN]',
                    'ALTA' => '[ALTA DEN]',
                    'LINEAL' => '[LINEAL]',
                    'ADITIVO' => '[ADITIVO]'
                ];
                $textoTipo = $patronesBN[$tipo] ?? $tipo;
            ?>
            <div style="margin-top: 4px; font-size: 10px; font-weight: bold; letter-spacing: 1px;">
                <?= htmlspecialchars($textoTipo) ?>
            </div>
        </div>
        
        <div class="qr-section">
            <div id="qrcode" class="qr-code"></div>
            <div class="codigo-master"><?= htmlspecialchars($costal['serial'] ?? $costal['codigo_master'] ?? 'S/N') ?></div>
        </div>
        
        <div class="info-section">
            <?php if ($showField('proveedor')): ?>
            <div class="info-row">
                <div class="info-label">PROVEEDOR:</div>
                <div class="info-value"><?= htmlspecialchars(substr($supplierDisplay, 0, 15)) ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($showField('lote')): ?>
            <div class="info-row">
                <div class="info-label">LOTE:</div>
                <div class="info-value"><?= htmlspecialchars($costal['lote_proveedor'] ?? '-') ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($showField('peso_inicial')): ?>
            <div class="info-row">
                <div class="info-label">PESO INICIAL:</div>
                <div class="info-value"><strong><?= number_format($costal['peso_inicial'] ?? 0, 1) ?> KG</strong></div>
            </div>
            <?php endif; ?>
            
            <?php if ($showField('peso_disponible')): ?>
            <div class="info-row">
                <div class="info-label">DISPONIBLE:</div>
                <div class="info-value peso-disponible"><?= number_format($costal['peso_disponible'] ?? 0, 1) ?> KG</div>
            </div>
            <?php endif; ?>
            
            <?php if ($showField('estado')): ?>
            <div class="info-row">
                <div class="info-label">ESTADO:</div>
                <div class="info-value">
                    <?php 
                        $estadoVal = htmlspecialchars($costal['estado'] ?? 'N/A');
                        $mostrarEstado = strtoupper($estadoVal);
                        if ($mostrarEstado === 'AGOTADO') $mostrarEstado = '✕ AGOTADO';
                        elseif ($mostrarEstado === 'EN_USO') $mostrarEstado = '⊙ EN_USO';
                        else $mostrarEstado = '✓ OK';
                    ?>
                    <strong><?= $mostrarEstado ?></strong>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($showField('fecha_recepcion')): ?>
            <div class="info-row">
                <div class="info-label">RECEPCIÓN:</div>
                <div class="info-value"><?= !empty($costal['fecha_recepcion']) ? date('d/m/y', strtotime($costal['fecha_recepcion'])) : 'N/A' ?></div>
            </div>
            <?php endif; ?>
            
            <?php if ($showField('fecha_vencimiento') && !empty($costal['fecha_vencimiento'])): ?>
            <div class="info-row">
                <div class="info-label">VENCIMIENTO:</div>
                <div class="info-value"><strong><?= date('d/m/y', strtotime($costal['fecha_vencimiento'])) ?></strong></div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            Trazabilidad · <?= date('d/m/y H:i') ?>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            try {
                if (typeof qrcode === 'function') {
                    var qrScale = <?= $qrScale ?>;
                    var qr = qrcode(0, 'M');
                    qr.addData('https://intranet.plasticosuniversales.mx/index.php?action=verCostal&serial=<?= urlencode($costal['serial'] ?? $costal['codigo_master'] ?? '') ?>');
                    qr.make();
                    document.getElementById('qrcode').innerHTML = qr.createImgTag(qrScale, 0);
                } else {
                    console.error('Biblioteca qrcode-generator no cargada');
                    document.getElementById('qrcode').innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:90px;background:#f0f0f0;color:#999;font-size:10px;border:1px solid #ddd;">QR ERROR</div>';
                }
            } catch (e) {
                console.error('Error generando QR:', e);
                document.getElementById('qrcode').innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:90px;background:#f0f0f0;color:#999;font-size:10px;border:1px solid #ddd;">ERROR QR</div>';
            }
        });
    </script>
</body>
</html>
