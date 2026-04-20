<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<style>
    .etiqueta-container {
        max-width: 1200px;
        margin: 10px auto;
        padding: 10px;
    }

    .etiqueta-header {
        background: #28a745;
        border-radius: 12px;
        padding: 15px;
        color: white;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
    }

    .etiqueta-header h2 {
        margin: 0;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .etiqueta-header p {
        margin: 0;
        font-size: 16px;
        opacity: 0.9;
    }

    .info-card {
        background: white;
        border-radius: 12px;
        padding: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        border-left: 5px solid #28a745;
        margin-bottom: 12px;
    }

    .info-card h3 {
        color: #28a745;
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #555;
        font-size: 14px;
    }

    .info-value {
        color: #2ecc71;
        font-weight: 500;
        text-align: right;
        max-width: 50%;
        word-break: break-word;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-completada {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-activa {
        background: #cfe2ff;
        color: #0c63e4;
        border: 1px solid #b6d4fe;
    }

    .status-pendiente {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffecb5;
    }

    .status-bloqueada {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .qr-display-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        text-align: center;
        border-left: 5px solid #28a745;
        margin-bottom: 15px;
    }

    .qr-display-card h3 {
        color: #28a745;
        margin-top: 0;
        margin-bottom: 20px;
    }

    .qr-image {
        background: white;
        padding: 10px;
        border-radius: 8px;
        display: inline-block;
        border: 2px solid #28a745;
    }

    .qr-image img {
        max-width: 250px;
        height: auto;
        display: block;
    }

    .qr-url {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
        font-size: 12px;
        border: 1px solid #ddd;
        word-break: break-all;
    }

    .qr-url a {
        color: #28a745;
        text-decoration: none;
    }

    .qr-url a:hover {
        text-decoration: underline;
    }

    .production-section {
        background: white;
        border-radius: 12px;
        padding: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        border-left: 5px solid #28a745;
        margin-bottom: 15px;
    }

    .production-section h3 {
        color: #28a745;
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .highlight-box {
        background: #28a745;
        color: white;
        padding: 12px;
        border-radius: 12px;
        text-align: center;
        margin-bottom: 15px;
    }

    .highlight-box .main-value {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .highlight-box .sub-text {
        font-size: 14px;
        opacity: 0.9;
    }

    .production-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    .stat-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        border: 1px solid #ddd;
    }

    .stat-label {
        font-size: 12px;
        color: #666;
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .stat-value {
        font-size: 24px;
        color: #2ecc71;
        font-weight: bold;
    }

    .btn-group {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 30px;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        transition: all 0.3s;
        font-size: 14px;
    }

    .btn-primary {
        background: #2ecc71;
        color: white;
    }

    .btn-primary:hover {
        background: #27ae60;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(46, 204, 113, 0.4);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }

    .alert-warning {
        background: #fff3cd;
        border: 1px solid #ffc107;
        color: #856404;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .divider {
        height: 1px;
        background: #eee;
        margin: 20px 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .etiqueta-container {
            padding: 10px;
        }

        .etiqueta-header {
            padding: 20px;
        }

        .etiqueta-header h2 {
            font-size: 24px;
        }

        .etiqueta-header p {
            font-size: 14px;
        }

        .highlight-box {
            padding: 15px;
        }

        .highlight-box .main-value {
            font-size: 28px;
        }

        .highlight-box .sub-text {
            font-size: 12px;
        }

        .info-card {
            padding: 15px;
            margin-bottom: 15px;
        }

        .info-card h3 {
            font-size: 16px;
        }

        .info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .info-value {
            max-width: 100%;
            text-align: left;
        }

        .qr-display-card {
            padding: 20px;
        }

        .qr-image {
            padding: 15px;
        }

        .qr-image img {
            max-width: 200px;
        }

        .production-section {
            padding: 15px;
        }

        .production-stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .stat-value {
            font-size: 20px;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .etiqueta-header h2 {
            font-size: 20px;
        }

        .highlight-box .main-value {
            font-size: 24px;
        }

        .production-stats {
            grid-template-columns: 1fr;
        }

        .stat-box {
            padding: 12px;
        }
    }
</style>

<div class="etiqueta-container">
    <div class="etiqueta-header">
        <h2>🏷️ Trazabilidad de Etiqueta de Sellado</h2>
        <p>Información completa del registro de producción</p>
    </div>

    <?php if (!$etiquetaInfo): ?>
        <div class="alert-warning">
            <strong>⚠️ No hay información disponible</strong>
            <p>No se encontró información para esta etiqueta.</p>
        </div>
    <?php else: ?>
        <!-- Cantidad Producida Destacada -->
        <div class="highlight-box">
            <div class="main-value">
                <?= number_format($etiquetaInfo['cantidad_generada'], $etiquetaInfo['unidad_medida'] === 'KG' ? 2 : 0) ?>
            </div>
            <div class="sub-text">
                <?= $etiquetaInfo['unidad_medida'] === 'KG' ? 'KILOGRAMOS' : 'PIEZAS' ?> PRODUCIDAS
            </div>
            <div style="margin-top: 10px; font-size: 12px; opacity: 0.8;">
                📅 <?= date('d/m/Y H:i:s', strtotime($etiquetaInfo['fecha_produccion'])) ?>
            </div>
        </div>

        <!-- Información de la Etiqueta -->
        <div class="info-card">
            <h3>🏷️ Información de Etiqueta</h3>
            <div class="info-row">
                <label class="info-label">ID Etiqueta:</label>
                <value class="info-value"><strong><?= htmlspecialchars($etiquetaInfo['output_id']) ?></strong></value>
            </div>

            <div class="info-row">
                <label class="info-label">Código Serial:</label>
                <value class="info-value"><strong><?= htmlspecialchars($etiquetaInfo['etiqueta_serial'] ?? ('SERIAL-' . ($etiquetaInfo['output_id'] ?? ''))) ?></strong></value>
            </div>
            <div class="info-row">
                <label class="info-label">Fecha de Producción:</label>
                <value class="info-value"><?= date('d/m/Y H:i:s', strtotime($etiquetaInfo['fecha_produccion'])) ?></value>
            </div>
            <?php /* Campo operador no existe en operation_outputs
            if ($etiquetaInfo['operador']): ?>
            <div class="info-row">
                <label class="info-label">Operador:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['operador']) ?></value>
            </div>
            <?php endif; */ ?>
            <?php if ($etiquetaInfo['merma'] > 0): ?>
            <div class="info-row">
                <label class="info-label">Merma:</label>
                <value class="info-value" style="color: #dc3545;"><?= number_format($etiquetaInfo['merma'], 2) ?> <?= strtolower($etiquetaInfo['unidad_medida']) ?></value>
            </div>
            <?php endif; ?>
        </div>

        <!-- Información de la Orden -->
        <div class="info-card">
            <h3>📋 Información de Orden</h3>
            <div class="info-row">
                <label class="info-label">Código Orden:</label>
                <value class="info-value"><strong><?= htmlspecialchars($etiquetaInfo['orden_codigo']) ?></strong></value>
            </div>
            <div class="info-row">
                <label class="info-label">Producto:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['producto'] ?? 'N/A') ?></value>
            </div>
            <div class="info-row">
                <label class="info-label">Cliente:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['customer_nombre'] ?? 'N/A') ?></value>
            </div>
            <?php if ($etiquetaInfo['medida']): ?>
            <div class="info-row">
                <label class="info-label">Medida:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['medida']) ?></value>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <label class="info-label">Prioridad:</label>
                <value class="info-value">
                    <?php 
                    $prioridad = $etiquetaInfo['prioridad'] ?? 'NORMAL';
                    $colors = ['URGENTE' => '#dc3545', 'ALTA' => '#fd7e14', 'NORMAL' => '#28a745', 'BAJA' => '#6c757d'];
                    $bgColor = $colors[$prioridad] ?? '#2ecc71';
                    ?>
                    <span style="background: <?= $bgColor ?>; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                        <?= htmlspecialchars($prioridad) ?>
                    </span>
                </value>
            </div>
        </div>

        <!-- Información de la Operación -->
        <div class="info-card">
            <h3>⚙️ Detalles de Operación</h3>
            <div class="info-row">
                <label class="info-label">Operación:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['nombre_operacion']) ?></value>
            </div>
            <div class="info-row">
                <label class="info-label">Secuencia:</label>
                <value class="info-value">#<?= htmlspecialchars($etiquetaInfo['secuencia']) ?></value>
            </div>
            <div class="info-row">
                <label class="info-label">Estado Operación:</label>
                <value class="info-value">
                    <span class="status-badge status-<?= strtolower($etiquetaInfo['status']) ?>">
                        <?= htmlspecialchars($etiquetaInfo['status']) ?>
                    </span>
                </value>
            </div>
            <div class="info-row">
                <label class="info-label">Centro de Trabajo:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['work_center_nombre'] ?? 'N/A') ?></value>
            </div>
            <div class="info-row">
                <label class="info-label">Máquina:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['machine_nombre'] ?? 'Sin asignar') ?></value>
            </div>
        </div>

        <!-- Información del Producto -->
        <?php if ($etiquetaInfo['codigo_bolsa'] || $etiquetaInfo['piezas_por_paquete']): ?>
        <div class="info-card">
            <h3>🛍️ Especificaciones del Producto</h3>
            <?php if ($etiquetaInfo['codigo_bolsa']): ?>
            <div class="info-row">
                <label class="info-label">Código de Bolsa:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['codigo_bolsa']) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['bag_descripcion']): ?>
            <div class="info-row">
                <label class="info-label">Descripción:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['bag_descripcion']) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['tipo_bolsa']): ?>
            <div class="info-row">
                <label class="info-label">Tipo de Bolsa:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['tipo_bolsa']) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['tipo_material']): ?>
            <div class="info-row">
                <label class="info-label">Material:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['tipo_material']) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['tipo_uso']): ?>
            <div class="info-row">
                <label class="info-label">Tipo de Uso:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['tipo_uso']) ?></value>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Dimensiones y Medidas -->
        <?php if ($etiquetaInfo['bag_medida'] || $etiquetaInfo['ancho'] || $etiquetaInfo['largo'] || $etiquetaInfo['calibre'] || $etiquetaInfo['espesor']): ?>
        <div class="info-card">
            <h3>📏 Dimensiones</h3>
            <?php if ($etiquetaInfo['bag_medida']): ?>
            <div class="info-row">
                <label class="info-label">Medida:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['bag_medida']) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['ancho']): ?>
            <div class="info-row">
                <label class="info-label">Ancho:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['ancho'], 2) ?> cm</value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['largo']): ?>
            <div class="info-row">
                <label class="info-label">Largo:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['largo'], 2) ?> cm</value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['calibre']): ?>
            <div class="info-row">
                <label class="info-label">Calibre:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['calibre'], 2) ?> micras</value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['espesor']): ?>
            <div class="info-row">
                <label class="info-label">Espesor:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['espesor'], 2) ?> mm</value>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Cantidad y Pesos -->
        <?php if ($etiquetaInfo['unidad_medida'] || $etiquetaInfo['peso_kg'] || $etiquetaInfo['peso_unitario_g'] || $etiquetaInfo['piezas_por_paquete']): ?>
        <div class="info-card">
            <h3>⚖️ Cantidad y Peso</h3>
            <div class="info-row">
                <label class="info-label">Unidad de Medida:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['unidad_medida']) ?></value>
            </div>
            <?php if ($etiquetaInfo['unidad_medida'] === 'PIEZAS' && $etiquetaInfo['piezas_por_paquete']): ?>
            <div class="info-row">
                <label class="info-label">Piezas por Paquete:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['piezas_por_paquete']) ?> pzs</value>
            </div>
            <div class="info-row">
                <label class="info-label">Total Paquetes:</label>
                <value class="info-value"><?= number_format(ceil($etiquetaInfo['cantidad_generada'] / $etiquetaInfo['piezas_por_paquete'])) ?> paquetes</value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['peso_kg']): ?>
            <div class="info-row">
                <label class="info-label">Peso Total:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['peso_kg'], 2) ?> kg</value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['peso_unitario_g']): ?>
            <div class="info-row">
                <label class="info-label">Peso Unitario:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['peso_unitario_g'], 2) ?> g</value>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Aditivos y Color -->
        <?php if ($etiquetaInfo['bag_aditivos'] || $etiquetaInfo['porcentaje_aditivo'] || $etiquetaInfo['color'] || $etiquetaInfo['porcentaje_color']): ?>
        <div class="info-card">
            <h3>⚗️ Aditivos y Color</h3>
            <?php if ($etiquetaInfo['bag_aditivos']): ?>
            <div class="info-row">
                <label class="info-label">Aditivos:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['bag_aditivos']) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['porcentaje_aditivo']): ?>
            <div class="info-row">
                <label class="info-label">Porcentaje de Aditivo:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['porcentaje_aditivo'], 2) ?>%</value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['color']): ?>
            <div class="info-row">
                <label class="info-label">Color:</label>
                <value class="info-value"><?= htmlspecialchars($etiquetaInfo['color']) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['porcentaje_color']): ?>
            <div class="info-row">
                <label class="info-label">Porcentaje de Color:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['porcentaje_color'], 2) ?>%</value>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Materia Prima Consumida -->
        <div class="info-card">
            <h3>🎞️ Materia Prima Consumida</h3>
            <?php if ($etiquetaInfo['peso_consumido']): ?>
            <div class="info-row">
                <label class="info-label">Peso Total Consumido:</label>
                <value class="info-value"><?= number_format($etiquetaInfo['peso_consumido'], 2) ?> kg</value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['bobinas_usadas']): ?>
            <div class="info-row">
                <label class="info-label">Bobinas Utilizadas:</label>
                <value class="info-value" style="max-width: 60%; font-size: 12px;"><?= htmlspecialchars($etiquetaInfo['bobinas_usadas']) ?></value>
            </div>
            <?php endif; ?>
            <?php if (!empty($etiquetaInfo['costales_origen'])): ?>
            <div class="info-row" style="margin-top: 15px; padding-top: 15px; border-top: 2px solid #e0e0e0;">
                <label class="info-label">🔗 Trazabilidad de Costales (origen):</label>
                <value class="info-value" style="max-width: 100%; font-size: 11px; color: #555; line-height: 1.6;">
                    <?php
                        $costales = explode(' | ', $etiquetaInfo['costales_origen']);
                        foreach ($costales as $costal) {
                            echo '• ' . htmlspecialchars(trim($costal)) . '<br>';
                        }
                    ?>
                </value>
            </div>
            <?php endif; ?>

            <?php if (empty($etiquetaInfo['bobinas_usadas']) && empty($etiquetaInfo['costales_origen'])): ?>
            <div class="info-row" style="margin-top: 12px; border-top: 2px solid #e0e0e0; padding-top: 12px;">
                <label class="info-label">Estado de Trazabilidad:</label>
                <value class="info-value" style="max-width: 100%; color: #b26a00; font-size: 12px;">
                    Sin registros vinculados de bobinas/costales para esta etiqueta en los consumos historicos.
                </value>
            </div>
            <?php endif; ?>
        </div>

        <!-- Resumen de Producción de la Operación -->
        <div class="production-section">
            <h3>📊 Resumen de la Operación Completa</h3>
            
            <div class="production-stats">
                <div class="stat-box">
                    <div class="stat-label">Planeado Total</div>
                    <div class="stat-value"><?= number_format($etiquetaInfo['cantidad_planeada']) ?></div>
                    <small style="color: #999;"><?= htmlspecialchars(strtolower($etiquetaInfo['unidad_medida'])) ?></small>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Producido Total</div>
                    <div class="stat-value" style="color: #28a745;"><?= number_format($etiquetaInfo['total_producido_operacion']) ?></div>
                    <small style="color: #999;"><?= htmlspecialchars(strtolower($etiquetaInfo['unidad_medida'])) ?></small>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Pendiente Total</div>
                    <div class="stat-value" style="color: <?= $etiquetaInfo['pendiente_operacion'] > 0 ? '#dc3545' : '#28a745' ?>;"><?= number_format($etiquetaInfo['pendiente_operacion']) ?></div>
                    <small style="color: #999;"><?= htmlspecialchars(strtolower($etiquetaInfo['unidad_medida'])) ?></small>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Esta Etiqueta</div>
                    <div class="stat-value" style="color: #2ecc71;"><?= number_format($etiquetaInfo['cantidad_generada']) ?></div>
                    <small style="color: #999;"><?= htmlspecialchars(strtolower($etiquetaInfo['unidad_medida'])) ?></small>
                </div>
            </div>
        </div>

        <!-- Fechas Importantes -->
        <div class="info-card">
            <h3>📅 Fechas Importantes</h3>
            <?php if ($etiquetaInfo['fecha_programada']): ?>
            <div class="info-row">
                <label class="info-label">Fecha Programada:</label>
                <value class="info-value"><?= date('d/m/Y', strtotime($etiquetaInfo['fecha_programada'])) ?></value>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['fecha_entrega']): ?>
            <div class="info-row">
                <label class="info-label">Fecha Entrega:</label>
                <value class="info-value"><?= date('d/m/Y', strtotime($etiquetaInfo['fecha_entrega'])) ?></value>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <label class="info-label">Inicio Operación:</label>
                <value class="info-value"><?= $etiquetaInfo['fecha_inicio'] ? date('d/m/Y H:i', strtotime($etiquetaInfo['fecha_inicio'])) : 'No iniciada' ?></value>
            </div>
            <div class="info-row">
                <label class="info-label">Fin Operación:</label>
                <value class="info-value"><?= $etiquetaInfo['fecha_fin'] ? date('d/m/Y H:i', strtotime($etiquetaInfo['fecha_fin'])) : 'No completada' ?></value>
            </div>
        </div>

        <!-- QR Display -->
        <div class="qr-display-card">
            <h3>📱 Código QR de Trazabilidad</h3>
            <?php
            $base_url = (defined('APP_URL') && APP_URL)
                ? rtrim(APP_URL, '/') . '/'
                : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://')
                    . ($_SERVER['HTTP_HOST'] ?? 'localhost')
                    . '/';
            $qr_url = $base_url . "index.php?action=verEtiquetaSellado&id=" . $etiquetaInfo['output_id'];
            ?>
            <div class="qr-image">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= urlencode($qr_url) ?>&bgcolor=FFFFFF&color=000000" alt="QR Code">
            </div>
            <div class="qr-url">
                <strong>URL de Trazabilidad:</strong><br>
                <a href="<?= htmlspecialchars($qr_url) ?>" target="_blank">
                    <?= htmlspecialchars($qr_url) ?>
                </a>
            </div>
        </div>

        <!-- Observaciones -->
        <?php if ($etiquetaInfo['output_observaciones'] || $etiquetaInfo['orden_observaciones'] || $etiquetaInfo['aditivos']): ?>
        <div class="info-card">
            <h3>💬 Notas y Observaciones</h3>
            <?php if ($etiquetaInfo['output_observaciones']): ?>
            <div style="padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 3px solid #2ecc71; margin-bottom: 10px;">
                <strong>Observaciones de Producción:</strong><br>
                <?= nl2br(htmlspecialchars($etiquetaInfo['output_observaciones'])) ?>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['aditivos']): ?>
            <div style="padding: 15px; background: #d1ecf1; border-radius: 8px; border-left: 3px solid #17a2b8; margin-bottom: 10px;">
                <strong>Aditivos/Información Adicional:</strong><br>
                <?= nl2br(htmlspecialchars($etiquetaInfo['aditivos'])) ?>
            </div>
            <?php endif; ?>
            <?php if ($etiquetaInfo['orden_observaciones']): ?>
            <div style="padding: 15px; background: #fff3cd; border-radius: 8px; border-left: 3px solid #ffc107;">
                <strong>Observaciones de Orden:</strong><br>
                <?= nl2br(htmlspecialchars($etiquetaInfo['orden_observaciones'])) ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="descargarQR()">📥 Descargar QR</button>
            <button class="btn btn-primary" onclick="window.print()">🖨️ Imprimir</button>
            <a href="index.php?action=etiquetasSellado" class="btn btn-secondary">← Volver a Etiquetas</a>
        </div>
    <?php endif; ?>
</div>

<script>
    function descargarQR() {
        const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=<?= urlencode($qr_url ?? '') ?>&bgcolor=FFFFFF&color=000000';
        const link = document.createElement('a');
        link.href = qrUrl;
        link.download = 'qr-etiqueta-<?= htmlspecialchars($_GET['id']) ?>.png';
        link.click();
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
