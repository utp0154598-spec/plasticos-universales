<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">
<style>
    .trazabilidad-container {
        padding: 30px;
        margin-bottom: 30px;
    }

    .costal-info {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 5px solid #2c5f8d;
    }

    .costal-info h2 {
        margin-top: 0;
        color: #333;
    }

    .costal-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .detail-item {
        background: white;
        padding: 12px;
        border-radius: 5px;
        border: 1px solid #dee2e6;
    }

    .detail-label {
        font-size: 0.8em;
        color: #666;
        text-transform: uppercase;
    }

    .detail-value {
        font-size: 1.2em;
        font-weight: bold;
        margin-top: 5px;
        color: #333;
    }

    /* Timeline - Flujo completo */
    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 4px;
        height: 100%;
        background: #333;
    }

    @media (max-width: 768px) {
        .timeline::before {
            left: 20px;
        }
    }

    .timeline-item {
        margin-bottom: 30px;
        position: relative;
    }

    .timeline-item:nth-child(odd) .timeline-content {
        margin-left: 0;
        margin-right: 52%;
        text-align: right;
    }

    .timeline-item:nth-child(even) .timeline-content {
        margin-left: 52%;
        margin-right: 0;
    }

    @media (max-width: 768px) {
        .timeline-item:nth-child(odd) .timeline-content,
        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 60px;
            margin-right: 0;
            text-align: left;
        }
    }

    .timeline-marker {
        position: absolute;
        left: 50%;
        top: 0;
        transform: translateX(-50%);
        width: 40px;
        height: 40px;
        background: #2c5f8d;
        border: 4px solid white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2em;
        z-index: 10;
    }

    @media (max-width: 768px) {
        .timeline-marker {
            left: 20px;
        }
    }

    .timeline-content {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .timeline-content h3 {
        margin-top: 0;
        color: #2c5f8d;
    }

    .timeline-stage-label {
        display: inline-block;
        background: #2c5f8d;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85em;
        font-weight: bold;
        margin-bottom: 10px;
    }

    /* Tablas de datos */
    .stage-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        background: white;
        border-radius: 5px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .stage-table th {
        background: #2c5f8d;
        color: white;
        padding: 12px;
        text-align: left;
        font-weight: bold;
    }

    .stage-table td {
        padding: 12px;
        border-bottom: 1px solid #e0e0e0;
    }

    .stage-table tr:hover {
        background: #f5f5f5;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.85em;
        font-weight: bold;
    }

    .badge-extrusion {
        background: #e3f2fd;
        color: #1976d2;
    }

    .badge-sellado {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    .badge-bobina {
        background: #e8f5e9;
        color: #388e3c;
    }

    /* Resumen de bobinas */
    .bobinas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .bobina-card {
        background: white;
        border: 2px solid #2c5f8d;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .bobina-card h4 {
        margin: 0 0 15px;
        color: #2c5f8d;
    }

    .bobina-spec {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        font-size: 0.9em;
    }

    .bobina-spec:last-child {
        border-bottom: none;
    }

    .spec-label {
        font-weight: bold;
        color: #666;
    }

    .spec-value {
        color: #333;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        background: #f5f5f5;
        border-radius: 8px;
        color: #999;
    }

    .back-link {
        margin-bottom: 20px;
    }

    .back-link a {
        color: #2c5f8d;
        text-decoration: none;
        font-weight: bold;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    .transform-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 16px;
        margin-top: 15px;
    }

    .transform-box {
        background: #fff;
        border: 1px solid #d9e2ec;
        border-radius: 8px;
        padding: 14px;
    }

    .root-badge {
        display: inline-block;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 999px;
        margin-top: 8px;
    }

    .root-yes {
        background: #e8f7eb;
        color: #1b7f3a;
        border: 1px solid #99d5ac;
    }

    .root-no {
        background: #fff7e6;
        color: #9a5a00;
        border: 1px solid #ffd38a;
    }

    .transform-list {
        margin: 10px 0 0 0;
        padding: 0;
        list-style: none;
    }

    .transform-list li {
        border-bottom: 1px dashed #dfe7ef;
        padding: 8px 0;
        font-size: 0.95em;
    }

    .transform-list li:last-child {
        border-bottom: none;
    }

    .consumo-resumen-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }

    .consumo-kpi {
        background: #fff;
        border: 1px solid #d9e2ec;
        border-radius: 8px;
        padding: 12px;
    }

    .consumo-kpi .kpi-label {
        font-size: 0.78em;
        color: #6b7280;
        text-transform: uppercase;
        font-weight: 700;
    }

    .consumo-kpi .kpi-value {
        margin-top: 6px;
        font-size: 1.25em;
        font-weight: 800;
        color: #1f2937;
    }

    .consumo-kpi.efectivo {
        border-left: 5px solid #2e7d32;
    }

    .consumo-kpi.merma {
        border-left: 5px solid #ef6c00;
    }

    .consumo-kpi.total {
        border-left: 5px solid #2c5f8d;
    }

    .consumo-kpi.diff {
        border-left: 5px solid #7b1fa2;
    }

    .tabla-consumo th {
        white-space: nowrap;
    }

    .tabla-consumo .col-num {
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .pill-material {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        background: #eef4ff;
        border: 1px solid #c9d9ff;
        color: #214a88;
        font-size: 0.82em;
        font-weight: 700;
    }
</style>

<div class="page-header">
    <h1>🔗 Trazabilidad Completa del Costal</h1>
    <div>
        <a href="index.php?action=listarCostales" class="btn btn-secondary">← Volver a costales</a>
    </div>
</div>

<?php if (!$costal): ?>
    <div class="card" style="padding: 40px;">
        <div class="empty-state">
            <h2>Costal no encontrado</h2>
            <p>El costal solicitado no existe en el sistema</p>
        </div>
    </div>
<?php else: ?>

<div class="card trazabilidad-container">
    <div class="costal-info">
        <h2>📦 Costal: <?= htmlspecialchars($costal['serial'] ?? $costal['codigo_master'] ?? 'N/A') ?></h2>
        
        <div class="costal-details">
            <div class="detail-item">
                <div class="detail-label">Estado</div>
                <div class="detail-value"><?= htmlspecialchars($costal['estado']) ?></div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Proveedor</div>
                <div class="detail-value"><?= htmlspecialchars($costal['proveedor_nombre'] ?? 'N/A') ?></div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Lote</div>
                <div class="detail-value"><?= htmlspecialchars($costal['lote_proveedor'] ?? 'N/A') ?></div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Tipo</div>
                <div class="detail-value"><?= htmlspecialchars($costal['tipo_material']) ?></div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Peso Inicial</div>
                <div class="detail-value"><?= number_format($costal['peso_inicial'], 2) ?> kg</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Peso Disponible</div>
                <div class="detail-value" style="color: <?= $costal['peso_disponible'] > 0 ? '#4caf50' : '#f44336' ?>">
                    <?= number_format($costal['peso_disponible'], 2) ?> kg
                </div>
            </div>
        </div>

        <?php if ($costal['observaciones']): ?>
            <div style="margin-top: 15px; padding: 12px; background: rgba(0,0,0,0.2); border-radius: 5px; border-left: 4px solid #ffd700;">
                <strong>Observaciones:</strong> <?= htmlspecialchars($costal['observaciones']) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$efectivo = (float)($consumoResumen['efectivo_kg'] ?? 0);
$mermaKg = (float)($consumoResumen['merma_kg'] ?? 0);
$totalConsumo = (float)($consumoResumen['total_kg'] ?? 0);
$delta = $totalConsumo - ($efectivo + $mermaKg);
?>

<div class="card" style="padding: 30px; margin-top: 30px;">
    <h2 style="margin: 0 0 10px 0; color: #333;">⚖️ Diferencia Entre Material Efectivo y Merma</h2>
    <p style="margin: 0 0 12px 0; color: #666;">
        Esta seccion separa claramente lo producido efectivo vs la merma registrada en cada movimiento.
    </p>

    <div class="consumo-resumen-grid">
        <div class="consumo-kpi efectivo">
            <div class="kpi-label">Material Efectivo</div>
            <div class="kpi-value"><?= number_format($efectivo, 2) ?> kg</div>
        </div>
        <div class="consumo-kpi merma">
            <div class="kpi-label">Merma Aplicada</div>
            <div class="kpi-value"><?= number_format($mermaKg, 2) ?> kg</div>
        </div>
        <div class="consumo-kpi total">
            <div class="kpi-label">Total Descontado</div>
            <div class="kpi-value"><?= number_format($totalConsumo, 2) ?> kg</div>
        </div>
        <div class="consumo-kpi diff">
            <div class="kpi-label">Diferencia (Total - Base - Merma)</div>
            <div class="kpi-value"><?= number_format($delta, 3) ?> kg</div>
        </div>
    </div>

    <?php if (empty($detalleConsumos)): ?>
        <div class="empty-state" style="margin-top: 16px;">Sin consumos registrados para este costal.</div>
    <?php else: ?>
        <table class="stage-table tabla-consumo" style="margin-top: 16px;">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Orden</th>
                    <th>Operacion</th>
                    <th>Material</th>
                    <th class="col-num">Efectivo (kg)</th>
                    <th class="col-num">Merma (kg)</th>
                    <th class="col-num">Total (kg)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalleConsumos as $mov): ?>
                    <tr>
                        <td><?= !empty($mov['fecha_consumo']) ? date('d/m/Y H:i', strtotime($mov['fecha_consumo'])) : 'N/A' ?></td>
                        <td><?= htmlspecialchars($mov['orden_codigo'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($mov['nombre_operacion'] ?? 'N/A') ?></td>
                        <td>
                            <?php if (!empty($mov['consumo_tipo_material'])): ?>
                                <span class="pill-material"><?= htmlspecialchars($mov['consumo_tipo_material']) ?></span>
                            <?php else: ?>
                                <span style="color:#666;">No especificado</span>
                            <?php endif; ?>
                        </td>
                        <td class="col-num"><?= $mov['consumo_efectivo_kg'] !== null ? number_format((float)$mov['consumo_efectivo_kg'], 2) : '-' ?></td>
                        <td class="col-num"><?= $mov['consumo_merma_kg'] !== null ? number_format((float)$mov['consumo_merma_kg'], 2) : '-' ?></td>
                        <td class="col-num"><?= number_format((float)($mov['consumo_total_kg'] ?? $mov['cantidad_consumida'] ?? 0), 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- PARTES Y UNIONES: CADENA COMPLETA -->
<div class="card" style="padding: 30px; margin-top: 30px;">
    <h2 style="margin: 0 0 12px 0; color: #333;">🧬 Cadena Completa de Particiones/Uniones</h2>
    <p style="margin: 0 0 10px 0; color: #666;">
        Aquí ves si este serial fue el inicial y toda su cadena de origen y derivados.
    </p>

    <span class="root-badge <?= !empty($transformChain['is_root']) ? 'root-yes' : 'root-no' ?>">
        <?= !empty($transformChain['is_root'])
            ? '✅ Serial raíz (no proviene de otra partición/unión)'
            : '🧩 Serial derivado (sí tiene origen en partición/unión)' ?>
    </span>

    <div class="transform-summary">
        <div class="transform-box">
            <h3 style="margin: 0 0 8px 0; color: #2c5f8d;">⬅️ Origen (hacia atrás)</h3>
            <?php if (empty($transformChain['ancestros'])): ?>
                <div class="empty-state" style="padding: 18px;">Sin ancestros registrados.</div>
            <?php else: ?>
                <ul class="transform-list">
                    <?php foreach ($transformChain['ancestros'] as $row): ?>
                        <li>
                            <strong>Nivel <?= (int)($row['depth'] ?? 1) ?></strong>
                            | <?= htmlspecialchars($row['event_type'] ?? '-') ?>
                            | <a href="index.php?action=verCostal&id=<?= (int)($row['source_bag_id'] ?? 0) ?>"><?= htmlspecialchars($row['source_serial'] ?? 'N/A') ?></a>
                            | <?= number_format((float)($row['cantidad_kg'] ?? 0), 2) ?> kg
                            <br>
                            <small style="color:#666;"><?= htmlspecialchars($row['created_by'] ?? 'SISTEMA') ?> · <?= !empty($row['created_at']) ? date('d/m/Y H:i', strtotime($row['created_at'])) : '-' ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="transform-box">
            <h3 style="margin: 0 0 8px 0; color: #2c5f8d;">➡️ Derivados (hacia adelante)</h3>
            <?php if (empty($transformChain['descendientes'])): ?>
                <div class="empty-state" style="padding: 18px;">Sin derivados registrados.</div>
            <?php else: ?>
                <ul class="transform-list">
                    <?php foreach ($transformChain['descendientes'] as $row): ?>
                        <li>
                            <strong>Nivel <?= (int)($row['depth'] ?? 1) ?></strong>
                            | <?= htmlspecialchars($row['event_type'] ?? '-') ?>
                            | <a href="index.php?action=verCostal&id=<?= (int)($row['target_bag_id'] ?? 0) ?>"><?= htmlspecialchars($row['target_serial'] ?? 'N/A') ?></a>
                            | <?= number_format((float)($row['cantidad_kg'] ?? 0), 2) ?> kg
                            <br>
                            <small style="color:#666;"><?= htmlspecialchars($row['created_by'] ?? 'SISTEMA') ?> · <?= !empty($row['created_at']) ? date('d/m/Y H:i', strtotime($row['created_at'])) : '-' ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- TIMELINE: FLUJO COMPLETO -->
<div class="card" style="padding: 30px; margin-top: 30px;">
    <h2 style="text-align: center; margin: 0 0 40px 0; color: #333;">Trazabilidad Completa del Ciclo de Vida</h2>

    <?php if (empty($bobinas)): ?>
        <div class="empty-state" style="border: 2px dashed #ddd;">
            <h3>👀 Sin historial de procesamiento</h3>
            <p>Este costal a&uacute;n no ha sido utilizado en ninguna operaci&oacute;n de extrusi&oacute;n o sellado.</p>
        </div>
    <?php else: ?>

        <div class="timeline">
        <?php foreach ($bobinas as $index => $evento): ?>
            <div class="timeline-item">
                <div class="timeline-marker">
                        🎞️
                </div>
                
                <div class="timeline-content">
                    <span class="timeline-stage-label">
                            🎞️ BOBINA PRODUCIDA
                    </span>
                    
                        <h3><?= htmlspecialchars($evento['codigo_bobina'] ?? 'Bobina') ?></h3>
                    
                    <table class="stage-table">
                        <tr>
                            <td><strong>Fecha:</strong></td>
                                <td><?= !empty($evento['fecha_produccion']) ? date('d/m/Y H:i', strtotime($evento['fecha_produccion'])) : 'N/A' ?></td>
                        </tr>
                        <tr>
                            <td><strong>M&aacute;quina:</strong></td>
                                <td><?= htmlspecialchars($evento['maquina_extrusion'] ?? 'No asignada') ?></td>
                        </tr>
                        <tr>
                            <td><strong>Cantidad:</strong></td>
                                <td><?= !empty($evento['peso_kg']) ? number_format($evento['peso_kg'], 2) : '0' ?> kg</td>
                        </tr>
                        <tr>
                            <td><strong>Producto Generado:</strong></td>
                                <td><?= htmlspecialchars($evento['producto'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <td><strong>Orden:</strong></td>
                                <td><?= htmlspecialchars($evento['orden_codigo'] ?? 'N/A') ?></td>
                        </tr>
                        <tr>
                            <td><strong>Operador:</strong></td>
                            <td><?= htmlspecialchars($evento['operador'] ?? 'No registrado') ?></td>
                        </tr>
                            <?php if (!empty($evento['turno'])): ?>
                            <tr>
                                    <td><strong>Turno:</strong></td>
                                    <td><?= htmlspecialchars($evento['turno']) ?></td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>

<!-- BOBINAS GENERADAS -->
<?php if (!empty($bobinas)): ?>
<div class="card" style="padding: 30px; margin-top: 30px;">
    <h2 style="margin: 0 0 20px 0; color: #333;">🎞️ Bobinas Generadas a Partir de Este Costal</h2>
    
    <div class="bobinas-grid">
        <?php foreach ($bobinas as $bobina): ?>
            <div class="bobina-card">
                <h4><?= htmlspecialchars($bobina['codigo_bobina']) ?></h4>
                
                <div class="bobina-spec">
                    <span class="spec-label">Estado:</span>
                    <span class="spec-value"><?= htmlspecialchars($bobina['estado']) ?></span>
                </div>
                
                <div class="bobina-spec">
                    <span class="spec-label">Calidad:</span>
                    <span class="spec-value"><?= htmlspecialchars($bobina['calidad']) ?></span>
                </div>
                
                <?php if (!empty($bobina['peso_kg'])): ?>
                    <div class="bobina-spec">
                        <span class="spec-label">Peso:</span>
                        <span class="spec-value"><?= number_format($bobina['peso_kg'], 2) ?> kg</span>
                    </div>
                <?php else: ?>
                    <div class="bobina-spec">
                        <span class="spec-label">Metraje:</span>
                        <span class="spec-value"><?= !empty($bobina['metraje']) ? number_format($bobina['metraje'], 2) : '0.00' ?> m</span>
                    </div>
                <?php endif; ?>
                
                <div class="bobina-spec">
                    <span class="spec-label">Producci&oacute;n:</span>
                    <span class="spec-value"><?= date('d/m/Y', strtotime($bobina['fecha_produccion'])) ?></span>
                </div>
                
                <div class="bobina-spec">
                    <span class="spec-label">Turno:</span>
                    <span class="spec-value"><?= htmlspecialchars($bobina['turno'] ?? 'N/A') ?></span>
                </div>
                
                <div class="bobina-spec">
                    <span class="spec-label">Operador:</span>
                    <span class="spec-value"><?= htmlspecialchars($bobina['operador'] ?? 'N/A') ?></span>
                </div>
                
                <div class="bobina-spec">
                    <span class="spec-label">M&aacute;quina:</span>
                    <span class="spec-value"><?= htmlspecialchars($bobina['maquina_extrusion'] ?? 'N/A') ?></span>
                </div>
                
                <div class="bobina-spec">
                    <span class="spec-label">Usos en Sellado:</span>
                    <span class="spec-value">
                        <span class="badge badge-sellado"><?= $bobina['usos_en_sellado'] ?></span>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>

</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
