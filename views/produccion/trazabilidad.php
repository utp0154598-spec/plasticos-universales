<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main class="page-trazabilidad">

<style>
    .page-trazabilidad {
        width: min(100%, calc(100vw - 18px));
        margin: 1rem auto;
        padding: 0 0.25rem;
        box-sizing: border-box;
    }

    .page-trazabilidad,
    .page-trazabilidad * {
        box-sizing: border-box;
    }
</style>

 <a href="/dashboard" class="btn btn-secondary" style="margin-bottom: 1rem;">← Atrás</a>

<?php
if (isset($work_order_id) && $work_order_id) {
    // Detalle de una orden
    ?>
    <div class="page-header">
        <h1>📊 Operaciones - Orden <?php echo htmlspecialchars($_GET['wo']); ?></h1>
        <p>Detalle de procesos y avance por operación.</p>
    </div>

    <div class="card">
        <h3>📌 Información de Orden</h3>
        <p><strong>Orden:</strong> <?= htmlspecialchars($_GET['wo']) ?></p>
        <div class="btn-group" style="margin-top: 10px;">
            <a href="index.php?action=generarEtiqueta&wo=<?= htmlspecialchars($_GET['wo']) ?>" class="btn">🖨️ Generar Etiqueta</a>
            <a href="index.php?action=historialProduccion&wo=<?= htmlspecialchars($_GET['wo']) ?>" class="btn btn-secondary">📊 Ver Historial</a>
        </div>
    </div>

    <div class="card">
        <h3>Flujo de Procesos</h3>
        <table>
            <tr>
                <th>Operación</th>
                <th>Máquina Asignada</th>
                <th>Status</th>
                <th>Producido</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($operations as $op): ?>
                <tr>
                    <td><?= htmlspecialchars($op['nombre_operacion'] ?? '') ?></td>
                    <td><?= htmlspecialchars($op['machine_nombre'] ?? 'Sin asignar') ?></td>
                    <td>
                        <?php
                        $badge_class = 'badge-warning';
                        if ($op['status'] === 'COMPLETADA') $badge_class = 'badge-success';
                        elseif ($op['status'] === 'ACTIVA') $badge_class = 'badge-info';
                        elseif ($op['status'] === 'BLOQUEADA') $badge_class = 'badge-danger';
                        ?>
                        <span class="badge <?= $badge_class ?>"><?= htmlspecialchars((string)($op['status'] ?? '')) ?></span>
                    </td>
                    <td>
                        <?php
                        $unidad = strtoupper(trim((string)($op['unidad_medida'] ?? '')));
                        if (!in_array($unidad, ['KG', 'PIEZAS'], true)) {
                            $nombreOp = strtolower((string)($op['nombre_operacion'] ?? ''));
                            $unidad = (strpos($nombreOp, 'sellad') !== false) ? 'PIEZAS' : 'KG';
                        }
                        ?>
                        <?= number_format((float)($op['producido'] ?? 0), 2) ?> <?= htmlspecialchars($unidad) ?>
                    </td>
                    <td>
                        <a href="index.php?action=verQR&op=<?= $op['operation_id'] ?>" class="btn btn-info">🔗 QR</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <p style="margin-top: 20px;">
        <a href="index.php?action=trazabilidad" class="btn btn-secondary">← Volver al listado</a>
    </p>
    <?php
} else {
    // Listado de órdenes
    ?>
    <div class="page-header">
        <h1>📋 Trazabilidad de Órdenes de Producción</h1>
        <p>Consulta y seguimiento de órdenes activas e inactivas.</p>
    </div>
    
    <style>
        /* Estilos globales para la página de trazabilidad */
        .trazabilidad-container {
            max-width: 100%;
            margin: 0 auto;
            padding: 0;
        }

        .filtros-trazabilidad {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            margin-bottom: 35px;
            border-left: 6px solid #2c5f8d;
        }

        .filtros-trazabilidad h4 {
            margin: 0 0 25px 0;
            color: #333;
            font-size: 1.1em;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filtros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .filtro-input-group {
            display: flex;
            flex-direction: column;
        }

        .filtro-input-group label {
            font-weight: 700;
            margin-bottom: 8px;
            color: #555;
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .filtro-input-group input,
        .filtro-input-group select {
            padding: 12px 14px;
            border-radius: 8px;
            border: 2px solid #ddd;
            font-size: 0.9em;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .filtro-input-group input::placeholder {
            color: #aaa;
        }

        .filtro-input-group input:focus,
        .filtro-input-group select:focus {
            outline: none;
            border-color: #2c5f8d;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            background: #f8fbff;
        }

        .filtros-acciones {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            padding: 20px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .btn-filtrar,
        .btn-limpiar {
            padding: 12px 28px;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9em;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-filtrar {
            background: #2c5f8d;
            color: white;
        }

        .btn-filtrar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-limpiar {
            background: #f0f0f0;
            color: #555;
            border: 2px solid #ddd;
        }

        .btn-limpiar:hover {
            background: #e8e8e8;
            border-color: #999;
        }

        .contador-filtros {
            margin-left: auto;
            padding: 10px 16px;
            background: white;
            border-radius: 8px;
            color: #2c5f8d;
            font-weight: 700;
            font-size: 0.9em;
            border: 2px solid #2c5f8d;
        }

        .sin-resultados {
            text-align: center;
            padding: 60px 30px;
            color: #999;
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 12px;
            margin-top: 30px;
            border: 2px dashed #ddd;
        }

        .sin-resultados strong {
            display: block;
            font-size: 1.1em;
            margin-bottom: 10px;
            color: #666;
        }

        .tabla-wrapper {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            overflow-x: auto;
            overflow-y: hidden;
            margin-bottom: 30px;
            -webkit-overflow-scrolling: touch;
        }
        
        .trazabilidad-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 0;
            table-layout: fixed;
        }
        </style>

        <!-- Filtros de Búsqueda -->
        <div class="trazabilidad-container">
            <div class="filtros-trazabilidad">
                <h4>🔍 Filtros de Búsqueda</h4>
                <div class="filtros-grid">
                    <div class="filtro-input-group">
                        <label for="buscar-codigo">📌 Código de Orden</label>
                        <input type="text" id="buscar-codigo" placeholder="Ej: PED-2026..." data-filtro="codigo" />
                    </div>
                    
                    <div class="filtro-input-group">
                        <label for="filtro-fecha-desde">📅 Fecha Desde</label>
                        <input type="date" id="filtro-fecha-desde" data-filtro="fecha-desde" />
                    </div>

                    <div class="filtro-input-group">
                        <label for="filtro-fecha-hasta">📅 Fecha Hasta</label>
                        <input type="date" id="filtro-fecha-hasta" data-filtro="fecha-hasta" />
                    </div>

                    <div class="filtro-input-group">
                        <label for="filtro-medida">📏 Medida</label>
                        <input type="text" id="filtro-medida" placeholder="Ej: 25x35..." data-filtro="medida" />
                    </div>

                    <div class="filtro-input-group">
                        <label for="filtro-cliente">👤 Cliente</label>
                        <select id="filtro-cliente" data-filtro="cliente">
                            <option value="">Todos</option>
                            <?php 
                            // Extraer clientes únicos de las órdenes
                            $clientes = [];
                            if (!empty($orders)) {
                                foreach ($orders as $wo) {
                                    if (!empty($wo['cliente_nombre'])) {
                                        $clientes[$wo['cliente_nombre']] = $wo['cliente_nombre'];
                                    }
                                }
                            }
                            if (!empty($orders_inactivas)) {
                                foreach ($orders_inactivas as $wo) {
                                    if (!empty($wo['cliente_nombre'])) {
                                        $clientes[$wo['cliente_nombre']] = $wo['cliente_nombre'];
                                    }
                                }
                            }
                            asort($clientes);
                            foreach ($clientes as $cliente): 
                            ?>
                                <option value="<?= htmlspecialchars(strtolower($cliente)) ?>"><?= htmlspecialchars($cliente) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filtro-input-group">
                        <label for="filtro-bolsa">🎯 Tipo de Bolsa</label>
                        <select id="filtro-bolsa" data-filtro="bolsa">
                            <option value="">Todos</option>
                            <?php 
                            // Extraer tipos de bolsa únicos de las órdenes
                            $tipos_bolsa = [];
                            if (!empty($orders)) {
                                foreach ($orders as $wo) {
                                    if (!empty($wo['bag_code_desc'])) {
                                        $tipos_bolsa[$wo['bag_code_desc']] = $wo['bag_code_desc'];
                                    }
                                }
                            }
                            asort($tipos_bolsa);
                            foreach ($tipos_bolsa as $bolsa): 
                            ?>
                                <option value="<?= htmlspecialchars($bolsa) ?>"><?= htmlspecialchars($bolsa) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filtro-input-group">
                        <label for="filtro-prioridad">🎯 Prioridad</label>
                        <select id="filtro-prioridad" data-filtro="prioridad">
                            <option value="">Todas</option>
                            <option value="1">🔴 P1 (Alta)</option>
                            <option value="2">🟡 P2 (Media)</option>
                            <option value="3">🟢 P3 (Baja)</option>
                        </select>
                    </div>
                    
                    <div class="filtro-input-group">
                        <label for="filtro-estado">⚡ Estado</label>
                        <select id="filtro-estado" data-filtro="estado">
                            <option value="">Todos</option>
                            <option value="activa">En Progreso</option>
                            <option value="completada">Completada</option>
                        </select>
                    </div>
                </div>
                
                <div class="filtros-acciones">
                    <button class="btn-limpiar" onclick="limpiarFiltrosTrazabilidad()">🔄 Limpiar Filtros</button>
                    <div class="toggle-container" style="margin-left: auto;">
                        <label>Mostrar Desactivadas</label>
                        <div class="toggle-switch active" id="toggle-inactivas" onclick="toggleInactivas(this)"></div>
                    </div>
                    <span class="contador-filtros" id="contador-resultados">Mostrando todas las órdenes</span>
                </div>
            </div>
        </div>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info">No hay órdenes registradas</div>
        <a href="/index.php?action=planeacion" class="btn">Crear nueva orden</a>
    <?php else: ?>
        <div id="filtro-ayuda-trazabilidad" class="alert alert-info" style="margin-bottom: 18px;">
            Aplica un filtro para mostrar las órdenes de producción.
        </div>

        <style>
        .trazabilidad-table thead {
            background: #2c5f8d;
            color: white;
        }
        
        .trazabilidad-table th {
            padding: 12px 8px;
            text-align: left;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .trazabilidad-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
            font-size: 0.88rem;
            word-break: break-word;
        }

        .trazabilidad-table th,
        .trazabilidad-table td {
            overflow-wrap: anywhere;
        }
        
        .trazabilidad-table tbody tr {
            transition: all 0.2s ease;
        }
        
        .trazabilidad-table tbody tr:hover {
            background: #f8f9ff;
        }
        
        .trazabilidad-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .fecha-info {
            display: flex;
            gap: 15px;
            margin-top: 6px;
            color: #666;
            font-size: 0.88rem;
        }
        
        .fecha-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .codigo-cell {
            min-width: 0;
        }
        
        .codigo-principal {
            font-weight: 700;
            font-size: 1.05em;
            color: #333;
            display: block;
            margin-bottom: 4px;
        }
        
        .progreso-cell {
            min-width: 0;
        }
        
        .progreso-barra {
            background: #e9ecef;
            border-radius: 8px;
            height: 28px;
            overflow: hidden;
            position: relative;
        }
        
        .progreso-fill {
            height: 100%;
            background: linear-gradient(90deg, #4ade80 0%, #22c55e 100%);
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
        }
        
        .progreso-text {
            position: absolute;
            width: 100%;
            text-align: center;
            line-height: 28px;
            font-weight: 700;
            font-size: 0.85rem;
            color: #333;
        }
        
        /* Órdenes completadas */
        .trazabilidad-table tbody tr.completed {
            background: #f0f4f8;
            opacity: 0.8;
        }
        
        .trazabilidad-table tbody tr.completed:hover {
            background: #e8eef5;
        }
        
        .trazabilidad-table tbody tr.completed .codigo-principal {
            color: #6b7280;
            text-decoration: line-through;
        }

        .trazabilidad-table tbody tr.completed .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .trazabilidad-table tbody tr.completed .progreso-fill {
            background: linear-gradient(90deg, #86efac 0%, #4ade80 100%);
        }

        .maquinas-asignadas {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .maquina-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 0.78em;
            font-weight: 700;
            width: fit-content;
        }

        .maquina-pill.extrusion {
            background: #e3f2fd;
            color: #1565c0;
            border: 1px solid #bbdefb;
        }

        .maquina-pill.sellado {
            background: #fff3e0;
            color: #ef6c00;
            border: 1px solid #ffe0b2;
        }

        .maquina-pill.na {
            background: #f5f5f5;
            color: #666;
            border: 1px solid #e0e0e0;
            padding: 4px 7px;
            font-size: 0.72em;
        }

        .desc-cell {
            max-width: 180px;
            white-space: normal;
            color: #666;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .acciones-cell {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            min-width: 0;
            width: 196px;
        }

        .action-btn {
            padding: 6px 9px;
            border-radius: 999px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 1px solid transparent;
            cursor: pointer;
            line-height: 1.1;
            white-space: nowrap;
        }

        .action-icon {
            font-size: 13px;
            line-height: 1;
        }

        .action-text {
            font-size: 11px;
            letter-spacing: 0.2px;
        }

        .action-btn-view {
            background: #E8F4FC;
            color: #3498DB;
            border-color: #3498DB;
        }

        .action-btn-view:hover {
            background: #D4E6F1;
            transform: translateY(-1px);
        }

        .action-btn-edit {
            background: #E8F4FC;
            color: #3498DB;
            border-color: #3498DB;
        }

        .action-btn-edit:hover {
            background: #D4E6F1;
            transform: translateY(-1px);
        }

        .action-btn-delete {
            background: #FDEDEC;
            color: #E74C3C;
            border-color: #E74C3C;
        }

        .action-btn-delete:hover {
            background: #FADBD8;
            transform: translateY(-1px);
        }

        .action-btn-toggle {
            background: #FEF9E7;
            color: #F39C12;
            border-color: #F39C12;
        }

        .action-btn-toggle:hover {
            background: #FCF3CF;
            transform: translateY(-1px);
        }

        .action-btn-sendirect {
            background: #E8F5E9;
            color: #27AE60;
            border-color: #27AE60;
        }

        .action-btn-sendirect:hover {
            background: #C8E6C9;
            transform: translateY(-1px);
        }

        @media (max-width: 1280px) {
            .trazabilidad-table th,
            .trazabilidad-table td {
                font-size: 0.8rem;
                padding: 8px 6px;
            }

            .fecha-info {
                display: block;
                font-size: 0.78rem;
            }

            .desc-cell {
                max-width: 140px;
            }

            .acciones-cell {
                width: 108px;
            }

            .action-btn {
                width: 30px;
                height: 30px;
                min-width: 30px;
                padding: 0;
                border-radius: 8px;
            }

            .action-text {
                display: none;
            }
        }
        </style>

        <div class="tabla-wrapper">
            <table class="trazabilidad-table">
                <thead>
                    <tr>
                        <th>Código / Fecha</th>
                        <th>Producto</th>
                        <th>Medida</th>
                        <th>👤 Cliente</th>
                        <th>Máquinas Asignadas</th>
                        <th>Descripción</th>
                        <th>Planeado</th>
                        <th>Producido</th>
                        <th>Pendiente</th>
                        <th>Progreso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $wo): ?>
                    <?php
                    $total = (float)($wo['cantidad_planeada'] ?? 0);
                    $producido = (float)($wo['producido'] ?? 0);
                    $pendienteNum = (float)($wo['pendiente'] ?? 0);
                    $porcentaje = $total > 0 ? round(($producido / $total) * 100) : 0;
                    $isCompleted = ($pendienteNum <= 0 && $producido >= $total);
                    $prio = $wo['prioridad'] ?? 3;
                    $badgeClass = 'badge-low';
                    if ($prio == 1) $badgeClass = 'badge-high';
                    elseif ($prio == 2) $badgeClass = 'badge-medium';

                    $tipoProceso = strtoupper((string)($wo['tipo_proceso'] ?? ''));
                    $extrusora = trim((string)($wo['machine_extrusion_nombre'] ?? ''));
                    $selladora = trim((string)($wo['machine_sellado_nombre'] ?? ''));
                    
                    // Preparar atributos de datos para filtrado
                    $codigo = strtolower($wo['codigo'] ?? '');
                    $producto = strtolower($wo['producto'] ?? '');
                    $medida = strtolower($wo['medida'] ?? '');
                    $cliente = strtolower($wo['cliente_nombre'] ?? '');
                    $bolsa = strtolower($wo['bag_code_desc'] ?? '');
                    $estado = $isCompleted ? 'completada' : 'activa';
                    $fechaRaw = (string)($wo['fecha_creacion'] ?? ($wo['created_at'] ?? ''));
                    $fechaTs = $fechaRaw !== '' ? strtotime($fechaRaw) : false;
                    $fechaISO = $fechaTs ? date('Y-m-d', $fechaTs) : '';
                    $fechaVista = $fechaTs ? date('d/m/Y', $fechaTs) : 'N/A';

                    $horaRaw = trim((string)($wo['hora_creacion'] ?? ''));
                    if ($horaRaw !== '' && preg_match('/^\d{2}:\d{2}:\d{2}$/', $horaRaw)) {
                        $horaVista = $horaRaw;
                    } elseif ($horaRaw !== '' && strtotime($horaRaw) !== false) {
                        $horaVista = date('H:i:s', strtotime($horaRaw));
                    } elseif ($fechaTs) {
                        $horaVista = date('H:i:s', $fechaTs);
                    } else {
                        $horaVista = 'N/A';
                    }
                    ?>
                    <tr 
                        <?= $isCompleted ? 'class="completed"' : '' ?> 
                        data-codigo="<?= htmlspecialchars($codigo) ?>"
                        data-fecha="<?= $fechaISO ?>"
                        data-producto="<?= htmlspecialchars($producto) ?>"
                        data-medida="<?= htmlspecialchars($medida) ?>"
                        data-cliente="<?= htmlspecialchars($cliente) ?>"
                        data-bolsa="<?= htmlspecialchars($bolsa) ?>"
                        data-prioridad="<?= $prio ?>"
                        data-estado="<?= $estado ?>"
                    >
                        <td class="codigo-cell">
                            <span class="codigo-principal"><?= htmlspecialchars($wo['codigo']) ?><?= $isCompleted ? ' ✅' : '' ?></span>
                            <span class="priority-badge <?= $badgeClass ?>">P<?= $prio ?></span>
                            <div class="fecha-info">
                                <span class="fecha-item">📅 <?= htmlspecialchars($fechaVista) ?></span>
                                <span class="fecha-item">🕒 <?= htmlspecialchars($horaVista) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($wo['producto'] ?? '') ?></td>
                        <td><strong><?= htmlspecialchars($wo['medida'] ?? 'N/A') ?></strong></td>
                        <td>
                            <a href="index.php?action=verOrdenesCliente&customer_id=<?= $wo['customer_id'] ?? 0 ?>&nombre=<?= urlencode($wo['cliente_nombre'] ?? 'Cliente') ?>" style="color: #2c5f8d; text-decoration: none;">
                                <?= htmlspecialchars($wo['cliente_nombre'] ?? 'Sin Cliente') ?>
                            </a>
                        </td>
                        <td>
                            <div class="maquinas-asignadas">
                                <?php if ($tipoProceso === 'SELLADO'): ?>
                                    <span class="maquina-pill sellado">📎 <?= htmlspecialchars($selladora !== '' ? $selladora : 'Sin asignar') ?></span>
                                <?php elseif ($tipoProceso === 'EXTRUSION'): ?>
                                    <span class="maquina-pill extrusion">🏭 <?= htmlspecialchars($extrusora !== '' ? $extrusora : 'Sin asignar') ?></span>
                                <?php else: ?>
                                    <span class="maquina-pill extrusion">🏭 <?= htmlspecialchars($extrusora !== '' ? $extrusora : 'Sin asignar') ?></span>
                                    <span class="maquina-pill sellado">📎 <?= htmlspecialchars($selladora !== '' ? $selladora : 'Sin asignar') ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="desc-cell"><?= htmlspecialchars($wo['descripcion'] ?? 'Sin descripción') ?></td>
                        <td>
                            <?php 
                            $unidad_orden = strtolower((string)($wo['unidad_medida'] ?? 'piezas'));
                            ?>
                            <strong><?= number_format($total) ?> <?= $unidad_orden ?></strong>
                        </td>
                        <td><span class="badge badge-success"><?= number_format($producido) ?> <?= $unidad_orden ?></span></td>
                        <td><span class="badge badge-warning"><?= number_format($pendienteNum) ?> <?= $unidad_orden ?></span></td>
                        <td class="progreso-cell">
                            <div class="progreso-barra">
                                <div class="progreso-fill" style="width: <?= $porcentaje ?>%;">
                                    <?php if ($porcentaje > 15): ?><?= $porcentaje ?>%<?php endif; ?>
                                </div>
                                <?php if ($porcentaje <= 15): ?>
                                    <div class="progreso-text"><?= $porcentaje ?>%</div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="acciones-cell">
                            <a href="index.php?action=trazabilidad&wo=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-view" title="Ver operaciones"><span class="action-icon">👁</span><span class="action-text">Ver</span></a>
                            <a href="index.php?action=historialProduccion&wo=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-view" title="Ver historial"><span class="action-icon">📈</span><span class="action-text">Hist</span></a>
                            <a href="index.php?action=editarPlaneacion&id=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-edit" title="Editar"><span class="action-icon">✏</span><span class="action-text">Editar</span></a>
                            <?php if (isset($wo['activo']) && $wo['activo'] == 1): ?>
                                <a href="index.php?action=desactivarPlaneacion&id=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-delete" onclick="return confirm('¿Está seguro que desea desactivar esta planeación? No podrá producirse.');" title="Desactivar"><span class="action-icon">⛔</span><span class="action-text">Off</span></a>
                            <?php else: ?>
                                <a href="index.php?action=activarPlaneacion&id=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-toggle" onclick="return confirm('¿Desea reactivar esta planeación?');" title="Activar"><span class="action-icon">✅</span><span class="action-text">On</span></a>
                            <?php endif; ?>
                            <a href="index.php?action=enviarDirectamentePlaneacion&id=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-sendirect" onclick="return confirm('¿Enviar esta orden directamente a producción sin pasar por planeación?');" title="Enviar directo"><span class="action-icon">➡</span><span class="action-text">Enviar</span></a>
                            <?php if (!empty($wo['enviado_directo'])): ?>
                                <a href="index.php?action=quitarUrgentePlaneacion&id=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-toggle" onclick="return confirm('¿Quitar estado urgente de esta orden?');" title="Quitar urgente"><span class="action-icon">↩</span><span class="action-text">Quitar</span></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Sección de Órdenes Desactivadas -->
    <?php if (!empty($orders_inactivas)): ?>
        <style>
        .seccion-inactivas {
            margin-top: 50px;
            padding: 20px;
            border-top: 3px solid #dc3545;
            background: linear-gradient(135deg, #fff5f5 0%, #fff9f9 100%);
            border-radius: 8px;
        }

        .seccion-inactivas h3 {
            color: #dc3545;
            font-size: 1.3em;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tabla-inactivas-wrapper {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(220, 53, 69, 0.15);
            overflow-x: auto;
            overflow-y: hidden;
        }

        .trazabilidad-table-inactivas {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 0;
            table-layout: fixed;
        }

        .trazabilidad-table-inactivas thead {
            background: #dc3545;
            color: white;
        }

        .trazabilidad-table-inactivas th {
            padding: 18px 14px;
            text-align: left;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .trazabilidad-table-inactivas td {
            padding: 16px 14px;
            border-bottom: 1px solid #ffdbdb;
            vertical-align: middle;
            color: #666;
        }

        .trazabilidad-table-inactivas tbody tr {
            background: #fdf5f5;
            transition: all 0.2s ease;
        }

        .trazabilidad-table-inactivas tbody tr:hover {
            background: #ffebe9;
        }

        .trazabilidad-table-inactivas tbody tr:last-child td {
            border-bottom: none;
        }

        .codigo-inactiva {
            color: #dc3545;
            text-decoration: line-through;
            font-weight: 700;
            opacity: 0.6;
        }

        .badge-inactive {
            background: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75em;
            font-weight: 600;
        }

        </style>

        <div class="seccion-inactivas">
            <h3>🚫 Órdenes Desactivadas (<?= count($orders_inactivas) ?>)</h3>
            
            <div class="tabla-inactivas-wrapper">
                <table class="trazabilidad-table-inactivas">
                    <thead>
                        <tr>
                            <th>Código / Fecha</th>
                            <th>Producto</th>
                            <th>Medida</th>
                            <th>Máquinas Asignadas</th>
                            <th>Descripción</th>
                            <th>Planeado</th>
                            <th>Producido</th>
                            <th>Pendiente</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders_inactivas as $wo): ?>
                        <?php
                        $total = (float)($wo['cantidad_planeada'] ?? 0);
                        $producido = (float)($wo['producido'] ?? 0);
                        $pendienteNum = (float)($wo['pendiente'] ?? 0);
                        $prio = $wo['prioridad'] ?? 3;
                        $badgeClass = 'badge-low';
                        if ($prio == 1) $badgeClass = 'badge-high';
                        elseif ($prio == 2) $badgeClass = 'badge-medium';

                        $tipoProceso = strtoupper((string)($wo['tipo_proceso'] ?? ''));
                        $extrusora = trim((string)($wo['machine_extrusion_nombre'] ?? ''));
                        $selladora = trim((string)($wo['machine_sellado_nombre'] ?? ''));

                        $fechaRaw = (string)($wo['fecha_creacion'] ?? ($wo['created_at'] ?? ''));
                        $fechaTs = $fechaRaw !== '' ? strtotime($fechaRaw) : false;
                        $fechaVista = $fechaTs ? date('d/m/Y', $fechaTs) : 'N/A';

                        $horaRaw = trim((string)($wo['hora_creacion'] ?? ''));
                        if ($horaRaw !== '' && preg_match('/^\d{2}:\d{2}:\d{2}$/', $horaRaw)) {
                            $horaVista = $horaRaw;
                        } elseif ($horaRaw !== '' && strtotime($horaRaw) !== false) {
                            $horaVista = date('H:i:s', strtotime($horaRaw));
                        } elseif ($fechaTs) {
                            $horaVista = date('H:i:s', $fechaTs);
                        } else {
                            $horaVista = 'N/A';
                        }
                        ?>
                        <tr>
                            <td>
                                <span class="codigo-inactiva">• Desactivada</span>
                                <div class="codigo-principal" style="color: #dc3545;"><?= htmlspecialchars($wo['codigo'] ?? '') ?></div>
                                <span class="priority-badge <?= $badgeClass ?>">P<?= $prio ?></span>
                                <div class="fecha-info">
                                    <span class="fecha-item">📅 <?= htmlspecialchars($fechaVista) ?></span>
                                    <span class="fecha-item">🕒 <?= htmlspecialchars($horaVista) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($wo['producto'] ?? '') ?></td>
                            <td><strong><?= htmlspecialchars($wo['medida'] ?? 'N/A') ?></strong></td>
                            <td>
                                <div class="maquinas-asignadas">
                                    <?php if ($tipoProceso === 'SELLADO'): ?>
                                        <span class="maquina-pill sellado">📎 <?= htmlspecialchars($selladora !== '' ? $selladora : 'Sin asignar') ?></span>
                                    <?php elseif ($tipoProceso === 'EXTRUSION'): ?>
                                        <span class="maquina-pill extrusion">🏭 <?= htmlspecialchars($extrusora !== '' ? $extrusora : 'Sin asignar') ?></span>
                                    <?php else: ?>
                                        <span class="maquina-pill extrusion">🏭 <?= htmlspecialchars($extrusora !== '' ? $extrusora : 'Sin asignar') ?></span>
                                        <span class="maquina-pill sellado">📎 <?= htmlspecialchars($selladora !== '' ? $selladora : 'Sin asignar') ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="desc-cell" style="color: #999;"><?= htmlspecialchars($wo['descripcion'] ?? 'Sin descripción') ?></td>
                            <td>
                                <?php
                                $unidad_orden = strtolower((string)($wo['unidad_medida'] ?? 'piezas'));
                                ?>
                                <strong><?= number_format($total) ?> <?= $unidad_orden ?></strong>
                            </td>
                            <td><span class="badge badge-success"><?= number_format($producido) ?> <?= $unidad_orden ?></span></td>
                            <td><span class="badge badge-warning"><?= number_format($pendienteNum) ?> <?= $unidad_orden ?></span></td>
                            <td class="acciones-cell">
                                <a href="index.php?action=editarPlaneacion&id=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-view" title="Ver/Editar"><span class="action-icon">👁</span><span class="action-text">Ver</span></a>
                                <a href="index.php?action=activarPlaneacion&id=<?= $wo['work_order_id'] ?>" class="action-btn action-btn-toggle" onclick="return confirm('¿Desea reactivar esta orden desactivada?');" title="Reactivar"><span class="action-icon">♻</span><span class="action-text">Activar</span></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <p style="margin-top: 30px; text-align: center; padding: 0 15px;" class="btn-group">
        <a href="/index.php?action=planeacion" class="btn" style="margin-right: 10px;">📋 Nueva orden</a>
        <a href="index.php?action=seleccionarCentro" class="btn btn-secondary">← Producción</a>
    </p>

    <script>
        function aplicarFiltrosTrazabilidad() {
            // Obtener valores de los filtros
            var filtros = {
                codigo: (document.getElementById('buscar-codigo')?.value || '').toLowerCase(),
                fechaDesde: document.getElementById('filtro-fecha-desde')?.value || '',
                fechaHasta: document.getElementById('filtro-fecha-hasta')?.value || '',
                medida: (document.getElementById('filtro-medida')?.value || '').toLowerCase(),
                cliente: (document.getElementById('filtro-cliente')?.value || '').toLowerCase(),
                bolsa: (document.getElementById('filtro-bolsa')?.value || '').toLowerCase(),
                prioridad: document.getElementById('filtro-prioridad')?.value || '',
                estado: document.getElementById('filtro-estado')?.value || ''
            };

            var hayFiltrosActivos = !!(
                filtros.codigo ||
                filtros.fechaDesde ||
                filtros.fechaHasta ||
                filtros.medida ||
                filtros.cliente ||
                filtros.bolsa ||
                filtros.prioridad ||
                filtros.estado
            );
            
            var tabla = document.querySelector('.trazabilidad-table tbody');
            if (!tabla) return;
            
            var filas = tabla.querySelectorAll('tr');
            var visibles = 0;
            
            Array.prototype.forEach.call(filas, function(fila) {
                // Obtener atributos data de la fila
                var dataCodigo = (fila.dataset.codigo || '').toLowerCase();
                var dataFecha = fila.dataset.fecha || '';
                var dataMedida = (fila.dataset.medida || '').toLowerCase();
                var dataCliente = (fila.dataset.cliente || '').toLowerCase();
                var dataBolsa = (fila.dataset.bolsa || '').toLowerCase();
                var dataPrioridad = fila.dataset.prioridad || '';
                var dataEstado = fila.dataset.estado || '';
                
                // Validar cada filtro
                var cumpleCodigo = !filtros.codigo || dataCodigo.indexOf(filtros.codigo) !== -1;
                
                // Validar rango de fechas
                var cumpleFecha = true;
                if (filtros.fechaDesde || filtros.fechaHasta) {
                    if (dataFecha) {
                        if (filtros.fechaDesde && dataFecha < filtros.fechaDesde) cumpleFecha = false;
                        if (filtros.fechaHasta && dataFecha > filtros.fechaHasta) cumpleFecha = false;
                    }
                }
                
                var cumpleMedida = !filtros.medida || dataMedida.indexOf(filtros.medida) !== -1;
                var cumpleCliente = !filtros.cliente || dataCliente === filtros.cliente;
                var cumpleBolsa = !filtros.bolsa || dataBolsa === filtros.bolsa;
                var cumplePrioridad = !filtros.prioridad || dataPrioridad === filtros.prioridad;
                var cumpleEstado = !filtros.estado || dataEstado === filtros.estado;
                
                // Mostrar/ocultar fila
                if (hayFiltrosActivos && cumpleCodigo && cumpleFecha && cumpleMedida && cumpleCliente && cumpleBolsa && cumplePrioridad && cumpleEstado) {
                    fila.style.display = '';
                    visibles++;
                } else {
                    fila.style.display = 'none';
                }
            });
            
            // Mostrar/ocultar tabla y mensaje de sin resultados
            var tablaContainer = document.querySelector('.tabla-wrapper');
            var tablaElement = document.querySelector('.trazabilidad-table');
            var sinResultados = document.getElementById('sin-resultados-trazabilidad');
            var ayuda = document.getElementById('filtro-ayuda-trazabilidad');
            
            if (!hayFiltrosActivos) {
                if (tablaContainer) tablaContainer.style.display = 'none';
                if (sinResultados) sinResultados.style.display = 'none';
                if (ayuda) ayuda.style.display = 'block';
            } else if (visibles === 0) {
                if (!sinResultados) {
                    sinResultados = document.createElement('div');
                    sinResultados.id = 'sin-resultados-trazabilidad';
                    sinResultados.className = 'sin-resultados';
                    sinResultados.innerHTML = '<strong>No hay órdenes que coincidan con los filtros</strong><p>Intenta ajustar tus criterios de búsqueda</p>';
                    tablaContainer.parentNode.insertBefore(sinResultados, tablaContainer.nextSibling);
                }
                tablaContainer.style.display = 'none';
                sinResultados.style.display = 'block';
                if (ayuda) ayuda.style.display = 'none';
            } else {
                if (sinResultados) sinResultados.style.display = 'none';
                tablaContainer.style.display = '';
                if (ayuda) ayuda.style.display = 'none';
            }
            
            // Actualizar contador
            var contador = document.getElementById('contador-resultados');
            if (contador) {
                var total = filas.length;
                if (visibles === total) {
                    contador.textContent = '📊 Mostrando todas las ' + total + ' órdenes';
                } else {
                    contador.textContent = '🔍 Mostrando ' + visibles + ' de ' + total + ' órdenes';
                }
            }
        }
        
        function limpiarFiltrosTrazabilidad() {
            // Limpiar todos los inputs
            document.getElementById('buscar-codigo').value = '';
            document.getElementById('filtro-fecha-desde').value = '';
            document.getElementById('filtro-fecha-hasta').value = '';
            document.getElementById('filtro-medida').value = '';
            document.getElementById('filtro-cliente').value = '';
            document.getElementById('filtro-bolsa').value = '';
            document.getElementById('filtro-prioridad').value = '';
            document.getElementById('filtro-estado').value = '';
            
            // Reaplicar filtros
            aplicarFiltrosTrazabilidad();
        }

        function toggleInactivas(element) {
            const seccionInactivas = document.querySelector('.seccion-inactivas');
            if (seccionInactivas) {
                element.classList.toggle('active');
                if (element.classList.contains('active')) {
                    seccionInactivas.style.display = 'block';
                } else {
                    seccionInactivas.style.display = 'none';
                }
            }
        }
        
        // Inicializar event listeners
        document.addEventListener('DOMContentLoaded', function() {
            var selectores = [
                'buscar-codigo',
                'filtro-fecha-desde',
                'filtro-fecha-hasta',
                'filtro-medida',
                'filtro-cliente',
                'filtro-bolsa',
                'filtro-prioridad',
                'filtro-estado'
            ];
            
            var ayuda = document.getElementById('filtro-ayuda-trazabilidad');
            var tablaContainer = document.querySelector('.tabla-wrapper');
            if (tablaContainer) {
                tablaContainer.style.display = 'none';
            }
            if (ayuda) {
                ayuda.style.display = 'block';
            }

            selectores.forEach(function(id) {
                var elem = document.getElementById(id);
                if (elem) {
                    elem.addEventListener('input', aplicarFiltrosTrazabilidad);
                    elem.addEventListener('change', aplicarFiltrosTrazabilidad);
                }
            });
            
            // Inicializar contador
            aplicarFiltrosTrazabilidad();
        });
    </script>
    <?php
}
?>

    </main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>