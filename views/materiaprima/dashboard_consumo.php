<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<?php
// Validaciones
if (!isset($costales) || empty($costales)) {
    $costales = [];
}
if (!isset($detalles)) {
    $detalles = [];
}
?>
<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">
    <style>
        .dashboard-header {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .dashboard-header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2.5em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dashboard-header p {
            color: #666;
            font-size: 0.95em;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .stat-card {
            background: #2c5f8d;
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-card .value {
            font-size: 2.5em;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-card .label {
            font-size: 0.9em;
            opacity: 0.9;
        }

        .costales-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .costal-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .costal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .costal-header {
            background: #2c5f8d;
            color: white;
            padding: 20px;
            position: relative;
        }

        .costal-header .codigo {
            font-size: 1.3em;
            font-weight: bold;
            margin-bottom: 5px;
            font-family: 'Courier New', monospace;
        }

        .costal-header .proveedor {
            font-size: 0.9em;
            opacity: 0.9;
        }

        .costal-header .estado {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
        }

        .estado.disponible {
            background: rgba(76, 175, 80, 0.2);
            color: #4CAF50;
        }

        .estado.parcial {
            background: rgba(255, 193, 7, 0.2);
            color: #FFC107;
        }

        .estado.agotado {
            background: rgba(244, 67, 54, 0.2);
            color: #F44336;
        }

        .costal-body {
            padding: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #666;
            font-size: 0.9em;
        }

        .info-value {
            color: #333;
            font-weight: bold;
            font-size: 1.1em;
        }

        .progress-container {
            margin: 15px 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 0.85em;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #ddd;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2c5f8d 0%, #2c5f8d 100%);
            transition: width 0.3s;
        }

        .costal-footer {
            background: #f5f5f5;
            padding: 15px 20px;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .costal-footer a {
            color: #2c5f8d;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9em;
        }

        .costal-footer a:hover {
            color: #2c5f8d;
            text-decoration: underline;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
        }

        .details-table th {
            background: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
            font-size: 0.9em;
        }

        .details-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            font-size: 0.9em;
        }

        .details-table tr:hover {
            background: #f9f9f9;
        }

        .empty-state {
            background: white;
            padding: 60px 20px;
            border-radius: 8px;
            text-align: center;
            color: #999;
        }

        .empty-state .emoji {
            font-size: 4em;
            margin-bottom: 20px;
        }

        .empty-state h2 {
            color: #666;
            margin-bottom: 10px;
        }

        .back-link {
            display: inline-block;
            color: white;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .toggle-btn {
            background: #2c5f8d;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: bold;
            transition: transform 0.2s;
        }

        .toggle-btn:hover {
            transform: scale(1.05);
        }

        .toggle-btn.active {
            background: #2c5f8d;
        }

        .detalles-container {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .detalles-container.show {
            display: block;
        }

        @media (max-width: 768px) {
            .costales-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-header h1 {
                font-size: 1.8em;
            }

            .stats-row {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-header">
        <h1>📊 Dashboard de Consumo de Costales</h1>
        <div>
            <a href="/index.php?action=listarCostales" class="btn btn-secondary">← Volver a Costales</a>
        </div>
    </div>

    <div class="card" style="padding: 25px; margin-bottom: 30px;">
        <div class="dashboard-header">
            <p style="margin-bottom: 20px;">Visualiza en tiempo real d&oacute;nde se est&aacute;n tomando los costales y qu&eacute; cantidad se est&aacute; utilizando</p>

            <div class="stats-row">
                <div class="stat-card">
                    <div class="label">Total de Costales</div>
                    <div class="value"><?php echo count($costales); ?></div>
                </div>
                <div class="stat-card">
                    <div class="label">Costales en Uso</div>
                    <div class="value"><?php 
                        $en_uso = count(array_filter($costales, fn($c) => $c['peso_disponible'] > 0 && $c['peso_disponible'] < $c['peso_inicial']));
                        echo $en_uso;
                    ?></div>
                </div>
                <div class="stat-card">
                    <div class="label">Costales Disponibles</div>
                    <div class="value"><?php 
                        $disponibles = count(array_filter($costales, fn($c) => $c['peso_disponible'] == $c['peso_inicial']));
                        echo $disponibles;
                    ?></div>
                </div>
                <div class="stat-card">
                    <div class="label">Costales Agotados</div>
                    <div class="value"><?php 
                        $agotados = count(array_filter($costales, fn($c) => $c['peso_disponible'] == 0));
                        echo $agotados;
                    ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTROS -->
    <div class="card" style="padding: 25px; margin-bottom: 30px;">
            <h3 style="margin-bottom: 20px; color: #333; font-size: 1.2em;">🔍 Filtros</h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <!-- Filtro por Proveedor -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Proveedor:</label>
                    <select id="filtro-proveedor" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 0.95em;">
                        <option value="">-- Todos --</option>
                        <?php 
                        $proveedores = array_unique(array_column($costales, 'proveedor'));
                        sort($proveedores);
                        foreach ($proveedores as $prov): ?>
                            <option value="<?= htmlspecialchars($prov ?? '') ?>">
                                <?= htmlspecialchars($prov ?? 'Sin proveedor') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filtro por Tipo de Material -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Tipo Material:</label>
                    <select id="filtro-tipo" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 0.95em;">
                        <option value="">-- Todos --</option>
                        <?php 
                        $tipos = array_unique(array_column($costales, 'tipo_material'));
                        sort($tipos);
                        foreach ($tipos as $tipo): ?>
                            <option value="<?= htmlspecialchars($tipo) ?>">
                                <?= htmlspecialchars($tipo) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filtro por Estado -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Estado:</label>
                    <select id="filtro-estado" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 0.95em;">
                        <option value="">-- Todos --</option>
                        <option value="disponible">✅ Disponible (100%)</option>
                        <option value="parcial">⚠️ En Uso (Parcial)</option>
                        <option value="agotado">❌ Agotado</option>
                    </select>
                </div>

                <!-- Botón Limpiar Filtros -->
                <div style="display: flex; align-items: flex-end;">
                    <button onclick="limpiarFiltros()" style="width: 100%; padding: 10px; background: #999; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                        🔄 Limpiar Filtros
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($costales)): ?>
            <div class="costales-grid" id="costales-container">
                <?php foreach ($costales as $costal): ?>
                    <?php
                        $porcentaje = $costal['porcentaje_uso'] ?? 0;
                        if ($costal['peso_disponible'] == $costal['peso_inicial']) {
                            $estado_clase = 'disponible';
                            $estado_texto = 'DISPONIBLE';
                        } elseif ($costal['peso_disponible'] > 0) {
                            $estado_clase = 'parcial';
                            $estado_texto = 'EN USO';
                        } else {
                            $estado_clase = 'agotado';
                            $estado_texto = 'AGOTADO';
                        }
                    ?>
                    <div class="costal-card" 
                         data-proveedor="<?= htmlspecialchars($costal['proveedor'] ?? '') ?>"
                         data-tipo="<?= htmlspecialchars($costal['tipo_material'] ?? '') ?>"
                         data-estado="<?= $estado_clase ?>">
                        <div class="costal-header">
                            <div class="codigo"><?php echo htmlspecialchars($costal['serial']); ?></div>
                            <div class="proveedor"><?php echo htmlspecialchars($costal['proveedor'] ?? 'Sin Proveedor'); ?></div>
                            <div class="estado <?php echo $estado_clase; ?>"><?php echo $estado_texto; ?></div>
                        </div>

                        <div class="costal-body">
                            <div class="info-row">
                                <span class="info-label">Tipo de Material</span>
                                <span class="info-value"><?php echo htmlspecialchars($costal['tipo_material'] ?? 'N/A'); ?></span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Peso Inicial</span>
                                <span class="info-value"><?php echo number_format($costal['peso_inicial'], 2); ?> kg</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Peso Disponible</span>
                                <span class="info-value" style="color: <?php echo $costal['peso_disponible'] > 0 ? '#4CAF50' : '#F44336'; ?>">
                                    <?php echo number_format($costal['peso_disponible'], 2); ?> kg
                                </span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Peso Consumido</span>
                                <span class="info-value"><?php echo number_format($costal['peso_consumido'] ?? 0, 2); ?> kg</span>
                            </div>

                            <div class="progress-container">
                                <div class="progress-label">
                                    <span>Uso</span>
                                    <span><?php echo number_format($porcentaje, 1); ?>%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $porcentaje; ?>%"></div>
                                </div>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Total de Consumos</span>
                                <span class="info-value"><?php echo $costal['total_consumos'] ?? 0; ?></span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Fecha Recepci&oacute;n</span>
                                <span class="info-value"><?php echo !empty($costal['fecha_recepcion']) ? date_format(date_create($costal['fecha_recepcion']), 'd/m/Y') : 'N/A'; ?></span>
                            </div>
                        </div>

                        <div class="costal-footer">
                            <button class="toggle-btn" onclick="toggleDetalles(this, <?php echo $costal['bag_id']; ?>)">
                                📋 Ver Detalles de Consumo
                            </button>
                            <div style="margin-top: 10px;">
                                <a href="/index.php?action=trazabilidadCostal&id=<?php echo $costal['bag_id']; ?>">🔗 Trazabilidad Completa</a>
                            </div>
                        </div>

                        <div class="detalles-container" id="detalles-<?php echo $costal['bag_id']; ?>">
                            <h3 style="margin-bottom: 15px; color: #333;">Historial de Consumo</h3>
                            <?php
                                $consumos_costal = array_filter($detalles, fn($d) => $d['bag_id'] == $costal['bag_id']);
                                if (!empty($consumos_costal)):
                            ?>
                                <table class="details-table">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Operaci&oacute;n</th>
                                            <th>M&aacute;quina</th>
                                            <th>Operador</th>
                                            <th>Cantidad</th>
                                            <th>C&oacute;digo de Bobina</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($consumos_costal as $consumo): ?>
                                            <tr>
                                                <td><?php echo !empty($consumo['fecha_consumo']) ? date_format(date_create($consumo['fecha_consumo']), 'd/m/Y H:i') : 'N/A'; ?></td>
                                                <td><?php echo htmlspecialchars($consumo['nombre_operacion'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($consumo['maquina'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($consumo['operador'] ?? 'N/A'); ?></td>
                                                <td><?php echo number_format($consumo['cantidad_consumida'], 2); ?> kg</td>
                                                <td>
                                                    <?php if ($consumo['codigo_bobina']): ?>
                                                        <code style="background: #f0f0f0; padding: 3px 6px; border-radius: 3px;">
                                                            <?php echo htmlspecialchars($consumo['codigo_bobina']); ?>
                                                        </code>
                                                    <?php else: ?>
                                                        <span style="color: #999;">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p style="color: #999; text-align: center; padding: 20px;">
                                    ℹ️ Sin consume a&uacute;n
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="emoji">📦</div>
                <h2>No hay costales registrados a&uacute;n</h2>
                <p><a href="/index.php?action=crearCostal" style="color: #2c5f8d; text-decoration: none;">Crear nuevo costal →</a></p>
            </div>
        <?php endif; ?>

    <script>
        function toggleDetalles(btn, bagId) {
            const container = document.getElementById('detalles-' + bagId);
            container.classList.toggle('show');
            btn.classList.toggle('active');
            
            if (container.classList.contains('show')) {
                btn.textContent = '📋 Ocultar Detalles';
            } else {
                btn.textContent = '📋 Ver Detalles de Consumo';
            }
        }
    </script>

    <script>
    // ===== FILTROS =====
    function aplicarFiltros() {
        const filtroProveedor = document.getElementById('filtro-proveedor').value.toLowerCase();
        const filtroTipo = document.getElementById('filtro-tipo').value.toLowerCase();
        const filtroEstado = document.getElementById('filtro-estado').value.toLowerCase();
        
        const tarjetas = document.querySelectorAll('.costal-card');
        let visibles = 0;
        
        tarjetas.forEach(tarjeta => {
            const proveedor = tarjeta.getAttribute('data-proveedor').toLowerCase();
            const tipo = tarjeta.getAttribute('data-tipo').toLowerCase();
            const estado = tarjeta.getAttribute('data-estado').toLowerCase();
            
            let mostrar = true;
            
            if (filtroProveedor && !proveedor.includes(filtroProveedor)) mostrar = false;
            if (filtroTipo && !tipo.includes(filtroTipo)) mostrar = false;
            if (filtroEstado && estado !== filtroEstado) mostrar = false;
            
            if (mostrar) {
                tarjeta.style.display = 'block';
                visibles++;
            } else {
                tarjeta.style.display = 'none';
            }
        });
        
        // Mostrar/ocultar mensaje de sin resultados
        const container = document.getElementById('costales-container');
        let mensaje = container.querySelector('.sin-resultados');
        
        if (visibles === 0) {
            if (!mensaje) {
                mensaje = document.createElement('div');
                mensaje.className = 'sin-resultados';
                mensaje.style.cssText = 'grid-column: 1/-1; text-align: center; padding: 40px; color: #999; font-size: 1.1em;';
                mensaje.innerHTML = '❌ No hay costales que coincidan con los filtros seleccionados';
                container.appendChild(mensaje);
            }
        } else {
            if (mensaje) mensaje.remove();
        }
    }
    
    function limpiarFiltros() {
        document.getElementById('filtro-proveedor').value = '';
        document.getElementById('filtro-tipo').value = '';
        document.getElementById('filtro-estado').value = '';
        aplicarFiltros();
    }
    
    // Agregar listeners a los filtros
    document.getElementById('filtro-proveedor').addEventListener('change', aplicarFiltros);
    document.getElementById('filtro-tipo').addEventListener('change', aplicarFiltros);
    document.getElementById('filtro-estado').addEventListener('change', aplicarFiltros);
    </script>
</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
