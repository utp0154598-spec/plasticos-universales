<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
.traza-header {
    background: #2c5f8d;
    color: white;
    padding: 30px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.traza-section {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.info-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin: 15px 0;
}

.info-box {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    border-left: 4px solid #2c5f8d;
}

.info-box-label {
    font-size: 0.85em;
    color: #666;
    margin-bottom: 5px;
}

.info-box-value {
    font-size: 1.2em;
    font-weight: bold;
    color: #333;
}

.timeline-item {
    border-left: 3px solid #2c5f8d;
    padding-left: 20px;
    margin-bottom: 20px;
    position: relative;
}

.timeline-item:before {
    content: '●';
    position: absolute;
    left: -9px;
    color: #2c5f8d;
    font-size: 16px;
}

.badge-consumo {
    background: #ffc107;
    color: #333;
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 0.85em;
    font-weight: bold;
}

.transform-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 14px;
}

.transform-card {
    background: #f8fbff;
    border: 1px solid #d6e5f2;
    border-radius: 8px;
    padding: 14px;
}

.transform-card h4 {
    margin: 0 0 8px 0;
    color: #2c5f8d;
}

.acciones-costal {
    margin-top: 30px;
    margin-bottom: 30px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.btn-particionar-destacado {
    background: linear-gradient(135deg, #ff7b00, #ff4d00) !important;
    color: #fff !important;
    font-weight: 800;
    border: 2px solid #ffb36a;
    box-shadow: 0 0 0 4px rgba(255,123,0,0.18), 0 6px 16px rgba(255,77,0,0.28);
    animation: pulseParticion 1.4s infinite;
}

@keyframes pulseParticion {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-1px); }
}
</style>

<div class="page-header">
    <h1>📦 Trazabilidad de Costal: <?= htmlspecialchars($costal['serial'] ?? 'SIN SERIAL') ?></h1>
    <p><?= htmlspecialchars($costal['descripcion'] ?? 'Sin descripción') ?></p>
</div>

