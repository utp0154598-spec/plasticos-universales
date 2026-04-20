<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<style>
    .bobina-container {
        max-width: 1200px;
        margin: 10px auto;
        padding: 10px;
    }

    .bobina-header {
        background: #2c5f8d;
        border-radius: 12px;
        padding: 15px;
        color: white;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
    }

    .bobina-header h2 {
        margin: 0;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .bobina-header .codigo-destacado {
        font-size: 42px;
        font-weight: bold;
        margin: 15px 0;
        letter-spacing: 2px;
    }

    .bobina-header p {
        margin: 0;
        font-size: 16px;
        opacity: 0.9;
    }

    .info-card {
        background: white;
        border-radius: 12px;
        padding: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        border-left: 5px solid #2c5f8d;
        margin-bottom: 12px;
    }

    .info-card h3 {
        color: #2c5f8d;
        margin-top: 0;
        margin-bottom: 12px;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-row {
        display: grid;
        grid-template-columns: 1fr 2fr;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #555;
    }

    .info-value {
        color: #333;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
        margin-top: 15px;
    }

    .stat-box {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        border: 2px solid #dee2e6;
    }

    .stat-value {
        font-size: 24px;
        font-weight: bold;
        color: #2c5f8d;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-disponible {
        background: #d4edda;
        color: #155724;
    }

    .badge-consumida {
        background: #fff3cd;
        color: #856404;
    }

    .badge-agotada {
        background: #f8d7da;
        color: #721c24;
    }

    .badge-calidad-a {
        background: #d4edda;
        color: #155724;
    }

    .badge-calidad-b {
        background: #fff3cd;
        color: #856404;
    }

    .badge-calidad-c {
        background: #f8d7da;
        color: #721c24;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    @media (max-width: 768px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .info-row {
            grid-template-columns: 1fr;
            gap: 5px;
        }

        .bobina-header .codigo-destacado {
            font-size: 28px;
        }
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #2c3e50;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        margin: 5px;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn:hover {
        background: #34495e;
    }

    .btn-secondary {
        background: #95a5a6;
    }

    .btn-secondary:hover {
        background: #7f8c8d;
    }

    .actions {
        text-align: center;
        margin-top: 20px;
    }

    .alert-info {
        background: #d1ecf1;
        border-left: 5px solid #0c5460;
        color: #0c5460;
        padding: 12px;
        border-radius: 6px;
        margin: 15px 0;
    }
</style>

<div class="bobina-container">
    <!-- Header -->
    <div class="bobina-header">
        <h2>🎞️ Trazabilidad de Bobina</h2>
        <div class="codigo-destacado"><?= htmlspecialchars($bobina['codigo_bobina']) ?></div>
        <p>Información completa de origen y uso</p>
    </div>

    <?php if ($bobina): ?>
        <div class="content-grid">
            <!-- Información General -->
            <div class="info-card">
                <h3>📋 Información General</h3>
                <div class="info-row">
                    <span class="info-label">Código:</span>
                    <span class="info-value"><strong><?= htmlspecialchars($bobina['codigo_bobina']) ?></strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Estado:</span>
                    <span class="info-value">
                        <span class="badge badge-<?= strtolower($bobina['estado']) ?>">
                            <?= htmlspecialchars($bobina['estado']) ?>
                        </span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Calidad:</span>
                    <span class="info-value">
                        <span class="badge badge-calidad-<?= strtolower($bobina['calidad']) ?>">
                            Calidad <?= htmlspecialchars($bobina['calidad']) ?>
                        </span>
                    </span>
                </div>
                <?php if (!empty($bobina['ubicacion'])): ?>
                <div class="info-row">
                    <span class="info-label">Ubicación:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['ubicacion']) ?></span>
                </div>
                <?php endif; ?>
                <div class="info-row">
                    <span class="info-label">Fecha Producción:</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($bobina['fecha_produccion'])) ?></span>
                </div>
                <?php if (!empty($bobina['hora_produccion'])): ?>
                <div class="info-row">
                    <span class="info-label">Hora:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['hora_produccion']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($bobina['turno'])): ?>
                <div class="info-row">
                    <span class="info-label">Turno:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['turno']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($bobina['operador'])): ?>
                <div class="info-row">
                    <span class="info-label">Operador:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['operador']) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Orden de Trabajo -->
            <div class="info-card">
                <h3>📦 Orden de Trabajo</h3>
                <div class="info-row">
                    <span class="info-label">Código Orden:</span>
                    <span class="info-value"><strong><?= htmlspecialchars($bobina['orden_codigo']) ?></strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Producto:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['producto']) ?></span>
                </div>
                <?php if (!empty($bobina['medida'])): ?>
                <div class="info-row">
                    <span class="info-label">Medida:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['medida']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($bobina['cliente_nombre'])): ?>
                <div class="info-row">
                    <span class="info-label">Cliente:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['cliente_nombre']) ?></span>
                </div>
                <?php endif; ?>
                <div class="info-row">
                    <span class="info-label">Operación:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['nombre_operacion']) ?></span>
                </div>
                <?php if (!empty($bobina['centro_trabajo'])): ?>
                <div class="info-row">
                    <span class="info-label">Centro de Trabajo:</span>
                    <span class="info-value"><?= htmlspecialchars($bobina['centro_trabajo']) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Especificaciones Técnicas -->
        <div class="info-card">
            <h3>⚙️ Especificaciones Técnicas</h3>
            <div class="stat-grid">
                <?php if (!empty($bobina['peso_kg'])): ?>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($bobina['peso_kg'], 2) ?></div>
                    <div class="stat-label">Peso (kg)</div>
                </div>
                <?php endif; ?>
                <?php if (!empty($bobina['metraje'])): ?>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($bobina['metraje'], 2) ?></div>
                    <div class="stat-label">Metraje (m)</div>
                </div>
                <?php endif; ?>
                <?php if (!empty($bobina['ancho_mm'])): ?>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($bobina['ancho_mm'], 0) ?></div>
                    <div class="stat-label">Ancho (mm)</div>
                </div>
                <?php endif; ?>
                <?php if (!empty($bobina['calibre_micras'])): ?>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($bobina['calibre_micras'], 2) ?></div>
                    <div class="stat-label">Calibre (µ)</div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Máquina -->
        <?php if (!empty($bobina['maquina_nombre'])): ?>
        <div class="info-card">
            <h3>🏭 Máquina de Producción</h3>
            <div class="info-row">
                <span class="info-label">Máquina:</span>
                <span class="info-value"><strong><?= htmlspecialchars($bobina['maquina_nombre']) ?></strong></span>
            </div>
            <?php if (!empty($bobina['maquina_serie'])): ?>
            <div class="info-row">
                <span class="info-label">Serie:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['maquina_serie']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['maquina_modelo'])): ?>
            <div class="info-row">
                <span class="info-label">Modelo:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['maquina_modelo']) ?></span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Especificaciones del Producto -->
        <?php if (!empty($bobina['codigo_bolsa']) || !empty($bobina['bag_descripcion']) || !empty($bobina['tipo_bolsa'])): ?>
        <div class="info-card">
            <h3>🛍️ Especificaciones del Producto</h3>
            <?php if (!empty($bobina['codigo_bolsa'])): ?>
            <div class="info-row">
                <span class="info-label">Código de Bolsa:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['codigo_bolsa']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['bag_descripcion'])): ?>
            <div class="info-row">
                <span class="info-label">Descripción:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['bag_descripcion']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['tipo_bolsa'])): ?>
            <div class="info-row">
                <span class="info-label">Tipo de Bolsa:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['tipo_bolsa']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['tipo_material'])): ?>
            <div class="info-row">
                <span class="info-label">Material:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['tipo_material']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['tipo_uso'])): ?>
            <div class="info-row">
                <span class="info-label">Tipo de Uso:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['tipo_uso']) ?></span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Dimensiones del Producto -->
        <?php if (!empty($bobina['bag_medida']) || !empty($bobina['ancho']) || !empty($bobina['largo']) || !empty($bobina['calibre']) || !empty($bobina['espesor'])): ?>
        <div class="info-card">
            <h3>📏 Dimensiones del Producto</h3>
            <?php if (!empty($bobina['bag_medida'])): ?>
            <div class="info-row">
                <span class="info-label">Medida:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['bag_medida']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['ancho'])): ?>
            <div class="info-row">
                <span class="info-label">Ancho:</span>
                <span class="info-value"><?= number_format($bobina['ancho'], 2) ?> cm</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['largo'])): ?>
            <div class="info-row">
                <span class="info-label">Largo:</span>
                <span class="info-value"><?= number_format($bobina['largo'], 2) ?> cm</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['calibre'])): ?>
            <div class="info-row">
                <span class="info-label">Calibre:</span>
                <span class="info-value"><?= number_format($bobina['calibre'], 2) ?> micras</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['espesor'])): ?>
            <div class="info-row">
                <span class="info-label">Espesor:</span>
                <span class="info-value"><?= number_format($bobina['espesor'], 2) ?> mm</span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Cantidad y Pesos del Producto -->
        <?php if (!empty($bobina['unidad_medida']) || !empty($bobina['bag_peso_kg']) || !empty($bobina['peso_unitario_g']) || !empty($bobina['piezas_por_paquete'])): ?>
        <div class="info-card">
            <h3>⚖️ Cantidad y Peso del Producto</h3>
            <?php if (!empty($bobina['unidad_medida'])): ?>
            <div class="info-row">
                <span class="info-label">Unidad de Medida:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['unidad_medida']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['piezas_por_paquete'])): ?>
            <div class="info-row">
                <span class="info-label">Piezas por Paquete:</span>
                <span class="info-value"><?= number_format($bobina['piezas_por_paquete']) ?> pzs</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['bag_peso_kg'])): ?>
            <div class="info-row">
                <span class="info-label">Peso Total:</span>
                <span class="info-value"><?= number_format($bobina['bag_peso_kg'], 2) ?> kg</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['peso_unitario_g'])): ?>
            <div class="info-row">
                <span class="info-label">Peso Unitario:</span>
                <span class="info-value"><?= number_format($bobina['peso_unitario_g'], 2) ?> g</span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Aditivos y Color -->
        <?php if (!empty($bobina['bag_aditivos']) || !empty($bobina['porcentaje_aditivo']) || !empty($bobina['color']) || !empty($bobina['porcentaje_color'])): ?>
        <div class="info-card">
            <h3>⚗️ Aditivos y Color</h3>
            <?php if (!empty($bobina['bag_aditivos'])): ?>
            <div class="info-row">
                <span class="info-label">Aditivos:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['bag_aditivos']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['porcentaje_aditivo'])): ?>
            <div class="info-row">
                <span class="info-label">Porcentaje de Aditivo:</span>
                <span class="info-value"><?= number_format($bobina['porcentaje_aditivo'], 2) ?>%</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['color'])): ?>
            <div class="info-row">
                <span class="info-label">Color:</span>
                <span class="info-value"><?= htmlspecialchars($bobina['color']) ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($bobina['porcentaje_color'])): ?>
            <div class="info-row">
                <span class="info-label">Porcentaje de Color:</span>
                <span class="info-value"><?= number_format($bobina['porcentaje_color'], 2) ?>%</span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Materia Prima Utilizada -->
        <?php if (!empty($materialOrigen) || !empty($bobina['materiaprima_usada'])): ?>
        <div class="info-card">
            <h3>🧪 Materia Prima Utilizada</h3>
            <?php if (!empty($materialOrigen)): ?>
                <div style="overflow-x:auto;">
                    <table class="stage-table" style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="text-align:left; padding:10px; border-bottom:1px solid #ddd;">Serial</th>
                                <th style="text-align:left; padding:10px; border-bottom:1px solid #ddd;">Tipo</th>
                                <th style="text-align:right; padding:10px; border-bottom:1px solid #ddd;">Consumido (kg)</th>
                                <th style="text-align:left; padding:10px; border-bottom:1px solid #ddd;">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materialOrigen as $mat): ?>
                                <tr>
                                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;">
                                        <a href="/intranet/index.php?action=verCostal&id=<?= (int)($mat['bag_id'] ?? 0) ?>">
                                            <?= htmlspecialchars($mat['serial'] ?? ('COSTAL-' . (int)($mat['bag_id'] ?? 0))) ?>
                                        </a>
                                    </td>
                                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;">
                                        <?= htmlspecialchars($mat['tipo_material'] ?? '-') ?>
                                    </td>
                                    <td style="padding:10px; border-bottom:1px solid #f0f0f0; text-align:right;">
                                        <?= number_format((float)($mat['cantidad_kg'] ?? 0), 2) ?>
                                    </td>
                                    <td style="padding:10px; border-bottom:1px solid #f0f0f0;">
                                        <?= !empty($mat['fecha_consumo']) ? date('d/m/Y H:i', strtotime($mat['fecha_consumo'])) : '-' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert-info">
                    <strong>Costales consumidos:</strong><br>
                    <?= nl2br(htmlspecialchars($bobina['materiaprima_usada'])) ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Historial de Uso -->
        <?php if (!empty($bobina['veces_usada']) && $bobina['veces_usada'] > 0): ?>
        <div class="info-card">
            <h3>📊 Historial de Consumo</h3>
            <div class="stat-grid">
                <div class="stat-box">
                    <div class="stat-value"><?= $bobina['veces_usada'] ?></div>
                    <div class="stat-label">Veces Consumida</div>
                </div>
                <?php if (!empty($bobina['total_consumido_kg'])): ?>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($bobina['total_consumido_kg'], 2) ?></div>
                    <div class="stat-label">Total Consumido (kg)</div>
                </div>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($bobina['peso_kg'] - $bobina['total_consumido_kg'], 2) ?></div>
                    <div class="stat-label">Peso Restante (kg)</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Observaciones -->
        <?php if (!empty($bobina['observaciones'])): ?>
        <div class="info-card">
            <h3>📝 Observaciones</h3>
            <p><?= nl2br(htmlspecialchars($bobina['observaciones'])) ?></p>
        </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert-info">
            ⚠️ No se encontró información de esta bobina.
        </div>
    <?php endif; ?>

    <!-- Acciones -->
    <div class="actions">
        <button onclick="window.print()" class="btn">🖨️ Imprimir</button>
        <a href="javascript:history.back()" class="btn btn-secondary">⬅️ Volver</a>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
