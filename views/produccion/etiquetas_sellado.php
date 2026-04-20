<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div style="margin-bottom:12px; background:#d4edda; color:#155724; padding:10px 12px; border-radius:8px; border-left:4px solid #28a745;">
            <?= htmlspecialchars($_SESSION['flash_success']) ?>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_warning'])): ?>
        <div style="margin-bottom:12px; background:#fff3cd; color:#856404; padding:10px 12px; border-radius:8px; border-left:4px solid #ffc107;">
            <?= htmlspecialchars($_SESSION['flash_warning']) ?>
        </div>
        <?php unset($_SESSION['flash_warning']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div style="margin-bottom:12px; background:#f8d7da; color:#721c24; padding:10px 12px; border-radius:8px; border-left:4px solid #dc3545;">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <style>
        .filtros-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .filtro-grupo {
            display: flex;
            flex-direction: column;
        }

        .filtro-grupo label {
            font-size: 0.85em;
            font-weight: 700;
            color: #555;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .filtro-grupo input,
        .filtro-grupo select {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 0.9em;
            transition: all 0.3s;
        }

        .filtro-grupo input:focus,
        .filtro-grupo select:focus {
            outline: none;
            border-color: #2c5f8d;
            box-shadow: 0 0 0 3px rgba(44, 95, 141, 0.1);
        }

        .tabla-wrapper {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            overflow-x: auto;
            margin-bottom: 2rem;
        }

        .etiquetas-tabla {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .etiquetas-tabla thead {
            background: #2c5f8d;
            color: white;
        }

        .etiquetas-tabla th {
            padding: 16px 14px;
            text-align: left;
            font-weight: 700;
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .etiquetas-tabla td {
            padding: 14px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }

        .etiquetas-tabla tbody tr {
            transition: background 0.2s;
        }

        .etiquetas-tabla tbody tr:hover {
            background: #f8f9ff;
        }

        .etiquetas-tabla tbody tr:last-child td {
            border-bottom: none;
        }

        .contador-badge {
            display: inline-block;
            padding: 8px 16px;
            background: #E8F4FC;
            color: #2c5f8d;
            border-radius: 8px;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .action-btn {
            padding: 8px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            width: 38px;
            height: 38px;
            min-width: 38px;
        }

        .action-btn-view {
            background: #E8F4FC;
            color: #3498DB;
            border: 1px solid #3498DB;
        }

        .action-btn-print {
            background: #E8F5E9;
            color: #27AE60;
            border: 1px solid #27AE60;
        }

        .action-btn-delete {
            background: #FDEDEC;
            color: #E74C3C;
            border: 1px solid #E74C3C;
        }

        .action-btn-view:hover,
        .action-btn-print:hover,
        .action-btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        @media (max-width: 768px) {
            main { padding: 0 1rem; }
            .filtros-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom: 1rem;">
        <a href="index.php?action=panelOperadores" class="btn btn-secondary">← Volver al Panel</a>
        <a href="index.php?action=editorEtiquetaSellado" class="btn btn-primary">⚙️ Editor Etiqueta</a>
    </div>

    <div class="page-header">
        <h1>🏷️ Etiquetas de Sellado</h1>
        <p>Historial y acceso rápido a etiquetas de producción en sellado</p>
    </div>

    <div class="card">
        <h3>🔍 Filtros de Búsqueda</h3>
        <div class="filtros-grid">
            <div class="filtro-grupo">
                <label>Buscar Orden</label>
                <input type="text" id="filtro-orden" placeholder="Código de orden...">
            </div>
            <div class="filtro-grupo">
                <label>Buscar Producto</label>
                <input type="text" id="filtro-producto" placeholder="Nombre del producto...">
            </div>
            <div class="filtro-grupo">
                <label>Buscar Cliente</label>
                <input type="text" id="filtro-cliente" placeholder="Nombre del cliente...">
            </div>
            <div class="filtro-grupo">
                <label>Fecha desde</label>
                <input type="date" id="filtro-fecha-desde">
            </div>
            <div class="filtro-grupo">
                <label>Fecha hasta</label>
                <input type="date" id="filtro-fecha-hasta">
            </div>
            <div class="filtro-grupo">
                <label>Cantidad mín.</label>
                <input type="number" id="filtro-cantidad-min" placeholder="Min" step="1">
            </div>
        </div>
        <div style="display: flex; gap: 10px; margin-top: 1rem;">
            <button class="btn btn-primary" id="btn-filtrar">🔍 Filtrar</button>
            <button class="btn btn-secondary" id="btn-limpiar">🔄 Limpiar</button>
        </div>
    </div>

    <div class="contador-badge" id="contador">Cargando...</div>

    <div id="contenedor-tabla">
        <?php if (empty($etiquetas)): ?>
            <div class="alert alert-info">📋 No hay etiquetas de sellado registradas</div>
        <?php else: ?>
            <div class="tabla-wrapper">
                <table class="etiquetas-tabla">
                    <thead>
                        <tr>
                            <th>Serial</th>
                            <th>Orden</th>
                            <th>Producto</th>
                            <th>Cliente</th>
                            <th>Cantidad</th>
                            <th>Fecha</th>
                            <th>🔗 Costales Origen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($etiquetas as $et): ?>
                            <tr 
                                data-orden="<?= htmlspecialchars(strtolower($et['orden_codigo'] ?? '')) ?>"
                                data-producto="<?= htmlspecialchars(strtolower($et['producto'] ?? '')) ?>"
                                data-cliente="<?= htmlspecialchars(strtolower($et['cliente'] ?? '')) ?>"
                                data-fecha="<?= htmlspecialchars($et['created_at'] ?? '') ?>"
                                data-cantidad="<?= htmlspecialchars($et['cantidad_generada'] ?? '') ?>"
                            >
                                <td><strong><?= htmlspecialchars($et['etiqueta_serial'] ?? ('SERIAL-' . ($et['output_id'] ?? ''))) ?></strong></td>
                                <td><strong><?= htmlspecialchars($et['orden_codigo'] ?? 'N/A') ?></strong></td>
                                <td><?= htmlspecialchars($et['producto'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($et['cliente'] ?? 'N/A') ?></td>
                                <td>
                                    <strong><?= number_format($et['cantidad_generada'] ?? 0) ?></strong>
                                    <span style="color: #666; font-size: 0.9em;"><?= strtolower($et['unidad_medida'] ?? 'piezas') ?></span>
                                </td>
                                <td style="font-size: 0.9em; color: #666;">
                                    <?= date('d/m/Y H:i', strtotime($et['created_at'] ?? '')) ?>
                                </td>
                                <td style="font-size: 0.85em; color: #555; max-width: 250px;">
                                    <?php if (!empty($et['costales_origen'])): ?>
                                        <?php
                                            $costales = explode(' | ', $et['costales_origen']);
                                            foreach (array_slice($costales, 0, 2) as $costal) {
                                                echo '• ' . htmlspecialchars(trim($costal)) . '<br>';
                                            }
                                            if (count($costales) > 2) {
                                                echo '<em style="color: #999;">+ ' . (count($costales) - 2) . ' más</em>';
                                            }
                                        ?>
                                        <?php if (count($costales) > 2): ?>
                                        <details style="margin-top: 8px; cursor: pointer;">
                                            <summary style="color: #2c5f8d; font-weight: 600; font-size: 0.85em;">Ver todos</summary>
                                            <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #ddd;">
                                                <?php
                                                    foreach ($costales as $costal) {
                                                        echo '• ' . htmlspecialchars(trim($costal)) . '<br>';
                                                    }
                                                ?>
                                            </div>
                                        </details>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span style="color: #999;">Sin datos</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                        <a class="action-btn action-btn-view" href="index.php?action=verEtiquetaSellado&id=<?= $et['output_id'] ?>" title="Ver Trazabilidad">
                                            👁️
                                        </a>
                                        <a class="action-btn action-btn-print" href="index.php?action=generarEtiquetaSellado&id=<?= $et['output_id'] ?>" target="_blank" title="Imprimir">
                                            🖨️
                                        </a>
                                        <a class="action-btn action-btn-delete" href="index.php?action=eliminarEtiquetaSellado&id=<?= $et['output_id'] ?>" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar esta etiqueta de sellado? Esta accion no se puede deshacer.');">
                                            🗑️
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</main>

<script>
    (function() {
        var filas = Array.prototype.slice.call(document.querySelectorAll('.etiquetas-tabla tbody tr'));
        var total = filas.length;

        function val(id) {
            var el = document.getElementById(id);
            return el ? el.value : '';
        }

        function filtrar() {
            var orden = val('filtro-orden').toLowerCase().trim();
            var producto = val('filtro-producto').toLowerCase().trim();
            var cliente = val('filtro-cliente').toLowerCase().trim();
            var fechaDesde = val('filtro-fecha-desde');
            var fechaHasta = val('filtro-fecha-hasta');
            var cantidadMin = parseInt(val('filtro-cantidad-min')) || 0;

            var visibles = 0;

            filas.forEach(function(fila) {
                var fOrden = fila.dataset.orden || '';
                var fProducto = fila.dataset.producto || '';
                var fCliente = fila.dataset.cliente || '';
                var fFecha = fila.dataset.fecha || '';
                var fCantidad = parseInt(fila.dataset.cantidad) || 0;

                var okOrden = !orden || fOrden.indexOf(orden) !== -1;
                var okProducto = !producto || fProducto.indexOf(producto) !== -1;
                var okCliente = !cliente || fCliente.indexOf(cliente) !== -1;

                var okFecha = true;
                if (fechaDesde && fFecha && fFecha.split(' ')[0] < fechaDesde) okFecha = false;
                if (fechaHasta && fFecha && fFecha.split(' ')[0] > fechaHasta) okFecha = false;

                var okCantidad = fCantidad >= cantidadMin;

                var visible = okOrden && okProducto && okCliente && okFecha && okCantidad;
                fila.style.display = visible ? '' : 'none';
                if (visible) visibles++;
            });

            var contador = document.getElementById('contador');
            if (contador) {
                if (visibles === 0) {
                    contador.textContent = 'No hay resultados';
                    contador.style.color = '#dc3545';
                } else {
                    contador.textContent = 'Mostrando ' + visibles + ' de ' + total + ' etiquetas';
                    contador.style.color = '#2c5f8d';
                }
            }
        }

        function limpiar() {
            var ids = ['filtro-orden', 'filtro-producto', 'filtro-cliente', 'filtro-fecha-desde', 'filtro-fecha-hasta', 'filtro-cantidad-min'];
            ids.forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.value = '';
            });
            filtrar();
        }

        var btnFiltrar = document.getElementById('btn-filtrar');
        var btnLimpiar = document.getElementById('btn-limpiar');

        if (btnFiltrar) btnFiltrar.addEventListener('click', filtrar);
        if (btnLimpiar) btnLimpiar.addEventListener('click', limpiar);

        var inputs = document.querySelectorAll('#filtro-orden, #filtro-producto, #filtro-cliente, #filtro-fecha-desde, #filtro-fecha-hasta, #filtro-cantidad-min');
        Array.prototype.forEach.call(inputs, function(el) {
            el.addEventListener('input', filtrar);
            el.addEventListener('change', filtrar);
        });

        filtrar();
    })();
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