<div class="traza-section">
    <h3>📋 Informaci&oacute;n del Costal</h3>
    <div class="info-row">
        <div class="info-box">
            <div class="info-box-label">Proveedor</div>
            <div class="info-box-value"><?= htmlspecialchars($costal['proveedor_nombre'] ?? 'N/A') ?></div>
        </div>
        <div class="info-box">
            <div class="info-box-label">Lote Proveedor</div>
            <div class="info-box-value"><?= htmlspecialchars($costal['lote_proveedor'] ?? '-') ?></div>
        </div>
        <div class="info-box">
            <div class="info-box-label">Tipo de Material</div>
            <div class="info-box-value"><?= str_replace('_', ' ', $costal['tipo_material']) ?></div>
        </div>
        <div class="info-box">
            <div class="info-box-label">Estado</div>
            <div class="info-box-value"><?= htmlspecialchars($costal['estado']) ?></div>
        </div>
    </div>

    <div class="info-row">
        <div class="info-box">
            <div class="info-box-label">Peso Inicial</div>
            <div class="info-box-value"><?= number_format($costal['peso_inicial'], 2) ?> kg</div>
        </div>
        <div class="info-box">
            <div class="info-box-label">Peso Disponible</div>
            <div class="info-box-value" style="color: <?= $costal['peso_disponible'] > 0 ? '#28a745' : '#dc3545' ?>">
                <?= number_format($costal['peso_disponible'], 2) ?> kg
            </div>
        </div>
        <div class="info-box">
            <div class="info-box-label">Fecha Recepci&oacute;n</div>
            <div class="info-box-value"><?= ($costal['fecha_recepcion'] ? date('d/m/Y', strtotime($costal['fecha_recepcion'])) : '-') ?></div>
        </div>
        <?php if ($costal['ubicacion']): ?>
        <div class="info-box">
            <div class="info-box-label">Ubicaci&oacute;n</div>
            <div class="info-box-value"><?= htmlspecialchars($costal['ubicacion']) ?></div>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="traza-section">
    <h3>🔄 Trazabilidad Forward: &iquest;D&oacute;nde se us&oacute; este costal?</h3>
    
    <?php if (empty($trazabilidad)): ?>
        <div class="alert alert-info">Este costal a&uacute;n no ha sido consumido en ninguna producci&oacute;n</div>
    <?php else: ?>
        <div class="timeline">
            <?php foreach ($trazabilidad as $t): ?>
                <div class="timeline-item">
                    <div style="margin-bottom: 10px;">
                        <strong><?= date('d/m/Y H:i', strtotime($t['fecha_consumo'])) ?></strong>
                        <span class="badge-consumo">
                            Consumido: <?= number_format($t['cantidad_consumida'], 2) ?> kg
                        </span>
                    </div>
                    
                    <?php if ($t['codigo_bobina']): ?>
                        <div style="background: #e7f3ff; padding: 15px; border-radius: 5px; margin-top: 10px;">
                            <strong>🎞️ Bobina Producida:</strong> 
                            <a href="index.php?action=verBobina&id=<?= $t['bobina_id'] ?>" class="btn btn-sm btn-info">
                                <?= htmlspecialchars($t['codigo_bobina']) ?>
                            </a>
                            <?php if ($t['peso_kg']): ?>
                                <span style="margin-left: 15px;">Peso: <?= number_format($t['peso_kg'], 2) ?> kg</span>
                            <?php endif; ?>
                            <?php if ($t['metraje']): ?>
                                <span style="margin-left: 15px;">Metraje: <?= number_format($t['metraje'], 2) ?> m</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($t['orden_codigo']): ?>
                        <div style="margin-top: 8px;">
                            <strong>📋 Orden:</strong> 
                            <a href="index.php?action=trazabilidad&wo=<?= $t['work_order_id'] ?>">
                                <?= htmlspecialchars($t['orden_codigo']) ?>
                            </a>
                            - <?= htmlspecialchars($t['producto'] ?? '') ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($t['nombre_operacion']): ?>
                        <div style="margin-top: 8px; color: #666;">
                            <strong>Operaci&oacute;n:</strong> <?= htmlspecialchars($t['nombre_operacion']) ?>
                            <?php if ($t['maquina_nombre']): ?>
                                | <strong>M&aacute;quina:</strong> <?= htmlspecialchars($t['maquina_nombre']) ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($t['operador']): ?>
                        <div style="margin-top: 8px; color: #666; font-size: 0.9em;">
                            👤 Operador: <?= htmlspecialchars($t['operador']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="traza-section">
    <h3>🧬 Trazabilidad de Particiones/Uniones (Atrás y Adelante)</h3>
    <div class="transform-grid">
        <div class="transform-card">
            <h4>⬅️ Seriales de Origen (hacia atrás)</h4>
            <?php if (empty($origenesTransformacion)): ?>
                <div class="alert alert-info">Este serial no tiene registros de origen por partición/unión.</div>
            <?php else: ?>
                <?php foreach ($origenesTransformacion as $row): ?>
                    <div style="padding:8px 0; border-bottom:1px solid #e8eff6;">
                        <div>
                            <a href="index.php?action=verCostal&id=<?= (int)$row['source_bag_id'] ?>">
                                <?= htmlspecialchars($row['source_serial'] ?? 'N/A') ?>
                            </a>
                            <span style="margin-left:8px; color:#666;">(<?= number_format((float)($row['cantidad_kg'] ?? 0), 2) ?> kg)</span>
                        </div>
                        <small style="color:#666;">Evento: <?= htmlspecialchars($row['event_type'] ?? '-') ?> | <?= htmlspecialchars($row['created_by'] ?? 'SISTEMA') ?> | <?= !empty($row['created_at']) ? date('d/m/Y H:i', strtotime($row['created_at'])) : '-' ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="transform-card">
            <h4>➡️ Seriales Derivados (hacia adelante)</h4>
            <?php if (empty($derivadosTransformacion)): ?>
                <div class="alert alert-info">Este serial aún no ha generado seriales hijos ni uniones derivadas.</div>
            <?php else: ?>
                <?php foreach ($derivadosTransformacion as $row): ?>
                    <div style="padding:8px 0; border-bottom:1px solid #e8eff6;">
                        <div>
                            <a href="index.php?action=verCostal&id=<?= (int)$row['target_bag_id'] ?>">
                                <?= htmlspecialchars($row['target_serial'] ?? 'N/A') ?>
                            </a>
                            <span style="margin-left:8px; color:#666;">(<?= number_format((float)($row['cantidad_kg'] ?? 0), 2) ?> kg)</span>
                        </div>
                        <small style="color:#666;">Evento: <?= htmlspecialchars($row['event_type'] ?? '-') ?> | <?= htmlspecialchars($row['created_by'] ?? 'SISTEMA') ?> | <?= !empty($row['created_at']) ? date('d/m/Y H:i', strtotime($row['created_at'])) : '-' ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="acciones-costal">
    <a href="index.php?action=particionarCostal&id=<?= $costal['bag_id'] ?>" class="btn btn-particionar-destacado">
        ✂️ Particionar Serial (Nuevo)
    </a>
    <a href="index.php?action=trazabilidadCostal&id=<?= $costal['bag_id'] ?>" class="btn" style="background: #2c5f8d; color: white;">
        📊 Ver Trazabilidad Completa
    </a>
    <a href="index.php?action=etiquetaMasterCostal&id=<?= $costal['bag_id'] ?>" class="btn btn-success" target="_blank">
        🏷️ Imprimir Etiqueta Master
    </a>
    <a href="index.php?action=editorEtiquetaCostal" class="btn btn-secondary">
        ⚙️ Editar Plantilla
    </a>
    <a href="index.php?action=editarCostal&id=<?= $costal['bag_id'] ?>" class="btn">
        ✏️ Editar
    </a>
    <a href="index.php?action=unirCostales&id=<?= $costal['bag_id'] ?>" class="btn btn-info">
        🧩 Unir con Otros
    </a>
    <a href="index.php?action=listarCostales" class="btn btn-secondary">← Volver al Listado</a>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
