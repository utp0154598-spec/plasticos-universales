<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
.analisis-container {
    max-width: 1200px;
    margin: 0 auto;
}

.filtros {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.estadistica-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.estado-resumen {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.estado-item {
    background: #2c5f8d;
    color: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
}

.estado-item.producción {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    color: #333;
}

.estado-item.mantenimiento_preventivo {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    color: #333;
}

.estado-item.mantenimiento_correctivo {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: #333;
}

.estado-item.no_programado {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    color: white;
}

.estado-item.calidad {
    background: linear-gradient(135deg, #a890fe 0%, #dac5ff 100%);
    color: #333;
}

.estado-item.funcionando {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    color: #333;
}

.estado-item.mantenimiento {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: #333;
}

.estado-item h4 {
    margin: 0 0 10px 0;
    font-size: 16px;
}

.estado-item .valor {
    font-size: 32px;
    font-weight: bold;
    margin: 10px 0;
}

.estado-item .unidad {
    font-size: 12px;
    opacity: 0.8;
}

.tabla-historial {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.tabla-historial th {
    background: #2c5f8d;
    color: white;
    padding: 12px;
    text-align: left;
}

.tabla-historial td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.tabla-historial tr:hover {
    background: #f5f5f5;
}

.estado-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.estado-badge.producción {
    background: #d4edda;
    color: #155724;
}

.estado-badge.mantenimiento_preventivo {
    background: #cce5ff;
    color: #004085;
}

.estado-badge.mantenimiento_correctivo {
    background: #fff3cd;
    color: #856404;
}

.estado-badge.no_programado {
    background: #f8d7da;
    color: #721c24;
}

.estado-badge.calidad {
    background: #e7e7ff;
    color: #4a4aff;
}

.estado-badge.funcionando {
    background: #d4edda;
    color: #155724;
}

.estado-badge.mantenimiento {
    background: #fff3cd;
    color: #856404;
}
</style>

<div class="analisis-container">
    <div class="page-header">
        <h1>📈 Análisis de Estados - <?= htmlspecialchars($machine['nombre']) ?></h1>
        <p>Consulta de tiempos, eventos e historial de cambios de estado por máquina</p>
    </div>

    <!-- Filtros -->
    <div class="card filtros">
        <form method="GET" action="index.php?action=analisisEstados" style="display: flex; gap: 15px; flex-wrap: wrap;">
            <input type="hidden" name="action" value="analisisEstados">
            
            <div>
                <label>Máquina:</label>
                <select name="id" required>
                    <option value="">-- Seleccionar máquina --</option>
                    <?php foreach ($todas_maquinas as $maq): ?>
                        <option value="<?= $maq['machine_id'] ?>" <?= $maq['machine_id'] == $machine_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($maq['nombre']) ?> (<?= htmlspecialchars($maq['centro']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Desde:</label>
                <input type="date" name="fecha_inicio" value="<?= $_GET['fecha_inicio'] ?? date('Y-m-d', strtotime('-30 days')) ?>">
            </div>
            <div>
                <label>Hasta:</label>
                <input type="date" name="fecha_fin" value="<?= $_GET['fecha_fin'] ?? date('Y-m-d') ?>">
            </div>
            <button type="submit" class="btn">🔍 Filtrar</button>
        </form>
    </div>

    <?php
    function format_duration_hms($seconds) {
        $seconds = max(0, (int)$seconds);
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }

    function normalize_estado($estado) {
        $estado = strtoupper(trim((string)$estado));
        if ($estado === 'PRODUCCION' || $estado === 'PRODUCCIÓN') return 'FUNCIONANDO';
        if ($estado === 'MANTENIMIENTO PREVENTIVO' || $estado === 'MANTENIMIENTO CORRECTIVO') return 'MANTENIMIENTO';
        return $estado;
    }

    function display_estado($estado) {
        $estado = normalize_estado($estado);
        if ($estado === 'FUNCIONANDO') return 'PRODUCCION';
        if ($estado === 'PARO') return 'NO PROGRAMADO';
        return $estado;
    }
    ?>

    <!-- Resumen por estado -->
    <h2>Resumen de Tiempo por Estado</h2>
    <div class="estado-resumen">
        <?php 
        $totales_por_estado = [];
        foreach ($analisis as $item) {
            $estadoNorm = normalize_estado($item['estado']);
            if ($estadoNorm === 'PARO') {
                $estadoNorm = 'NO PROGRAMADO';
            }
            if (!isset($totales_por_estado[$estadoNorm])) {
                $totales_por_estado[$estadoNorm] = [
                    'estado' => $estadoNorm,
                    'eventos' => 0,
                    'segundos_totales' => 0,
                    'duracion_promedio_segundos' => 0,
                    'primera_vez' => $item['primera_vez'] ?? null,
                    'ultima_vez' => $item['ultima_vez'] ?? null
                ];
            }

            $totales_por_estado[$estadoNorm]['eventos'] += (int)($item['eventos'] ?? 0);
            $totales_por_estado[$estadoNorm]['segundos_totales'] += (int)($item['segundos_totales'] ?? 0);

            if (!empty($item['primera_vez']) && (empty($totales_por_estado[$estadoNorm]['primera_vez']) || strtotime($item['primera_vez']) < strtotime($totales_por_estado[$estadoNorm]['primera_vez']))) {
                $totales_por_estado[$estadoNorm]['primera_vez'] = $item['primera_vez'];
            }
            if (!empty($item['ultima_vez']) && (empty($totales_por_estado[$estadoNorm]['ultima_vez']) || strtotime($item['ultima_vez']) > strtotime($totales_por_estado[$estadoNorm]['ultima_vez']))) {
                $totales_por_estado[$estadoNorm]['ultima_vez'] = $item['ultima_vez'];
            }
        }

        foreach ($totales_por_estado as $estado => $itemEstado) {
            $eventosTmp = max(1, (int)($itemEstado['eventos'] ?? 0));
            $totales_por_estado[$estado]['duracion_promedio_segundos'] = (int)round(($itemEstado['segundos_totales'] ?? 0) / $eventosTmp);
        }

        $estados = ['FUNCIONANDO', 'MANTENIMIENTO', 'NO PROGRAMADO', 'CALIDAD'];
        foreach ($estados as $estado) {
            $data = $totales_por_estado[$estado] ?? null;
            $segundos = $data['segundos_totales'] ?? 0;
            $eventos = $data['eventos'] ?? 0;
            $duracion_promedio_segundos = $data['duracion_promedio_segundos'] ?? 0;
            
            $clase_estado = strtolower(str_replace(' ', '_', $estado));
        ?>
            <div class="estado-item <?= $clase_estado ?>">
                <h4><?= display_estado($estado) ?></h4>
                <div class="valor"><?= format_duration_hms($segundos) ?></div>
                <div class="unidad">Tiempo total (HH:MM:SS)</div>
                <div style="margin-top: 10px; font-size: 12px;">
                    📊 <?= $eventos ?> eventos | ⏱️ promedio <?= format_duration_hms($duracion_promedio_segundos) ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <?php if (!empty($analisis)): ?>
        <!-- Tabla de análisis detallado -->
        <div class="estadistica-card">
            <h2>Detalle por Estado</h2>
            <table class="tabla-historial">
                <thead>
                    <tr>
                        <th>Estado</th>
                        <th>Eventos</th>
                        <th>Total Tiempo</th>
                        <th>Promedio por Evento</th>
                        <th>Primera Vez</th>
                        <th>Última Vez</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($analisis as $item): ?>
                    <tr>
                        <td>
                            <span class="estado-badge <?= strtolower(str_replace(' ', '_', $item['estado'])) ?>">
                                <?= $item['estado'] ?>
                            </span>
                        </td>
                        <td><?= $item['eventos'] ?></td>
                        <td><?= format_duration_hms($item['segundos_totales'] ?? 0) ?></td>
                        <td><?= format_duration_hms($item['duracion_promedio_segundos'] ?? 0) ?></td>
                        <td><?= !empty($item['primera_vez']) ? date('d/m/Y H:i', strtotime($item['primera_vez'])) : '-' ?></td>
                        <td><?= !empty($item['ultima_vez']) ? date('d/m/Y H:i', strtotime($item['ultima_vez'])) : '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Historial de cambios de estado -->
    <div class="estadistica-card">
        <h2>Historial de Cambios de Estado (Todos los registros)</h2>
        <?php if (!empty($historial)): ?>
            <table class="tabla-historial">
                <thead>
                    <tr>
                        <th>Estado</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Duración</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historial as $cambio): ?>
                    <tr>
                        <td>
                            <span class="estado-badge <?= strtolower(str_replace(' ', '_', $cambio['estado'])) ?>">
                                <?= display_estado($cambio['estado']) ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y H:i:s', strtotime($cambio['fecha_inicio'])) ?></td>
                        <td><?= $cambio['fecha_fin'] ? date('d/m/Y H:i:s', strtotime($cambio['fecha_fin'])) : '<em>En progreso</em>' ?></td>
                        <td>
                            <?= format_duration_hms($cambio['duracion_segundos'] ?? 0) ?>
                        </td>
                        <td><?= htmlspecialchars($cambio['observaciones'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No hay cambios de estado registrados</div>
        <?php endif; ?>
    </div>
</div>

<p style="margin-top: 30px;"><a href="index.php?action=listarMaquinas" class="btn btn-secondary">← Volver a Máquinas</a></p>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>


