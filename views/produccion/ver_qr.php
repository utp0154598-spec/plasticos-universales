<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<?php 
// Construir URL dinámica si qr_data es solo un operation_id
if (!empty($operationInfo['qr_data']) && is_numeric($operationInfo['qr_data'])) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $operationInfo['qr_data'] = "{$protocol}://{$host}/index.php?action=verQR&op=" . $operationInfo['qr_data'];
}
?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

    <a href="index.php?action=trazabilidad" class="btn btn-secondary" style="margin-bottom: 1rem;">← Atrás</a>

    <style>
        main { max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem; }
        .card { margin-bottom: 1.5rem; }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #2c5f8d;
        }
        
        .info-item label {
            font-weight: 600;
            color: #555;
            font-size: 0.85rem;
            text-transform: uppercase;
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .info-item .value {
            display: block;
            color: #2c5f8d;
            font-weight: 500;
            font-size: 1rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-completada { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .status-activa { background: #cfe2ff; color: #0c63e4; border: 1px solid #b6d4fe; }
        .status-pendiente { background: #fff3cd; color: #856404; border: 1px solid #ffecb5; }
        .status-bloqueada { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .qr-display {
            text-align: center;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .qr-image {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            border: 2px solid #2c5f8d;
            display: inline-block;
            margin: 1rem 0;
        }
        
        .qr-image img { max-width: 250px; height: auto; }
        
        .qr-url {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            font-size: 0.85rem;
            border: 1px solid #ddd;
            word-break: break-all;
        }
        
        .qr-url a { color: #2c5f8d; text-decoration: none; }
        .qr-url a:hover { text-decoration: underline; }
        
        .progress-bar {
            width: 100%;
            height: 24px;
            background: #e9ecef;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1rem;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2c5f8d, #3498db);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 12px;
            transition: width 0.3s ease;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .stat-box {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        
        .stat-label { font-size: 0.75rem; color: #666; font-weight: 600; text-uppercase; margin-bottom: 0.5rem; }
        .stat-value { font-size: 1.5rem; color: #2c5f8d; font-weight: bold; }
        
        .divider { height: 1px; background: #eee; margin: 1rem 0; }
        
        @media (max-width: 768px) {
            main { padding: 0 1rem; }
            .info-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .qr-image img { max-width: 200px; }
        }
        
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>

    <?php if (!$operationInfo): ?>
        <div class="page-header">
            <h1>⚠️ Sin Información</h1>
            <p>No se encontró código QR o información para esta operación.</p>
        </div>
    <?php else: ?>
        <div class="page-header">
            <h1>🔗 Trazabilidad por Código QR</h1>
            <p>Información completa de la operación de producción</p>
        </div>

        <!-- Código QR -->
        <div class="card">
            <h3>🏷️ Código QR</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>ID Operación</label>
                    <div class="value"><?= htmlspecialchars($_GET['op']) ?></div>
                </div>
                <div class="info-item">
                    <label>Generado</label>
                    <div class="value"><?= $operationInfo['qr_created_at'] ? date('d/m/Y H:i:s', strtotime($operationInfo['qr_created_at'])) : 'N/A' ?></div>
                </div>
                <div class="info-item">
                    <label>QR ID</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['qr_id']) ?></div>
                </div>
            </div>
        </div>

        <!-- Información de Orden -->
        <div class="card">
            <h3>📋 Información de Orden</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Código Orden</label>
                    <div class="value"><strong><?= htmlspecialchars($operationInfo['orden_codigo']) ?></strong></div>
                </div>
                <div class="info-item">
                    <label>Producto</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['producto'] ?? 'N/A') ?></div>
                </div>
                <div class="info-item">
                    <label>Cliente</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['customer_nombre'] ?? 'N/A') ?></div>
                </div>
                <div class="info-item">
                    <label>Prioridad</label>
                    <div class="value">
                        <?php 
                        $prioridad = $operationInfo['prioridad'] ?? 'NORMAL';
                        $colors = ['URGENTE' => '#dc3545', 'ALTA' => '#fd7e14', 'NORMAL' => '#28a745', 'BAJA' => '#6c757d'];
                        $bgColor = $colors[$prioridad] ?? '#2c5f8d';
                        ?>
                        <span style="background: <?= $bgColor ?>; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">
                            <?= htmlspecialchars($prioridad) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detalles de Operación -->
        <div class="card">
            <h3>⚙️ Detalles de Operación</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Operación</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['nombre_operacion']) ?></div>
                </div>
                <div class="info-item">
                    <label>Secuencia</label>
                    <div class="value">#<?= htmlspecialchars((string)($operationInfo['secuencia'] ?? 'N/A')) ?></div>
                </div>
                <div class="info-item">
                    <label>Estado</label>
                    <div class="value">
                        <span class="status-badge status-<?= strtolower((string)($operationInfo['status'] ?? 'pendiente')) ?>">
                            <?= htmlspecialchars((string)($operationInfo['status'] ?? 'PENDIENTE')) ?>
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <label>Centro de Trabajo</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['work_center_nombre'] ?? 'N/A') ?></div>
                </div>
                <div class="info-item">
                    <label>Máquina</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['machine_nombre'] ?? 'Sin asignar') ?></div>
                </div>
            </div>
        </div>

        <!-- Fechas Importantes -->
        <div class="card">
            <h3>📅 Fechas Importantes</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Producción Programada</label>
                    <div class="value"><?= $operationInfo['fecha_produccion'] ? date('d/m/Y', strtotime($operationInfo['fecha_produccion'])) : 'N/A' ?></div>
                </div>
                <div class="info-item">
                    <label>Fecha Entrega</label>
                    <div class="value"><?= $operationInfo['fecha_entrega'] ? date('d/m/Y', strtotime($operationInfo['fecha_entrega'])) : 'N/A' ?></div>
                </div>
                <div class="info-item">
                    <label>Inicio Operación</label>
                    <div class="value"><?= $operationInfo['fecha_inicio'] ? date('d/m/Y H:i', strtotime($operationInfo['fecha_inicio'])) : 'No iniciada' ?></div>
                </div>
                <div class="info-item">
                    <label>Fin Operación</label>
                    <div class="value"><?= (isset($operationInfo['fecha_fin']) && $operationInfo['fecha_fin']) ? date('d/m/Y H:i', strtotime($operationInfo['fecha_fin'])) : 'No completada' ?></div>
                </div>
            </div>
        </div>

        <!-- QR Display -->
        <div class="card qr-display">
            <h3>📱 Código QR (Escaneable)</h3>
            <div class="qr-image">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= urlencode((string)($operationInfo['qr_data'] ?? '')) ?>&bgcolor=FFFFFF&color=000000" alt="QR Code">
            </div>
            <div class="qr-url">
                <strong>URL de Rastreo:</strong><br>
                <a href="<?= htmlspecialchars((string)($operationInfo['qr_data'] ?? '#')) ?>" target="_blank">
                    <?= htmlspecialchars((string)($operationInfo['qr_data'] ?? 'N/A')) ?>
                </a>
            </div>
        </div>

        <!-- Resumen de Producción -->
        <div class="card">
            <h3>📊 Resumen de Producción</h3>
            
            <?php
            $cantidad_planeada = (int)($operationInfo['cantidad_planeada'] ?? 0);
            $total_producido = (int)($operationInfo['total_producido'] ?? 0);
            $pendiente = (int)($operationInfo['pendiente'] ?? 0);
            $porcentaje = $cantidad_planeada > 0 ? round(($total_producido / $cantidad_planeada) * 100) : 0;
            $unidad = (stripos((string)($operationInfo['nombre_operacion'] ?? ''), 'extru') !== false) ? 'kg' : ((string)($operationInfo['unidad_medida'] ?? 'piezas'));
            ?>

            <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $porcentaje ?>%">
                    <?= $porcentaje ?>%
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-label">Planeado</div>
                    <div class="stat-value"><?= number_format($cantidad_planeada) ?></div>
                    <small style="color: #999;"><?= htmlspecialchars($unidad) ?></small>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Producido</div>
                    <div class="stat-value" style="color: #28a745;"><?= number_format($total_producido) ?></div>
                    <small style="color: #999;"><?= htmlspecialchars($unidad) ?></small>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Pendiente</div>
                    <div class="stat-value" style="color: <?= $pendiente > 0 ? '#dc3545' : '#28a745' ?>;"><?= number_format($pendiente) ?></div>
                    <small style="color: #999;"><?= htmlspecialchars($unidad) ?></small>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Registros</div>
                    <div class="stat-value" style="color: #2c5f8d;"><?= isset($operationInfo['registros_produccion']) ? $operationInfo['registros_produccion'] : '0' ?></div>
                    <small style="color: #999;">registros</small>
                </div>
            </div>

            <?php if (isset($operationInfo['total_merma']) && $operationInfo['total_merma'] > 0): ?>
            <div class="divider"></div>
            <p><strong>Merma Total:</strong> <span style="color: #dc3545;"><?= number_format($operationInfo['total_merma']) ?> <?= htmlspecialchars($unidad) ?></span></p>
            <?php endif; ?>
        </div>

        <!-- Especificaciones del Producto -->
        <?php if (isset($operationInfo['codigo_bolsa']) && $operationInfo['codigo_bolsa']): ?>
        <div class="card">
            <h3>🛍️ Especificaciones del Producto</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Código de Bolsa</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['codigo_bolsa']) ?></div>
                </div>
                <div class="info-item">
                    <label>Unidad de Medida</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['unidad_medida'] ?? 'N/A') ?></div>
                </div>
                <div class="info-item">
                    <label>Medida</label>
                    <div class="value"><?= htmlspecialchars($operationInfo['medida'] ?? 'N/A') ?></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Observaciones -->
        <?php if (isset($operationInfo['observaciones']) && $operationInfo['observaciones']): ?>
        <div class="card">
            <h3>💬 Observaciones</h3>
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 8px; border-left: 3px solid #ffc107;">
                <?= htmlspecialchars($operationInfo['observaciones']) ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="btn-group" style="margin-top: 2rem; justify-content: flex-start; gap: 1rem;">
            <button class="btn btn-primary" onclick="descargarQR()">📥 Descargar QR</button>
            <button class="btn btn-primary" onclick="window.print()">🖨️ Imprimir</button>
            <a href="index.php?action=trazabilidad" class="btn btn-secondary">← Volver</a>
        </div>
    <?php endif; ?>

</main>

<script>
    function descargarQR() {
        const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=<?= urlencode($operationInfo['qr_data'] ?? '') ?>&bgcolor=FFFFFF&color=000000';
        const link = document.createElement('a');
        link.href = qrUrl;
        link.download = 'qr-operacion-<?= htmlspecialchars($_GET['op']) ?>.png';
        link.click();
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
