<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<a href="index.php?action=trazabilidad" class="btn btn-secondary" style="margin-bottom: 20px; display: inline-block;">← Atrás</a>

<style>
    .historial-header {
        background: #2c5f8d;
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
    }

    .historial-header h2 {
        color: white;
        margin: 0 0 10px 0;
    }

    .historial-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.95rem;
    }

    .historial-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .historial-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #2c5f8d;
    }

    .historial-table th {
        padding: 16px;
        text-align: left;
        font-weight: bold;
        color: #333;
        font-size: 0.9rem;
    }

    .historial-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #eee;
        font-size: 0.95rem;
    }

    .historial-table tbody tr:hover {
        background: #f8f9fa;
    }

    .historial-table tbody tr:last-child td {
        border-bottom: none;
    }

    .tiempo-badge {
        background: #e8f0ff;
        color: #2c5f8d;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
    }

    .usuario-badge {
        background: #fff3cd;
        color: #856404;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
    }

    .maquina-badge {
        background: #d1ecf1;
        color: #0c5460;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
    }

    .cantidad-badge {
        background: #d4edda;
        color: #155724;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
    }

    .merma-badge {
        background: #f8d7da;
        color: #721c24;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
    }

    .empty-state {
        background: white;
        border-radius: 12px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .empty-state p {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 20px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: bold;
        color: #2c5f8d;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #666;
    }

    .evento-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: bold;
        color: #fff;
        background: #6c757d;
    }

    .evento-create { background: #28a745; }
    .evento-update { background: #0d6efd; }
    .evento-consume { background: #fd7e14; }
    .evento-activate { background: #20c997; }
    .evento-deactivate { background: #dc3545; }
</style>

<?php if (isset($work_order_id) && !empty($historial)): ?>
    <div class="historial-header">
        <h2>📊 Historial de Producción</h2>
        <p>Seguimiento de todos los movimientos y registros de esta orden</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?= count($historial) ?></div>
            <div class="stat-label">Registros Totales</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= array_sum(array_map(fn($h) => $h['cantidad_registrada'], $historial)) ?></div>
            <div class="stat-label">Producción Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= array_sum(array_map(fn($h) => $h['merma'], $historial)) ?></div>
            <div class="stat-label">Merma Total</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= count(array_unique(array_column($historial, 'usuario_simulado'))) ?></div>
            <div class="stat-label">Usuarios Distintos</div>
        </div>
    </div>

    <table class="historial-table">
        <thead>
            <tr>
                <th>⏰ Hora</th>
                <th>👤 Usuario</th>
                <th>🏭 Proceso</th>
                <th>⚙️ Máquina</th>
                <th>📦 Cantidad</th>
                <th>🗑️ Merma</th>
                <th>📝 Observaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($historial as $registro): ?>
                <tr>
                    <td>
                        <span class="tiempo-badge">
                            <?= date('d/m/Y H:i:s', strtotime($registro['timestamp'])) ?>
                        </span>
                    </td>
                    <td>
                        <span class="usuario-badge">
                            <?= htmlspecialchars($registro['usuario_simulado']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($registro['nombre_operacion']) ?></td>
                    <td>
                        <?php if ($registro['machine_id']): ?>
                            <span class="maquina-badge">
                                <?= htmlspecialchars($registro['machine_nombre'] ?? 'N/A') ?>
                            </span>
                        <?php else: ?>
                            <span style="color: #999;">Sin máquina</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="cantidad-badge">
                            <?= $registro['cantidad_registrada'] ?> unidades
                        </span>
                    </td>
                    <td>
                        <?php if ($registro['merma'] > 0): ?>
                            <span class="merma-badge">
                                <?= $registro['merma'] ?> desecho
                            </span>
                        <?php else: ?>
                            <span style="color: #ccc;">-</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-style: italic; color: #666;">
                        <?= $registro['observaciones'] ? htmlspecialchars($registro['observaciones']) : '-' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (!empty($bitacoraCritica)): ?>
        <div style="margin-top: 40px;">
            <h3 style="color: #333; font-size: 1.1rem; margin-bottom: 15px; border-bottom: 2px solid #e0e0e0; padding-bottom: 8px;">
                📋 Registro de Cambios
            </h3>
            <div style="background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <?php foreach ($bitacoraCritica as $evento): ?>
                    <?php 
                        $tipoEvento = strtolower($evento['tipo_evento'] ?? '');
                        $icono = match($tipoEvento) {
                            'create' => '➕',
                            'update' => '✏️',
                            'delete' => '🗑️',
                            'consume' => '📦',
                            default => '🔧'
                        };
                    ?>
                    <div style="padding: 8px 0; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; color: #555;">
                        <span style="color: #999;"><?= date('d/m H:i', strtotime($evento['fecha_evento'])) ?></span>
                        <span style="margin: 0 8px;">·</span>
                        <strong style="color: #333;"><?= htmlspecialchars($evento['usuario'] ?? 'SISTEMA') ?></strong>
                        <span style="margin: 0 8px;">·</span>
                        <?= $icono ?> <?= htmlspecialchars($evento['descripcion'] ?? 'Sin descripción') ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Sección de Costales Utilizados -->
    <?php if (!empty($costalesUsados)): ?>
        <div style="margin-top: 40px;">
            <div class="historial-header">
                <h2>📦 Materia Prima Utilizada (Costales)</h2>
                <p>Visualiza de d&oacute;nde se tomaron los costales y qu&eacute; cantidad se us&oacute; en esta orden</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <?php foreach ($costalesUsados as $costal): ?>
                    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-left: 5px solid #2c5f8d;">
                        <div style="font-size: 1.2rem; font-weight: bold; color: #333; margin-bottom: 10px; font-family: 'Courier New', monospace;">
                            <?= htmlspecialchars($costal['serial']) ?>
                        </div>
                        
                        <div style="color: #666; font-size: 0.9rem; margin-bottom: 15px;">
                            <strong>Proveedor:</strong> <?= htmlspecialchars($costal['proveedor'] ?? 'N/A') ?><br>
                            <strong>Tipo:</strong> <?= htmlspecialchars($costal['tipo_material']) ?>
                        </div>

                        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 0.9rem;">
                                <div>
                                    <div style="color: #666;">Peso Inicial</div>
                                    <div style="font-weight: bold; color: #333;"><?= number_format($costal['peso_inicial'], 2) ?> kg</div>
                                </div>
                                <div>
                                    <div style="color: #666;">Disponible</div>
                                    <div style="font-weight: bold; color: <?= $costal['peso_disponible'] > 0 ? '#4CAF50' : '#F44336' ?>">
                                        <?= number_format($costal['peso_disponible'], 2) ?> kg
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="background: #2c5f8d; color: white; padding: 15px; border-radius: 8px; text-align: center;">
                            <div style="font-size: 0.85rem; opacity: 0.9; margin-bottom: 5px;">Usado en esta orden</div>
                            <div style="font-size: 1.8rem; font-weight: bold;">
                                <?= number_format($costal['cantidad_usada_en_orden'] ?? 0, 2) ?> kg
                            </div>
                        </div>

                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; font-size: 0.85rem; color: #666;">
                            <div><strong>Bobinas generadas:</strong> <?= $costal['bobinas_generadas'] ?? 0 ?></div>
                            <div><strong>&Uacute;ltimo uso:</strong> <?= $costal['ultimo_consumo'] ? date('d/m/Y H:i', strtotime($costal['ultimo_consumo'])) : 'N/A' ?></div>
                        </div>

                        <div style="margin-top: 10px; text-align: center;">
                            <a href="index.php?action=trazabilidadCostal&id=<?= $costal['bag_id'] ?>" 
                               style="color: #2c5f8d; text-decoration: none; font-weight: bold; font-size: 0.9rem;">
                                🔗 Ver Trazabilidad Completa →
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Detalle línea por línea de consumos -->
            <?php if (!empty($detalleConsumos)): ?>
                <div class="historial-header" style="margin-top: 30px;">
                    <h3 style="color: white; margin: 0;">📋 Detalle de Consumos</h3>
                    <p>Registro l&iacute;nea por l&iacute;nea de cada consumo de materia prima</p>
                </div>

                <table class="historial-table" style="margin-top: 20px;">
                    <thead>
                        <tr>
                            <th>Fecha/Hora</th>
                            <th>C&oacute;digo Costal</th>
                            <th>Tipo Material</th>
                            <th>Cantidad</th>
                            <th>Operaci&oacute;n</th>
                            <th>M&aacute;quina</th>
                            <th>Operador</th>
                            <th>Bobina Generada</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalleConsumos as $consumo): ?>
                            <tr>
                                <td>
                                    <span class="tiempo-badge">
                                        <?= date('d/m/Y H:i', strtotime($consumo['fecha_consumo'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <code style="background: #f0f0f0; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem;">
                                        <?= htmlspecialchars($consumo['serial']) ?>
                                    </code>
                                </td>
                                <td><?= htmlspecialchars($consumo['tipo_material']) ?></td>
                                <td>
                                    <span class="cantidad-badge">
                                        <?= number_format($consumo['cantidad_consumida'], 2) ?> kg
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($consumo['nombre_operacion'] ?? 'N/A') ?></td>
                                <td>
                                    <?php if ($consumo['maquina']): ?>
                                        <span class="maquina-badge">
                                            <?= htmlspecialchars($consumo['maquina']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="usuario-badge">
                                        <?= htmlspecialchars($consumo['operador'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($consumo['codigo_bobina']): ?>
                                        <code style="background: #e8f0ff; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; color: #2c5f8d;">
                                            <?= htmlspecialchars($consumo['codigo_bobina']) ?>
                                        </code>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>

<?php else: ?>
    <div class="historial-header">
        <h2>📊 Historial de Producción</h2>
    </div>
    <div class="empty-state">
        <p>📭 No hay movimientos registrados en el historial aún</p>
        <a href="index.php?action=trazabilidad" class="btn" style="display: inline-block;">← Volver</a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
