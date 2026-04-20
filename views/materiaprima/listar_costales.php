<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
.costal-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 4px solid #2c5f8d;
}

.estado-disponible { background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
.estado-en_uso { background: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
.estado-agotado { background: #f8d7da; color: #721c24; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; text-transform: uppercase; }
.estado-bloqueado { background: #e9ecef; color: #495057; padding: 6px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }

.costal-agotado {
    opacity: 0.7;
    border-left-color: #dc3545 !important;
}

.badge-agotado {
    background: #dc3545;
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 0.9em;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 10px;
    margin: 10px 0;
}

.info-item {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
}

.info-label {
    font-size: 0.85em;
    color: #666;
    margin-bottom: 5px;
}

.info-value {
    font-size: 1.1em;
    font-weight: bold;
    color: #333;
}

.stock-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

.stock-card {
    background: #fff;
    border-radius: 10px;
    padding: 14px;
    border-left: 6px solid #ccc;
    box-shadow: 0 1px 6px rgba(0,0,0,0.08);
}

.stock-card.verde { border-left-color: #28a745; }
.stock-card.amarillo { border-left-color: #ffc107; }
.stock-card.rojo { border-left-color: #dc3545; }

.stock-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
}

.stock-dot.verde { background: #28a745; }
.stock-dot.amarillo { background: #ffc107; }
.stock-dot.rojo { background: #dc3545; }

.umbral-actions {
    margin-bottom: 12px;
}

.umbral-toggle-btn {
    background: #2c5f8d;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 10px 14px;
    font-weight: 600;
    cursor: pointer;
}

.umbral-panel {
    background: #f7fafc;
    border: 1px solid #d7e1ea;
    border-radius: 10px;
    padding: 14px;
    margin-bottom: 14px;
    display: none;
}

.umbral-panel.is-open {
    display: block;
}

.umbral-panel-title {
    margin: 0 0 10px 0;
    color: #2c5f8d;
    font-weight: 700;
}

.umbral-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 10px;
}

.umbral-item {
    background: #fff;
    border: 1px solid #dbe5ee;
    border-radius: 8px;
    padding: 10px;
}

.umbral-item.verde { border-left: 4px solid #28a745; }
.umbral-item.amarillo { border-left: 4px solid #ffc107; }
.umbral-item.rojo { border-left: 4px solid #dc3545; }

.umbral-item-form {
    display: grid;
    grid-template-columns: 1fr 110px auto;
    align-items: center;
    gap: 8px;
}

.umbral-item-label {
    font-weight: 700;
    color: #233b5d;
    font-size: 0.95em;
}

.umbral-item-input {
    width: 100%;
    min-width: 0;
    padding: 7px 9px;
    border: 1px solid #b8c7d6;
    border-radius: 6px;
    text-align: right;
    font-weight: 600;
}

.umbral-item-btn {
    border: none;
    border-radius: 6px;
    background: #2c5f8d;
    color: #fff;
    padding: 7px 10px;
    font-size: 0.82em;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}

.umbral-row-status {
    margin-top: 6px;
    font-size: 0.8em;
    color: #6c757d;
}

.umbral-row-status.changed {
    color: #856404;
    font-weight: 600;
}

.umbral-save-all {
    margin-top: 12px;
    display: flex;
    justify-content: flex-end;
}

.umbral-save-all-btn {
    border: none;
    border-radius: 8px;
    background: #1f6fb2;
    color: #fff;
    padding: 10px 14px;
    font-weight: 700;
    cursor: pointer;
}

.acciones-superiores {
    margin-bottom: 20px;
    padding: 14px;
    border-radius: 12px;
    background: linear-gradient(135deg, #eef5fb, #f8fbff);
    border: 1px solid #d6e3ef;
    box-shadow: 0 2px 8px rgba(44,95,141,0.12);
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.acciones-superiores .btn-accion {
    border-radius: 8px;
    padding: 9px 14px;
    text-decoration: none;
    font-weight: 700;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.acciones-superiores .btn-accion:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 10px rgba(44,95,141,0.2);
}

@media (max-width: 560px) {
    .umbral-item-form {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="page-header">
    <h1>📋 Gestión de Materia Prima (Costales)</h1>
    <p>Historial y control de inventario de costales de materia prima</p>
</div>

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

<?php
    $abrirPanelUmbrales = (($_GET['showUmbrales'] ?? '') === '1');
    $hayFiltrosAplicados = ((trim((string)($_GET['busqueda'] ?? '')) !== '')
        || (trim((string)($_GET['tipo_material'] ?? '')) !== '')
        || (trim((string)($_GET['proveedor_id'] ?? '')) !== '')
        || (trim((string)($_GET['estado'] ?? '')) !== ''));
    $tiposCriticos = array_values(array_filter($stockSemaforo ?? [], function ($item) {
        return ($item['estado'] ?? '') === 'rojo';
    }));
    $tiposAdvertencia = array_values(array_filter($stockSemaforo ?? [], function ($item) {
        return ($item['estado'] ?? '') === 'amarillo';
    }));
?>

<div class="acciones-superiores">
    <a href="index.php?action=crearCostal" class="btn btn-accion">➕ Registrar Nuevo Costal</a>
    <a href="index.php?action=dashboardConsumoCostales" class="btn btn-info btn-accion">📊 Dashboard de Consumo</a>
    <a href="index.php?action=editorEtiquetaCostal" class="btn btn-secondary btn-accion">⚙️ Editor Etiqueta</a>
    <a href="index.php?action=listarProveedores" class="btn btn-secondary btn-accion">👥 Proveedores</a>
    <a href="dashboard" class="btn btn-secondary btn-accion">← Volver al Dashboard</a>
</div>

<?php if (!empty($tiposCriticos) || !empty($tiposAdvertencia)): ?>
<div style="margin-bottom: 18px; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
    <?php if (!empty($tiposCriticos)): ?>
    <div style="background:#f8d7da; color:#721c24; padding:12px 14px; border-left:6px solid #dc3545;">
        <strong>🚨 Alerta Crítica de Stock:</strong>
        <?php foreach ($tiposCriticos as $idx => $item): ?>
            <?= $idx > 0 ? ' | ' : ' ' ?>
            <?= htmlspecialchars($item['tipo']) ?> (<?= number_format((float)($item['kg_disponibles'] ?? 0), 2) ?> kg)
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($tiposAdvertencia)): ?>
    <div style="background:#fff3cd; color:#856404; padding:12px 14px; border-left:6px solid #ffc107;">
        <strong>⚠️ Aviso de Stock Bajo:</strong>
        <?php foreach ($tiposAdvertencia as $idx => $item): ?>
            <?= $idx > 0 ? ' | ' : ' ' ?>
            <?= htmlspecialchars($item['tipo']) ?> (<?= number_format((float)($item['kg_disponibles'] ?? 0), 2) ?> kg)
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if (!empty($stockSemaforo)): ?>
<div style="margin-bottom: 10px; color:#555; font-size:0.9em;">
    Visualiza el stock por tipo. Amarillo: por debajo del umbral. Rojo: por debajo del 50% del umbral.
</div>

<div class="umbral-actions">
    <button type="button" id="btn-toggle-umbrales" class="umbral-toggle-btn">
        <?= $abrirPanelUmbrales ? '✖️ Cerrar configuración' : '⚙️ Modificar umbrales' ?>
    </button>
</div>

<div id="umbral-panel" class="umbral-panel <?= $abrirPanelUmbrales ? 'is-open' : '' ?>" data-open="<?= $abrirPanelUmbrales ? '1' : '0' ?>">
    <p class="umbral-panel-title">Configuración de umbrales por material</p>
    <form method="POST" action="index.php?action=guardarUmbralesMateriaPrima" id="form-umbrales-masivo">
        <div class="umbral-list">
            <?php foreach ($stockSemaforo as $item): ?>
                <div class="umbral-item <?= htmlspecialchars($item['estado']) ?>">
                    <div class="umbral-item-form">
                        <div class="umbral-item-label"><?= htmlspecialchars($item['tipo']) ?></div>
                        <input type="number" name="umbrales[<?= htmlspecialchars($item['tipo_material']) ?>]" class="umbral-item-input" step="0.01" min="0" value="<?= htmlspecialchars(number_format((float)$item['umbral_kg'], 2, '.', '')) ?>" data-original="<?= htmlspecialchars(number_format((float)$item['umbral_kg'], 2, '.', '')) ?>">
                        <button type="button" class="umbral-item-btn js-reset-umbral">Restaurar</button>
                    </div>
                    <div class="umbral-row-status">Sin cambios</div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="umbral-save-all">
            <button type="submit" class="umbral-save-all-btn" id="btn-guardar-todos-umbrales">💾 Guardar todos los umbrales</button>
        </div>
    </form>
</div>

<div class="stock-grid">
    <?php foreach ($stockSemaforo as $item): ?>
        <div class="stock-card <?= htmlspecialchars($item['estado']) ?>">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <strong>
                    <span class="stock-dot <?= htmlspecialchars($item['estado']) ?>"></span>
                    <?= htmlspecialchars($item['tipo']) ?>
                </strong>
                <small>Umbral: <?= number_format($item['umbral_kg'], 2) ?> kg</small>
            </div>
            <div style="font-size:1.35em; font-weight:700; color:#2c5f8d;"><?= number_format($item['kg_disponibles'], 2) ?> kg</div>
            <div style="font-size:0.9em; color:#666; margin-top:4px;">
                <?= (int)$item['costales_con_stock'] ?> con stock / <?= (int)$item['total_costales'] ?> total
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- FILTROS -->
<div style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <form id="form-filtros-costales" method="get" action="index.php">
        <input type="hidden" name="action" value="listarCostales">
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
            <!-- Búsqueda por serial -->
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #333; font-size: 0.9em;">🔍 Buscar Serial</label>
                <input type="text" name="busqueda" placeholder="Ej: SERIAL-0045" value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>" style="width: 100%; padding: 10px; border-radius: 6px; border: 2px solid #ddd; font-size: 0.95em;">
            </div>
            
            <!-- Tipo de material -->
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #333; font-size: 0.9em;">📦 Tipo de Material</label>
                <select name="tipo_material" style="width: 100%; padding: 10px; border-radius: 6px; border: 2px solid #ddd; font-size: 0.95em;">
                    <option value="">-- Todos --</option>
                    <?php foreach (($tiposMateriales ?? []) as $tipo): ?>
                        <option value="<?= htmlspecialchars($tipo) ?>" <?= (isset($_GET['tipo_material']) && $_GET['tipo_material'] === $tipo) ? 'selected' : '' ?>>
                            <?= htmlspecialchars(str_replace('_', ' ', $tipo)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Proveedor -->
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #333; font-size: 0.9em;">🏭 Proveedor</label>
                <select name="proveedor_id" style="width: 100%; padding: 10px; border-radius: 6px; border: 2px solid #ddd; font-size: 0.95em;">
                    <option value="">-- Todos --</option>
                    <?php if (!empty($proveedores)): ?>
                        <?php foreach ($proveedores as $prov): ?>
                            <option value="<?= $prov['supplier_id'] ?>" <?= (isset($_GET['proveedor_id']) && $_GET['proveedor_id'] == $prov['supplier_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($prov['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <!-- Estado -->
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px; color: #333; font-size: 0.9em;">📊 Estado</label>
                <select name="estado" style="width: 100%; padding: 10px; border-radius: 6px; border: 2px solid #ddd; font-size: 0.95em;">
                    <option value="" <?= (!isset($_GET['estado']) || $_GET['estado'] === '') ? 'selected' : '' ?>>-- Selecciona --</option>
                    <option value="activos" <?= (isset($_GET['estado']) && $_GET['estado'] === 'activos') ? 'selected' : '' ?>>✅ Solo Activos</option>
                    <option value="agotados" <?= (isset($_GET['estado']) && $_GET['estado'] === 'agotados') ? 'selected' : '' ?>>🔴 Solo Agotados</option>
                    <option value="todos" <?= (isset($_GET['estado']) && $_GET['estado'] === 'todos') ? 'selected' : '' ?>>📋 Todos</option>
                </select>
            </div>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <a href="index.php?action=listarCostales" style="padding: 10px 24px; background: #6c757d; color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block; font-size: 0.95em;">
                🔄 Limpiar Filtros
            </a>
        </div>
    </form>
</div>
<?php if (!$hayFiltrosAplicados): ?>
    <div class="alert alert-info">Aplica al menos un filtro para mostrar los costales.</div>
<?php elseif (empty($costales)): ?>
    <div class="alert alert-info">No hay costales registrados</div>
<?php else: ?>
    <?php foreach ($costales as $c): ?>
        <?php 
        $esAgotado = ($c['estado'] === 'AGOTADO' || floatval($c['peso_disponible']) <= 0);
        $claseAgotado = $esAgotado ? 'costal-agotado' : '';
        ?>
        <div class="costal-card <?= $claseAgotado ?>">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div style="flex: 1;">
                    <h3 style="margin: 0 0 10px 0;">
                        <?= htmlspecialchars($c['serial'] ?? 'SIN SERIAL') ?>
                        <span class="estado-<?= strtolower($c['estado'] ?? 'DESCONOCIDO') ?>"><?= htmlspecialchars($c['estado'] ?? 'DESCONOCIDO') ?></span>
                        <?php if ($esAgotado): ?>
                            <span class="badge-agotado">⚠️ MATERIAL AGOTADO</span>
                        <?php endif; ?>
                    </h3>
                    <p style="margin: 5px 0; color: #666;">
                        <strong>Descripci&oacute;n:</strong> <?= htmlspecialchars($c['descripcion'] ?? '-') ?><br>
                        <strong>Proveedor:</strong> <?= htmlspecialchars($c['proveedor_nombre'] ?? 'Sin proveedor') ?> | 
                        <strong>Lote:</strong> <?= htmlspecialchars($c['lote_proveedor'] ?? '-') ?><br>
                        <strong>Tipo:</strong> <?= htmlspecialchars(str_replace('_', ' ', $c['tipo_material'])) ?>
                    </p>
                </div>
                <div style="text-align: right;">
                    <div style="background: #2c5f8d; color: white; padding: 15px; border-radius: 8px;">
                        <div style="font-size: 0.9em; opacity: 0.9;">Disponible</div>
                        <div style="font-size: 1.8em; font-weight: bold;"><?= number_format($c['peso_disponible'], 2) ?> kg</div>
                        <div style="font-size: 0.85em; opacity: 0.8;">de <?= number_format($c['peso_inicial'], 2) ?> kg</div>
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Fecha Recepci&oacute;n</div>
                    <div class="info-value"><?= ($c['fecha_recepcion'] ? date('d/m/Y', strtotime($c['fecha_recepcion'])) : '-') ?></div>
                </div>
                <?php if (!empty($c['fecha_vencimiento'])): ?>
                <div class="info-item">
                    <div class="info-label">Vencimiento</div>
                    <div class="info-value"><?= date('d/m/Y', strtotime($c['fecha_vencimiento'])) ?></div>
                </div>
                <?php endif; ?>
                <?php if ($c['ubicacion']): ?>
                <div class="info-item">
                    <div class="info-label">Ubicaci&oacute;n</div>
                    <div class="info-value"><?= htmlspecialchars($c['ubicacion']) ?></div>
                </div>
                <?php endif; ?>
            </div>

            <div style="margin-top: 15px;">
                <a href="index.php?action=particionarCostal&id=<?= $c['bag_id'] ?>" class="btn" title="Particionar serial" style="background: linear-gradient(135deg, #ff7b00, #ff4d00); color: #fff; font-weight: 700; border: 1px solid #ffb36a; box-shadow: 0 3px 8px rgba(255, 77, 0, 0.25);">✂️ Particionar</a>
                <a href="index.php?action=verCostal&id=<?= $c['bag_id'] ?>" class="btn btn-info" title="Ver trazabilidad">👁️ Ver Trazabilidad</a>
                <a href="index.php?action=etiquetaMasterCostal&id=<?= $c['bag_id'] ?>" class="btn btn-success" title="Imprimir etiqueta master" target="_blank">🏷️ Etiqueta Master</a>
                <a href="index.php?action=editarCostal&id=<?= $c['bag_id'] ?>" class="btn" title="Editar">✏️ Editar</a>
                <?php if ($esAgotado): ?>
                    <a href="index.php?action=eliminarCostal&id=<?= $c['bag_id'] ?>" class="btn btn-danger" title="Eliminar costal agotado" onclick="return confirm('¿Eliminar este costal agotado? Esta acción no se puede deshacer.');">🗑️ Eliminar</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('form-filtros-costales');
    if (!form) return;

    var selectoresAuto = form.querySelectorAll('select[name="tipo_material"], select[name="proveedor_id"], select[name="estado"]');
    var inputBusqueda = form.querySelector('input[name="busqueda"]');
    var temporizadorBusqueda = null;

    selectoresAuto.forEach(function (selectEl) {
        selectEl.addEventListener('change', function () {
            form.submit();
        });
    });

    if (inputBusqueda) {
        inputBusqueda.addEventListener('input', function () {
            clearTimeout(temporizadorBusqueda);
            temporizadorBusqueda = setTimeout(function () {
                form.submit();
            }, 450);
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var btnToggleUmbrales = document.getElementById('btn-toggle-umbrales');
    var panelUmbrales = document.getElementById('umbral-panel');
    var formUmbralesMasivo = document.getElementById('form-umbrales-masivo');

    if (btnToggleUmbrales && panelUmbrales) {
        var iniciaAbierto = panelUmbrales.getAttribute('data-open') === '1';
        if (iniciaAbierto) {
            panelUmbrales.classList.add('is-open');
        }

        btnToggleUmbrales.addEventListener('click', function () {
            var abierto = panelUmbrales.classList.toggle('is-open');
            btnToggleUmbrales.textContent = abierto ? '✖️ Cerrar configuración' : '⚙️ Modificar umbrales';
        });
    }

    if (panelUmbrales) {
        var inputsUmbral = panelUmbrales.querySelectorAll('.umbral-item-input');
        var btnResetList = panelUmbrales.querySelectorAll('.js-reset-umbral');

        function updateRowStatus(input) {
            var row = input.closest('.umbral-item');
            if (!row) return;
            var status = row.querySelector('.umbral-row-status');
            if (!status) return;

            var original = parseFloat(input.getAttribute('data-original') || '0');
            var current = parseFloat(input.value || '0');
            var changed = Math.abs(current - original) > 0.0001;

            status.textContent = changed ? 'Cambio pendiente de guardar' : 'Sin cambios';
            status.classList.toggle('changed', changed);
        }

        inputsUmbral.forEach(function (input) {
            input.addEventListener('input', function () {
                updateRowStatus(input);
            });
            updateRowStatus(input);
        });

        btnResetList.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var row = btn.closest('.umbral-item');
                if (!row) return;
                var input = row.querySelector('.umbral-item-input');
                if (!input) return;
                input.value = input.getAttribute('data-original') || input.value;
                updateRowStatus(input);
            });
        });
    }

    if (formUmbralesMasivo) {
        formUmbralesMasivo.addEventListener('submit', function () {
            var btnGuardarTodos = document.getElementById('btn-guardar-todos-umbrales');
            if (btnGuardarTodos) {
                btnGuardarTodos.disabled = true;
                btnGuardarTodos.textContent = '⏳ Guardando cambios...';
            }
        });
    }
});
</script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
