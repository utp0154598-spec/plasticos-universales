<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
.bobina-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 4px solid #28a745;
}

.estado-disponible { background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
.estado-asignada { background: #d1ecf1; color: #0c5460; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
.estado-en_uso { background: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
.estado-consumida { background: #e9ecef; color: #495057; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
.estado-defectuosa { background: #f8d7da; color: #721c24; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }

.calidad-a { background: #28a745; color: white; padding: 4px 10px; border-radius: 10px; font-size: 0.8em; font-weight: bold; }
.calidad-b { background: #ffc107; color: #333; padding: 4px 10px; border-radius: 10px; font-size: 0.8em; font-weight: bold; }
.calidad-c { background: #ff8c00; color: white; padding: 4px 10px; border-radius: 10px; font-size: 0.8em; font-weight: bold; }
.calidad-rechazo { background: #dc3545; color: white; padding: 4px 10px; border-radius: 10px; font-size: 0.8em; font-weight: bold; }

.specs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 10px;
    margin: 15px 0;
}

.spec-item {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    text-align: center;
}

.spec-label {
    font-size: 0.8em;
    color: #666;
}

.spec-value {
    font-size: 1.2em;
    font-weight: bold;
    color: #333;
}
</style>

<div class="page-header">
    <h1>🎞️ Gestión de Bobinas</h1>
    <p>Consulta, filtra y administra bobinas registradas en producción</p>
</div>

<div style="margin-bottom: 20px;">
    <a href="index.php?action=listarCostales" class="btn btn-secondary">📦 Costales</a>
    <a href="index.php?action=editorEtiquetaBobina" class="btn btn-primary">⚙️ Editor Etiqueta</a>
    <a href="index.php?action=planeacion" class="btn btn-secondary">← Volver</a>
</div>

<?php
$estados = [];
$calidades = [];
$maquinas = [];
$clientes = [];
if (!empty($bobinas)) {
    foreach ($bobinas as $b) {
        if (!empty($b['estado'])) $estados[$b['estado']] = $b['estado'];
        if (!empty($b['calidad'])) $calidades[$b['calidad']] = $b['calidad'];
        if (!empty($b['maquina_nombre'])) $maquinas[$b['maquina_nombre']] = $b['maquina_nombre'];
        if (!empty($b['cliente_nombre'])) $clientes[$b['cliente_nombre']] = $b['cliente_nombre'];
    }
    ksort($estados);
    ksort($calidades);
    ksort($maquinas);
    ksort($clientes);
}
?>

<?php if (!empty($bobinas)): ?>
    <div class="card" style="padding: 16px; margin-bottom: 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Buscar</label>
            <div id="filtro-ayuda" class="alert alert-info" style="margin-bottom: 14px;">
                Aplica uno o más filtros para mostrar bobinas.
            </div>

            <div id="filtro-sin-resultados" class="alert alert-warning" style="display:none; margin-bottom: 14px;">
                No hay bobinas que coincidan con los filtros aplicados.
            </div>

                <input id="filtro-busqueda" type="text" placeholder="Codigo, orden, cliente, maquina..." style="width: 100%; padding: 8px;">
            </div>
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Estado</label>
                <select id="filtro-estado" style="width: 100%; padding: 8px;">
                    <option value="">Todos</option>
                    <?php foreach ($estados as $e): ?>
                        <option value="<?= htmlspecialchars($e) ?>"><?= htmlspecialchars($e) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Cliente</label>
                <select id="filtro-cliente" style="width: 100%; padding: 8px;">
                    <option value="">Todos</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Calidad</label>
                <select id="filtro-calidad" style="width: 100%; padding: 8px;">
                    <option value="">Todas</option>
                    <?php foreach ($calidades as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Máquina</label>
                <select id="filtro-maquina" style="width: 100%; padding: 8px;">
                    <option value="">Todas</option>
                    <?php foreach ($maquinas as $m): ?>
                        <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Peso min/max (kg)</label>
                <div style="display: flex; gap: 6px;">
                    <input id="filtro-peso-min" type="number" step="0.01" placeholder="Min" style="width: 100%; padding: 8px;">
                    <input id="filtro-peso-max" type="number" step="0.01" placeholder="Max" style="width: 100%; padding: 8px;">
                </div>
            </div>
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Fecha desde</label>
                <input id="filtro-fecha-desde" type="date" style="width: 100%; padding: 8px;">
            </div>
            <div>
                <label style="font-size: 0.85em; font-weight: bold;">Fecha hasta</label>
                <input id="filtro-fecha-hasta" type="date" style="width: 100%; padding: 8px;">
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; margin-top: 12px;">
            <button type="button" class="btn btn-secondary" id="filtro-limpiar">Limpiar filtros</button>
            <span id="filtro-contador" style="font-weight: bold; color: #333;"></span>
        </div>
    </div>
<?php endif; ?>

<?php if (empty($bobinas)): ?>
    <div class="alert alert-info">No hay bobinas registradas</div>
<?php else: ?>
    <?php foreach ($bobinas as $b): ?>
        <div class="bobina-card"
            data-codigo="<?= htmlspecialchars(strtolower($b['codigo_bobina'] ?? '')) ?>"
            data-orden="<?= htmlspecialchars(strtolower($b['orden_codigo'] ?? '')) ?>"
            data-producto="<?= htmlspecialchars(strtolower($b['producto'] ?? '')) ?>"
            data-cliente="<?= htmlspecialchars(strtolower($b['cliente_nombre'] ?? '')) ?>"
            data-maquina="<?= htmlspecialchars(strtolower($b['maquina_nombre'] ?? '')) ?>"
            data-estado="<?= htmlspecialchars(strtolower($b['estado'] ?? '')) ?>"
            data-calidad="<?= htmlspecialchars(strtolower($b['calidad'] ?? '')) ?>"
            data-turno="<?= htmlspecialchars(strtolower($b['turno'] ?? '')) ?>"
            data-fecha="<?= htmlspecialchars($b['fecha_produccion'] ?? '') ?>"
            data-peso="<?= htmlspecialchars($b['peso_kg'] ?? '') ?>"
            data-metraje="<?= htmlspecialchars($b['metraje'] ?? '') ?>"
            data-ancho="<?= htmlspecialchars($b['ancho_mm'] ?? '') ?>"
            data-calibre="<?= htmlspecialchars($b['calibre_micras'] ?? '') ?>"
            data-ubicacion="<?= htmlspecialchars(strtolower($b['ubicacion'] ?? '')) ?>"
        >
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div style="flex: 1;">
                    <h3 style="margin: 0 0 10px 0;">
                        🎞️ <?= htmlspecialchars($b['codigo_bobina']) ?>
                        <span class="estado-<?= strtolower($b['estado']) ?>"><?= $b['estado'] ?></span>
                        <span class="calidad-<?= strtolower($b['calidad']) ?>">Cal. <?= $b['calidad'] ?></span>
                    </h3>
                    
                    <div style="color: #666; margin-bottom: 10px;">
                        <?php if ($b['cliente_nombre']): ?>
                            <strong>👤 Cliente:</strong> 
                            <span style="font-weight: bold; color: #333;">
                                <?= htmlspecialchars($b['cliente_nombre']) ?>
                            </span><br>
                        <?php endif; ?>
                        
                        <?php if ($b['orden_codigo']): ?>
                            <strong>Orden:</strong> 
                            <a href="index.php?action=trazabilidad&wo=<?= $b['work_order_id'] ?>">
                                <?= htmlspecialchars($b['orden_codigo']) ?>
                            </a>
                            - <?= htmlspecialchars($b['producto'] ?? '') ?><br>
                        <?php endif; ?>
                        
                        <?php if ($b['nombre_operacion']): ?>
                            <strong>Operación:</strong> <?= htmlspecialchars($b['nombre_operacion']) ?><br>
                        <?php endif; ?>
                        
                        <?php if ($b['maquina_nombre']): ?>
                            <strong>Máquina:</strong> <?= htmlspecialchars($b['maquina_nombre']) ?><br>
                        <?php endif; ?>
                        
                        <strong>Fecha:</strong> <?= date('d/m/Y', strtotime($b['fecha_produccion'])) ?> 
                        <?= date('H:i', strtotime($b['hora_produccion'])) ?>
                        <?php if ($b['turno']): ?>
                            | Turno: <?= htmlspecialchars($b['turno']) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="specs-grid">
                <?php if ($b['peso_kg']): ?>
                <div class="spec-item">
                    <div class="spec-label">Peso</div>
                    <div class="spec-value"><?= number_format($b['peso_kg'], 2) ?> kg</div>
                </div>
                <?php endif; ?>
                
                <?php if ($b['metraje']): ?>
                <div class="spec-item">
                    <div class="spec-label">Metraje</div>
                    <div class="spec-value"><?= number_format($b['metraje'], 2) ?> m</div>
                </div>
                <?php endif; ?>
                
                <?php if ($b['ancho_mm']): ?>
                <div class="spec-item">
                    <div class="spec-label">Ancho</div>
                    <div class="spec-value"><?= $b['ancho_mm'] ?> mm</div>
                </div>
                <?php endif; ?>
                
                <?php if ($b['calibre_micras']): ?>
                <div class="spec-item">
                    <div class="spec-label">Calibre</div>
                    <div class="spec-value"><?= $b['calibre_micras'] ?> µ</div>
                </div>
                <?php endif; ?>
                
                <?php if ($b['ubicacion']): ?>
                <div class="spec-item">
                    <div class="spec-label">Ubicación</div>
                    <div class="spec-value"><?= htmlspecialchars($b['ubicacion']) ?></div>
                </div>
                <?php endif; ?>
            </div>

            <div style="margin-top: 15px;">
                <a href="index.php?action=verBobina&id=<?= $b['bobina_id'] ?>" class="btn btn-info" title="Ver trazabilidad completa">👁️ Trazabilidad</a>
                <a href="index.php?action=etiquetaBobina&id=<?= $b['bobina_id'] ?>" class="btn btn-success" title="Imprimir etiqueta" target="_blank">🏷️ Etiqueta</a>
                <a href="index.php?action=editarBobina&id=<?= $b['bobina_id'] ?>" class="btn" title="Editar">✏️ Editar</a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

 </main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

<script>
    (function() {
        var cards = Array.prototype.slice.call(document.querySelectorAll('.bobina-card'));
        var total = cards.length;

        function val(id) {
            var el = document.getElementById(id);
            return el ? el.value : '';
        }

        function num(v) {
            var n = parseFloat(v);
            return isNaN(n) ? null : n;
        }

        function matchRange(value, min, max) {
            if (value === null) return true;
            if (min !== null && value < min) return false;
            if (max !== null && value > max) return false;
            return true;
        }

        function filtrar() {
            var texto = val('filtro-busqueda').toLowerCase().trim();
            var estado = val('filtro-estado').toLowerCase();
            var cliente = val('filtro-cliente').toLowerCase();
            var calidad = val('filtro-calidad').toLowerCase();
            var maquina = val('filtro-maquina').toLowerCase();
            var fechaDesde = val('filtro-fecha-desde');
            var fechaHasta = val('filtro-fecha-hasta');
            var pesoMin = num(val('filtro-peso-min'));
            var pesoMax = num(val('filtro-peso-max'));
            var hayFiltrosActivos = !!(texto || estado || cliente || calidad || maquina || fechaDesde || fechaHasta || pesoMin !== null || pesoMax !== null);

            var visibles = 0;

            cards.forEach(function(card) {
                var cCodigo = card.dataset.codigo || '';
                var cOrden = card.dataset.orden || '';
                var cProducto = card.dataset.producto || '';
                var cCliente = card.dataset.cliente || '';
                var cMaquina = card.dataset.maquina || '';
                var cEstado = card.dataset.estado || '';
                var cCalidad = card.dataset.calidad || '';
                var cFecha = card.dataset.fecha || '';
                var cUbicacion = card.dataset.ubicacion || '';
                var cPeso = num(card.dataset.peso);

                var okTexto = true;
                if (texto) {
                    okTexto = (
                        cCodigo.indexOf(texto) !== -1 ||
                        cOrden.indexOf(texto) !== -1 ||
                        cProducto.indexOf(texto) !== -1 ||
                        cCliente.indexOf(texto) !== -1 ||
                        cMaquina.indexOf(texto) !== -1 ||
                        cUbicacion.indexOf(texto) !== -1
                    );
                }

                var okEstado = !estado || cEstado === estado;
                var okCliente = !cliente || cCliente === cliente;
                var okCalidad = !calidad || cCalidad === calidad;
                var okMaquina = !maquina || cMaquina === maquina;
                var okPeso = matchRange(cPeso, pesoMin, pesoMax);

                var okFecha = true;
                if (fechaDesde && cFecha && cFecha < fechaDesde) okFecha = false;
                if (fechaHasta && cFecha && cFecha > fechaHasta) okFecha = false;

                var visible = hayFiltrosActivos && okTexto && okEstado && okCliente && okCalidad && okMaquina && okPeso && okFecha;
                card.style.display = visible ? '' : 'none';
                if (visible) visibles++;
            });

            var contador = document.getElementById('filtro-contador');
            if (contador) {
                contador.textContent = hayFiltrosActivos
                    ? ('Mostrando ' + visibles + ' de ' + total + ' bobinas')
                    : 'Esperando filtros para mostrar bobinas';
            }

            var ayuda = document.getElementById('filtro-ayuda');
            var sinResultados = document.getElementById('filtro-sin-resultados');
            if (ayuda) ayuda.style.display = hayFiltrosActivos ? 'none' : 'block';
            if (sinResultados) sinResultados.style.display = (hayFiltrosActivos && visibles === 0) ? 'block' : 'none';
        }

        function limpiar() {
            var ids = [
                'filtro-busqueda','filtro-estado','filtro-cliente','filtro-calidad','filtro-maquina','filtro-peso-min','filtro-peso-max','filtro-fecha-desde','filtro-fecha-hasta'
            ];
            ids.forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.value = '';
            });
            filtrar();
        }

        var inputs = document.querySelectorAll(
            '#filtro-busqueda, #filtro-estado, #filtro-cliente, #filtro-calidad, #filtro-maquina, #filtro-peso-min, #filtro-peso-max, #filtro-fecha-desde, #filtro-fecha-hasta'
        );
        Array.prototype.forEach.call(inputs, function(el) {
            el.addEventListener('input', filtrar);
            el.addEventListener('change', filtrar);
        });

        var btnLimpiar = document.getElementById('filtro-limpiar');
        if (btnLimpiar) btnLimpiar.addEventListener('click', limpiar);

        filtrar();
    })();
</script>
