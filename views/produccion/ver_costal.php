<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<style>
    .costal-container {
        max-width: 1200px;
        margin: 10px auto;
        padding: 10px;
    }

    .costal-header {
        background: #2c5f8d;
        border-radius: 12px;
        padding: 15px;
        color: white;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
    }

    .costal-header h2 {
        margin: 0;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .costal-header .serial-destacado {
        font-size: 42px;
        font-weight: bold;
        margin: 15px 0;
        letter-spacing: 2px;
    }

    .costal-header p {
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

    .badge-en_uso {
        background: #cfe2ff;
        color: #0c63e4;
    }

    .badge-agotado {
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

        .costal-header .serial-destacado {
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

    .consumo-item {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 8px;
        border-left: 3px solid #2c5f8d;
    }

    .consumo-fecha {
        font-size: 12px;
        color: #666;
    }

    .progress-bar {
        width: 100%;
        height: 20px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
        margin: 10px 0;
    }

    .progress-fill {
        height: 100%;
        background: #2c5f8d;
        transition: width 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 12px;
        font-weight: bold;
    }
</style>

<div class="costal-container">
    <!-- Header -->
    <div class="costal-header">
        <h2>📦 Trazabilidad de Costal</h2>
        <div class="serial-destacado"><?= htmlspecialchars($costal['serial']) ?></div>
        <p>Información completa de materia prima</p>
    </div>

    <?php if ($costal): ?>
        <div class="content-grid">
            <!-- Información General -->
            <div class="info-card">
                <h3>📋 Información General</h3>
                <div class="info-row">
                    <span class="info-label">Serial:</span>
                    <span class="info-value"><strong><?= htmlspecialchars($costal['serial']) ?></strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipo de Material:</span>
                    <span class="info-value"><?= htmlspecialchars($costal['tipo_material']) ?></span>
                </div>
                <?php if (!empty($costal['descripcion'])): ?>
                <div class="info-row">
                    <span class="info-label">Descripción:</span>
                    <span class="info-value"><?= htmlspecialchars($costal['descripcion']) ?></span>
                </div>
                <?php endif; ?>
                <div class="info-row">
                    <span class="info-label">Estado:</span>
                    <span class="info-value">
                        <span class="badge badge-<?= strtolower($costal['estado']) ?>">
                            <?= htmlspecialchars($costal['estado']) ?>
                        </span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Fecha Recepción:</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($costal['fecha_recepcion'])) ?></span>
                </div>
                <?php if (!empty($costal['lote_proveedor'])): ?>
                <div class="info-row">
                    <span class="info-label">Lote Proveedor:</span>
                    <span class="info-value"><?= htmlspecialchars($costal['lote_proveedor']) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Proveedor -->
            <div class="info-card">
                <h3>🏢 Proveedor</h3>
                <div class="info-row">
                    <span class="info-label">Nombre:</span>
                    <span class="info-value"><strong><?= htmlspecialchars($costal['proveedor_nombre']) ?></strong></span>
                </div>
                <?php if (!empty($costal['proveedor_codigo'])): ?>
                <div class="info-row">
                    <span class="info-label">Código:</span>
                    <span class="info-value"><?= htmlspecialchars($costal['proveedor_codigo']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($costal['proveedor_contacto'])): ?>
                <div class="info-row">
                    <span class="info-label">Contacto:</span>
                    <span class="info-value"><?= htmlspecialchars($costal['proveedor_contacto']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($costal['proveedor_telefono'])): ?>
                <div class="info-row">
                    <span class="info-label">Teléfono:</span>
                    <span class="info-value"><?= htmlspecialchars($costal['proveedor_telefono']) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Información de Peso -->
        <div class="info-card">
            <h3>⚖️ Información de Peso</h3>
            <div class="stat-grid">
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($costal['peso_inicial'], 2) ?></div>
                    <div class="stat-label">Peso Inicial (kg)</div>
                </div>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($costal['peso_disponible'], 2) ?></div>
                    <div class="stat-label">Peso Disponible (kg)</div>
                </div>
                <?php 
                $peso_consumido = $costal['peso_inicial'] - $costal['peso_disponible'];
                $porcentaje_consumido = ($costal['peso_inicial'] > 0) ? ($peso_consumido / $costal['peso_inicial']) * 100 : 0;
                ?>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($peso_consumido, 2) ?></div>
                    <div class="stat-label">Peso Consumido (kg)</div>
                </div>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($porcentaje_consumido, 1) ?>%</div>
                    <div class="stat-label">Porcentaje Usado</div>
                </div>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $porcentaje_consumido ?>%">
                    <?= number_format($porcentaje_consumido, 1) ?>%
                </div>
            </div>
        </div>

        <!-- Bobinas Generadas -->
        <?php if (!empty($costal['bobinas_generadas'])): ?>
        <div class="info-card">
            <h3>🎞️ Bobinas Generadas</h3>
            <div class="alert-info">
                <strong>Bobinas producidas con este costal:</strong><br>
                <?= nl2br(htmlspecialchars(str_replace(', ', "\n", $costal['bobinas_generadas']))) ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Órdenes donde se usó -->
        <?php if (!empty($costal['ordenes_usadas'])): ?>
        <div class="info-card">
            <h3>📦 Órdenes de Trabajo</h3>
            <div class="alert-info">
                <strong>Órdenes donde se utilizó:</strong><br>
                <?= nl2br(htmlspecialchars(str_replace(', ', "\n", $costal['ordenes_usadas']))) ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Historial de Consumos -->
        <?php if (!empty($consumos) && count($consumos) > 0): ?>
        <div class="info-card">
            <h3>📊 Historial de Consumos</h3>
            <div class="stat-grid">
                <div class="stat-box">
                    <div class="stat-value"><?= count($consumos) ?></div>
                    <div class="stat-label">Número de Consumos</div>
                </div>
                <?php if (!empty($costal['total_consumido'])): ?>
                <div class="stat-box">
                    <div class="stat-value"><?= number_format($costal['total_consumido'], 2) ?></div>
                    <div class="stat-label">Total Consumido (kg)</div>
                </div>
                <?php endif; ?>
            </div>
            <div style="margin-top: 15px;">
                <h4 style="color: #666; font-size: 14px; margin-bottom: 10px;">Detalle de Consumos:</h4>
                <?php foreach (array_slice($consumos, 0, 10) as $consumo): ?>
                <div class="consumo-item">
                    <div class="consumo-fecha">
                        📅 <?= date('d/m/Y H:i', strtotime($consumo['fecha_consumo'])) ?>
                    </div>
                    <div>
                        <strong>Cantidad:</strong> <?= number_format($consumo['cantidad_consumida'], 2) ?> kg
                        <?php if (!empty($consumo['codigo_bobina'])): ?>
                        | <strong>Bobina:</strong> <?= htmlspecialchars($consumo['codigo_bobina']) ?>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($consumo['orden_codigo'])): ?>
                    <div>
                        <strong>Orden:</strong> <?= htmlspecialchars($consumo['orden_codigo']) ?>
                        <?php if (!empty($consumo['orden_producto'])): ?>
                        - <?= htmlspecialchars($consumo['orden_producto']) ?>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($consumo['nombre_operacion'])): ?>
                    <div>
                        <strong>Operación:</strong> <?= htmlspecialchars($consumo['nombre_operacion']) ?>
                        <?php if (!empty($consumo['centro_trabajo'])): ?>
                        (<?= htmlspecialchars($consumo['centro_trabajo']) ?>)
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($consumo['operador'])): ?>
                    <div><strong>Operador:</strong> <?= htmlspecialchars($consumo['operador']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($consumo['observaciones'])): ?>
                    <div style="font-size: 12px; color: #666;">
                        💬 <?= htmlspecialchars($consumo['observaciones']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if (count($consumos) > 10): ?>
                <div style="text-align: center; color: #666; font-size: 12px; margin-top: 10px;">
                    ... y <?= count($consumos) - 10 ?> consumo(s) más
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Observaciones -->
        <?php if (!empty($costal['observaciones'])): ?>
        <div class="info-card">
            <h3>📝 Observaciones</h3>
            <p><?= nl2br(htmlspecialchars($costal['observaciones'])) ?></p>
        </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert-info">
            ⚠️ No se encontró información de este costal.
        </div>
    <?php endif; ?>

    <!-- Acciones -->
    <div class="actions">
        <button onclick="window.print()" class="btn">🖨️ Imprimir</button>
        <a href="javascript:history.back()" class="btn btn-secondary">⬅️ Volver</a>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
