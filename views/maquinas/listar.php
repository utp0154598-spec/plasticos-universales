<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
.maquina-card {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 4px solid #2c5f8d;
}

.estado-badge {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 14px;
    margin-right: 10px;
}

.estado-producción {
    background: #d4edda;
    color: #155724;
}

.estado-mantenimiento_preventivo {
    background: #cce5ff;
    color: #004085;
}

.estado-mantenimiento_correctivo {
    background: #fff3cd;
    color: #856404;
}

.estado-no_programado {
    background: #f8d7da;
    color: #721c24;
}

.estado-calidad {
    background: #e7e7ff;
    color: #4a4aff;
}

.estado-funcionando {
    background: #d4edda;
    color: #155724;
}

.estado-mantenimiento {
    background: #fff3cd;
    color: #856404;
}

.botones-estado {
    margin: 15px 0;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-estado {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-produccion {
    background: #28a745;
    color: white;
}

.btn-produccion:hover {
    background: #218838;
}

.btn-preventivo {
    background: #17a2b8;
    color: white;
}

.btn-preventivo:hover {
    background: #138496;
}

.btn-correctivo {
    background: #ffc107;
    color: #333;
}

.btn-correctivo:hover {
    background: #e0a800;
}

.btn-no-programado {
    background: #dc3545;
    color: white;
}

.btn-no-programado:hover {
    background: #c82333;
}

.btn-calidad {
    background: #6f42c1;
    color: white;
}

.btn-calidad:hover {
    background: #5a32a3;
}

.indicadores-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 10px;
    margin-top: 15px;
    margin-bottom: 15px;
}

.indicador {
    background: #f0f0f0;
    padding: 12px;
    border-radius: 5px;
    text-align: center;
}

.indicador-valor {
    font-size: 20px;
    font-weight: bold;
    color: #2c5f8d;
}

.indicador-label {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}
.filtros {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}

.filtros select {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}
</style>

<div class="page-header">
    <h1>⚙️ Gestión de Máquinas</h1>
    <p>Supervisión de estados, indicadores y acciones operativas por máquina</p>
</div>

<!-- Filtros -->
<div class="card filtros">
    <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
        <input type="hidden" name="action" value="listarMaquinas">
        
        <div>
            <label style="margin-right: 5px;">Filtrar por centro:</label>
            <select name="centro" onchange="this.form.submit()">
                <option value="">Todas las máquinas</option>
                <?php foreach ($centros as $centro): ?>
                    <option value="<?= $centro['work_center_id'] ?>" <?= (isset($_GET['centro']) && $_GET['centro'] == $centro['work_center_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($centro['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="btn">🔍 Filtrar</button>
        <?php if (isset($_GET['centro'])): ?>
            <a href="index.php?action=listarMaquinas" class="btn btn-secondary">❌ Limpiar filtro</a>
        <?php endif; ?>
    </form>
</div>

<a href="index.php?action=crearMaquina" class="btn">➕ Crear nueva máquina</a><br><br>

<?php if (empty($maquinas)): ?>
    <div class="alert alert-info">No hay máquinas registradas</div>
<?php else: ?>
    <?php foreach ($maquinas as $m): 
        $estado_actual = $machineModel->getEstadoActual($m['machine_id']);
        $totales = $machineModel->getTotalTiemposPorMaquina($m['machine_id']);
        $indicadores = $machineModel->getIndicators($m['machine_id']);

        $estadoRaw = $estado_actual['estado'] ?? 'NO PROGRAMADO';
        $estadoNorm = strtoupper(trim($estadoRaw));
        $estadoLabel = $estadoNorm;
        $estadoClase = strtolower(str_replace(' ', '_', $estadoNorm));
        if ($estadoNorm === 'FUNCIONANDO') {
            $estadoLabel = 'PRODUCCION';
            $estadoClase = 'funcionando';
        } elseif ($estadoNorm === 'MANTENIMIENTO') {
            $estadoLabel = 'MANTENIMIENTO';
            $estadoClase = 'mantenimiento';
        }
    ?>
        <div class="maquina-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3><?= htmlspecialchars($m['nombre']) ?></h3>
                    <p>
                        <strong>Centro:</strong> <?= htmlspecialchars($m['centro']) ?> | 
                        <strong>Modelo:</strong> <?= htmlspecialchars($m['modelo'] ?? '-') ?> | 
                        <strong>Serie:</strong> <code><?= htmlspecialchars($m['serie'] ?? '-') ?></code>
                    </p>
                </div>
                <div style="text-align: right;">
                    <?php if ($estado_actual): ?>
                        <span class="estado-badge estado-<?= $estadoClase ?>">
                            <?= $estadoLabel ?>
                        </span>
                        <p style="font-size: 12px; color: #666; margin: 5px 0 0 0;">
                            Desde: <?= date('H:i', strtotime($estado_actual['fecha_inicio'])) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Botones para cambiar estado -->
            <div class="botones-estado">
                <form method="POST" action="index.php?action=cambiarEstadoMaquina" style="display:inline;">
                    <input type="hidden" name="machine_id" value="<?= $m['machine_id'] ?>">
                    <input type="hidden" name="nuevo_estado" value="PRODUCCIÓN">
                    <button type="submit" class="btn-estado btn-produccion">▶️ Producción</button>
                </form>
                <form method="POST" action="index.php?action=cambiarEstadoMaquina" style="display:inline;">
                    <input type="hidden" name="machine_id" value="<?= $m['machine_id'] ?>">
                    <input type="hidden" name="nuevo_estado" value="MANTENIMIENTO PREVENTIVO">
                    <button type="submit" class="btn-estado btn-preventivo">🔧 Mtto. Preventivo</button>
                </form>
                <form method="POST" action="index.php?action=cambiarEstadoMaquina" style="display:inline;">
                    <input type="hidden" name="machine_id" value="<?= $m['machine_id'] ?>">
                    <input type="hidden" name="nuevo_estado" value="MANTENIMIENTO CORRECTIVO">
                    <button type="submit" class="btn-estado btn-correctivo">🔨 Mtto. Correctivo</button>
                </form>
                <form method="POST" action="index.php?action=cambiarEstadoMaquina" style="display:inline;">
                    <input type="hidden" name="machine_id" value="<?= $m['machine_id'] ?>">
                    <input type="hidden" name="nuevo_estado" value="NO PROGRAMADO">
                    <button type="submit" class="btn-estado btn-no-programado">⏹️ No Programado</button>
                </form>
                <form method="POST" action="index.php?action=cambiarEstadoMaquina" style="display:inline;">
                    <input type="hidden" name="machine_id" value="<?= $m['machine_id'] ?>">
                    <input type="hidden" name="nuevo_estado" value="CALIDAD">
                    <button type="submit" class="btn-estado btn-calidad">✓ Calidad</button>
                </form>
            </div>

            <!-- Indicadores -->
            <?php 
                // Calcular horas reales desde los estados registrados
                $horas_produccion = 0;
                $horas_mtto_preventivo = 0;
                $horas_mtto_correctivo = 0;
                $horas_calidad = 0;
                $horas_no_programado = 0;
                foreach ($totales as $t) {
                    if ($t['estado'] == 'PRODUCCIÓN' || $t['estado'] == 'FUNCIONANDO') {
                        $horas_produccion = $t['horas_totales'] ?? 0;
                    } elseif ($t['estado'] == 'MANTENIMIENTO' || $t['estado'] == 'MANTENIMIENTO PREVENTIVO' || $t['estado'] == 'MANTENIMIENTO CORRECTIVO') {
                        // El historial actual guarda mantenimiento en una sola categoria.
                        $horas_mtto_correctivo = $t['horas_totales'] ?? 0;
                    } elseif ($t['estado'] == 'CALIDAD') {
                        $horas_calidad = $t['horas_totales'] ?? 0;
                    } elseif ($t['estado'] == 'NO PROGRAMADO') {
                        $horas_no_programado = $t['horas_totales'] ?? 0;
                    }
                }
            ?>
            <div class="indicadores-grid">
                <div class="indicador">
                    <div class="indicador-valor"><?= number_format($horas_produccion, 1) ?></div>
                    <div class="indicador-label">Horas Producción</div>
                </div>
                <div class="indicador">
                    <div class="indicador-valor"><?= number_format($horas_mtto_preventivo, 1) ?></div>
                    <div class="indicador-label">Mtto. Preventivo</div>
                </div>
                <div class="indicador">
                    <div class="indicador-valor"><?= number_format($horas_mtto_correctivo, 1) ?></div>
                    <div class="indicador-label">Mtto. Correctivo</div>
                </div>
                <div class="indicador">
                    <div class="indicador-valor"><?= number_format($horas_calidad, 1) ?></div>
                    <div class="indicador-label">Calidad</div>
                </div>
                <div class="indicador">
                    <div class="indicador-valor"><?= number_format($horas_no_programado, 1) ?></div>
                    <div class="indicador-label">No Programado</div>
                </div>
                <div class="indicador">
                    <div class="indicador-valor"><?= number_format($indicadores['producion_total'] ?? 0, 0) ?></div>
                    <div class="indicador-label">Producción Total</div>
                </div>
            </div>

            <!-- Acciones -->
            <div style="margin-top: 15px;">
                <a href="index.php?action=dashboardMaquina&id=<?= $m['machine_id'] ?>" class="btn btn-info">📊 Dashboard</a>
                <a href="index.php?action=analisisEstados&id=<?= $m['machine_id'] ?>" class="btn btn-info">📈 Análisis de Estados</a>
                <a href="index.php?action=editarMaquina&id=<?= $m['machine_id'] ?>" class="btn">✏️ Editar</a>
                <a href="index.php?action=resetHorasMaquina&id=<?= $m['machine_id'] ?>" class="btn btn-warning" onclick="return confirm('¿Resetear horas trabajadas a cero?');">🔄 Reset Horas</a>
                <a href="index.php?action=eliminarMaquina&id=<?= $m['machine_id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar esta máquina?');">🗑️ Eliminar</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<p style="margin-top: 30px;"><a href="index.php?action=planeacion" class="btn btn-secondary">← Volver</a></p>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>





