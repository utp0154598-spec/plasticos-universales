<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<style>
.info-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-bottom: 30px;
}

.info-box {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 4px solid #28a745;
}

.info-box h4 {
    margin: 0 0 10px 0;
    color: #28a745;
}

.trazabilidad-section {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.trazabilidad-section h3 {
    margin-top: 0;
    padding-bottom: 10px;
    border-bottom: 2px solid #28a745;
}

.timeline {
    position: relative;
    padding-left: 40px;
    margin-top: 20px;
}

.timeline-item {
    position: relative;
    padding-bottom: 30px;
}

.timeline-item::before {
    content: "";
    position: absolute;
    left: -28px;
    top: 0;
    width: 2px;
    height: 100%;
    background: #ddd;
}

.timeline-item:last-child::before {
    display: none;
}

.timeline-marker {
    position: absolute;
    left: -36px;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #28a745;
    border: 3px solid white;
    box-shadow: 0 0 0 2px #28a745;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    border-left: 3px solid #28a745;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 10px;
    font-size: 0.85em;
    font-weight: bold;
}

.badge-success { background: #d4edda; color: #155724; }
.badge-warning { background: #fff3cd; color: #856404; }
.badge-danger { background: #f8d7da; color: #721c24; }
.badge-info { background: #d1ecf1; color: #0c5460; }

.material-card {
    background: #e7f5e9;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 10px;
    border-left: 4px solid #28a745;
}

.consumo-card {
    background: #fff8e1;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 10px;
    border-left: 4px solid #ffc107;
}
</style>

<h1>🎞️ Trazabilidad de Bobina</h1>

<div style="margin-bottom: 20px;">
    <a href="index.php?action=listarBobinas" class="btn">← Volver al Listado</a>
    <a href="index.php?action=etiquetaBobina&id=<?= $bobina['bobina_id'] ?>" class="btn btn-success" target="_blank">🏷️ Imprimir Etiqueta</a>
    <a href="index.php?action=editarBobina&id=<?= $bobina['bobina_id'] ?>" class="btn">✏️ Editar</a>
</div>

<!-- Información de la Bobina -->
<div class="info-container">
    <div class="info-box">
        <h4>📋 Código</h4>
        <strong style="font-size: 1.2em;"><?= htmlspecialchars($bobina['codigo_bobina']) ?></strong>
    </div>
    
    <div class="info-box">
        <h4>📊 Estado</h4>
        <span class="badge badge-<?= $bobina['estado'] == 'DISPONIBLE' ? 'success' : ($bobina['estado'] == 'EN_USO' ? 'warning' : 'info') ?>">
            <?= htmlspecialchars($bobina['estado']) ?>
        </span>
        <span class="badge badge-info">Calidad: <?= htmlspecialchars($bobina['calidad']) ?></span>
    </div>
    
    <div class="info-box">
        <h4>⚖️ Peso</h4>
        <strong><?= number_format($bobina['peso_kg'], 2) ?> kg</strong>
    </div>
    
    <?php if ($bobina['metraje']): ?>
    <div class="info-box">
        <h4>📏 Metraje</h4>
        <strong><?= number_format($bobina['metraje'], 2) ?> m</strong>
    </div>
    <?php endif; ?>
</div>

<div class="info-container">
    <?php if ($bobina['ancho_mm']): ?>
    <div class="info-box">
        <h4>📐 Ancho</h4>
        <strong><?= $bobina['ancho_mm'] ?> mm</strong>
    </div>
    <?php endif; ?>
    
    <?php if ($bobina['calibre_micras']): ?>
    <div class="info-box">
        <h4>📏 Calibre</h4>
        <strong><?= $bobina['calibre_micras'] ?> µm</strong>
    </div>
    <?php endif; ?>
    
    <div class="info-box">
        <h4>📅 Fecha de Producción</h4>
        <?= date('d/m/Y', strtotime($bobina['fecha_produccion'])) ?><br>
        <?= date('H:i', strtotime($bobina['hora_produccion'])) ?>
        <?php if ($bobina['turno']): ?>
            <br><small>Turno: <?= htmlspecialchars($bobina['turno']) ?></small>
        <?php endif; ?>
    </div>
    
    <?php if ($bobina['ubicacion']): ?>
    <div class="info-box">
        <h4>📍 Ubicación</h4>
        <?= htmlspecialchars($bobina['ubicacion']) ?>
    </div>
    <?php endif; ?>
</div>

<!-- Orden de Trabajo -->
<?php if ($bobina['orden_codigo']): ?>
<div class="trazabilidad-section">
    <h3>📋 Orden de Trabajo</h3>
    <div class="material-card">
        <?php if ($bobina['cliente_nombre']): ?>
            <strong>👤 Cliente:</strong> 
            <span style="font-weight: bold; color: #28a745;">
                <?= htmlspecialchars($bobina['cliente_nombre']) ?>
            </span><br>
        <?php endif; ?>
        
        <strong>Orden:</strong> 
        <a href="index.php?action=trazabilidad&wo=<?= $bobina['work_order_id'] ?>">
            <?= htmlspecialchars($bobina['orden_codigo']) ?>
        </a><br>
        <strong>Producto:</strong> <?= htmlspecialchars($bobina['producto'] ?? 'N/A') ?><br>
        <?php if ($bobina['nombre_operacion']): ?>
            <strong>Operación:</strong> <?= htmlspecialchars($bobina['nombre_operacion']) ?><br>
        <?php endif; ?>
        <?php if ($bobina['maquina_nombre']): ?>
            <strong>Máquina:</strong> <?= htmlspecialchars($bobina['maquina_nombre']) ?><br>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Trazabilidad hacia Atrás: Materia Prima Usada -->
<div class="trazabilidad-section">
    <h3>⬅️ Trazabilidad hacia Atrás: Materia Prima Utilizada</h3>
    
    <?php if (empty($materiales_origen)): ?>
        <div class="alert alert-info">No hay registro de consumo de materia prima para esta bobina</div>
    <?php else: ?>
        <div class="timeline">
            <?php foreach ($materiales_origen as $material): ?>
                <div class="timeline-item">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <strong>📦 Costal: 
                                    <a href="index.php?action=verCostal&id=<?= $material['bag_id'] ?>">
                                        <?= htmlspecialchars($material['serial']) ?>
                                    </a>
                                </strong><br>
                                <span style="color: #666;">
                                    Tipo: <?= htmlspecialchars($material['tipo_material']) ?><br>
                                    Proveedor: <?= htmlspecialchars($material['nombre_proveedor']) ?><br>
                                    Lote: <?= htmlspecialchars($material['numero_lote'] ?? 'N/A') ?>
                                </span>
                            </div>
                            <div style="text-align: right;">
                                <strong style="color: #e67e22; font-size: 1.1em;">
                                    <?= number_format($material['cantidad_kg'], 2) ?> kg
                                </strong><br>
                                <small style="color: #888;">consumidos</small>
                            </div>
                        </div>
                        <?php if ($material['fecha_consumo']): ?>
                            <div style="margin-top: 10px; font-size: 0.9em; color: #666;">
                                📅 <?= date('d/m/Y H:i', strtotime($material['fecha_consumo'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Resumen total -->
        <div style="background: #e7f5e9; padding: 15px; border-radius: 5px; margin-top: 20px;">
            <strong>Total Materia Prima Consumida:</strong>
            <span style="font-size: 1.3em; color: #28a745; float: right;">
                <?php 
                $total = array_sum(array_column($materiales_origen, 'cantidad_kg'));
                echo number_format($total, 2);
                ?> kg
            </span>
        </div>
    <?php endif; ?>
</div>

<!-- Trazabilidad hacia Adelante: Dónde se usó esta bobina -->
<div class="trazabilidad-section">
    <h3>➡️ Trazabilidad hacia Adelante: Consumo de esta Bobina</h3>
    
    <?php if (empty($consumos)): ?>
        <div class="alert alert-info">Esta bobina aún no ha sido utilizada en ninguna orden de producción</div>
    <?php else: ?>
        <div class="timeline">
            <?php foreach ($consumos as $consumo): ?>
                <div class="timeline-item">
                    <div class="timeline-marker" style="background: #ffc107; box-shadow: 0 0 0 2px #ffc107;"></div>
                    <div class="timeline-content" style="border-left-color: #ffc107;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <strong>📋 Orden: 
                                    <a href="index.php?action=trazabilidad&wo=<?= $consumo['work_order_id'] ?>">
                                        <?= htmlspecialchars($consumo['orden_codigo']) ?>
                                    </a>
                                </strong><br>
                                <span style="color: #666;">
                                    <?php if ($consumo['producto']): ?>
                                        Producto: <?= htmlspecialchars($consumo['producto']) ?><br>
                                    <?php endif; ?>
                                    <?php if ($consumo['operacion_nombre']): ?>
                                        Operación: <?= htmlspecialchars($consumo['operacion_nombre']) ?><br>
                                    <?php endif; ?>
                                    <?php if ($consumo['maquina_nombre']): ?>
                                        Máquina: <?= htmlspecialchars($consumo['maquina_nombre']) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div style="text-align: right;">
                                <?php if ($consumo['peso_consumido_kg']): ?>
                                    <strong style="color: #e67e22; font-size: 1.1em;">
                                        <?= number_format($consumo['peso_consumido_kg'], 2) ?> kg
                                    </strong><br>
                                    <small style="color: #888;">consumidos</small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($consumo['fecha_consumo']): ?>
                            <div style="margin-top: 10px; font-size: 0.9em; color: #666;">
                                📅 <?= date('d/m/Y H:i', strtotime($consumo['fecha_consumo'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php if ($bobina['observaciones']): ?>
<div class="trazabilidad-section">
    <h3>📝 Observaciones</h3>
    <div style="padding: 15px; background: #f8f9fa; border-radius: 5px;">
        <?= nl2br(htmlspecialchars($bobina['observaciones'])) ?>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
