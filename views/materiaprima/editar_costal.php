<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main style="max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">

<style>
.form-section {
    background: white;
    padding: 25px;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.form-section h3 {
    margin-top: 0;
    border-bottom: 2px solid #28a745;
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1em;
}

.ajuste-alerta {
    margin-top: 8px;
    padding: 10px 12px;
    border-radius: 6px;
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    color: #856404;
    font-size: 0.92em;
}

.motivo-ajuste-wrap {
    display: none;
    margin-top: 12px;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ffe08a;
    background: #fff8e6;
}

.motivo-ajuste-wrap.visible {
    display: block;
}

.audit-box {
    background: #fff;
    border-radius: 8px;
    padding: 18px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 20px;
}

.audit-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.93em;
}

.audit-table th,
.audit-table td {
    border-bottom: 1px solid #e8edf2;
    padding: 9px 8px;
    text-align: left;
    vertical-align: top;
}

.audit-table th {
    background: #f4f8fb;
    color: #274d73;
}
</style>

<div class="page-header">
    <h1>✏️ Editar Costal de Materia Prima</h1>
    <p>Modificar información del costal, peso, estado y fechas de vencimiento</p>
</div>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div style="margin-bottom:12px; background:#f8d7da; color:#721c24; padding:10px 12px; border-radius:8px; border-left:4px solid #dc3545;">
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div style="margin-bottom:12px; background:#d4edda; color:#155724; padding:10px 12px; border-radius:8px; border-left:4px solid #28a745;">
        <?= htmlspecialchars($_SESSION['flash_success']) ?>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php
    $costalId = (int)($costal['bag_id'] ?? 0);
    $historialAjustes = [];
    foreach (($historialAuditoria ?? []) as $evento) {
        $cambiosEvento = [];
        if (!empty($evento['cambios'])) {
            $decoded = json_decode((string)$evento['cambios'], true);
            if (is_array($decoded)) {
                $cambiosEvento = $decoded;
            }
        }

        $esAjuste = (($evento['tipo_evento'] ?? '') === 'STOCK_ADJUSTMENT')
            || isset($cambiosEvento['motivo_ajuste'])
            || isset($cambiosEvento['motivo_ajuste_cantidad']);

        if ($esAjuste) {
            $historialAjustes[] = [
                'usuario' => $evento['usuario'] ?? 'SISTEMA',
                'fecha_evento' => $evento['fecha_evento'] ?? null,
                'motivo' => $cambiosEvento['motivo_ajuste'] ?? $cambiosEvento['motivo_ajuste_cantidad'] ?? ($evento['descripcion'] ?? 'Sin motivo especificado'),
                'anterior' => $cambiosEvento['peso_disponible_anterior'] ?? null,
                'nuevo' => $cambiosEvento['peso_disponible_nuevo'] ?? $cambiosEvento['peso_disponible'] ?? null,
            ];
        }
    }
?>


<form method="POST" action="index.php?action=actualizarCostal">
    <input type="hidden" name="bag_id" value="<?= $costalId ?>">
    
    <div class="form-section">
        <h3>📋 Informaci&oacute;n B&aacute;sica</h3>
        
        <div class="form-group">
            <label for="serial">Serial:</label>
            <?php $serial = htmlspecialchars($costal['serial'] ?? ''); ?>
            <input type="text" id="serial" name="serial" value="<?= $serial ?>" required readonly style="background: #e9ecef;">
            <small>El c&oacute;digo MASTER no puede modificarse una vez generado</small>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="supplier_id">Proveedor:</label>
                <?php $supplierId = $costal['supplier_id'] ?? ''; ?>
                <select id="supplier_id" name="supplier_id" required>
                    <option value="">-- Seleccionar Proveedor --</option>
                    <?php foreach ($proveedores as $p): ?>
                        <option value="<?= $p['supplier_id'] ?>" <?= $supplierId == $p['supplier_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tipo_material">Tipo de Material:</label>
                <?php $tipoMaterial = $costal['tipo_material'] ?? ''; ?>
                <input type="text" id="tipo_material" name="tipo_material" list="tipos-material-list" value="<?= htmlspecialchars($tipoMaterial) ?>" required style="text-transform: uppercase;">
                <datalist id="tipos-material-list">
                    <?php foreach (($tiposMateriales ?? ['BAJA','LINEAL','ALTA','ADITIVO']) as $tipo): ?>
                        <option value="<?= htmlspecialchars($tipo) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <small>Puedes elegir uno existente o escribir un tipo nuevo.</small>
            </div>
        </div>

        <div class="form-group">
            <label for="numero_lote">N&uacute;mero de Lote:</label>
            <input type="text" id="numero_lote" name="lote_proveedor" value="<?= htmlspecialchars($costal['lote_proveedor'] ?? '') ?>">
        </div>
    </div>

    <div class="form-section">
        <h3>⚖️ Peso y Estado</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="peso_inicial_kg">Peso Inicial (kg):</label>
                <?php $pesoInicial = htmlspecialchars($costal['peso_inicial'] ?? ''); ?>
                <input type="number" step="0.01" min="0" id="peso_inicial_kg" name="peso_inicial" value="<?= $pesoInicial ?>" required>
            </div>

            <div class="form-group">
                <label for="peso_disponible">Cantidad Existente / Peso Disponible (kg):</label>
                <?php $pesoDisponible = number_format((float)($costal['peso_disponible'] ?? 0), 2, '.', ''); ?>
                <input type="number" step="0.01" min="0" id="peso_disponible" name="peso_disponible" value="<?= htmlspecialchars($pesoDisponible) ?>" required data-original="<?= htmlspecialchars($pesoDisponible) ?>">
                <div class="ajuste-alerta">Si cambias esta cantidad, se te pedirá confirmación y el motivo del ajuste.</div>
                <div class="motivo-ajuste-wrap" id="motivo-ajuste-wrap">
                    <label for="motivo_ajuste_cantidad" style="font-weight:700;">Motivo del ajuste de cantidad:</label>
                    <textarea id="motivo_ajuste_cantidad" name="motivo_ajuste_cantidad" rows="2" placeholder="Ejemplo: Se capturó mal el peso al recibir el costal."></textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="estado">Estado:</label>
                <?php 
                    $estado = $costal['estado'] ?? '';
                    $pesoDisp = floatval($costal['peso_disponible'] ?? 0);
                ?>
                <select id="estado" name="estado" required>
                    <option value="DISPONIBLE" <?= ($pesoDisp > 0 && ($estado == 'DISPONIBLE' || $estado == 'EN_USO')) ? 'selected' : '' ?>>Disponible</option>
                    <option value="EN_USO" <?= ($estado == 'EN_USO' && $pesoDisp > 0) ? 'selected' : '' ?>>En Uso</option>
                    <option value="AGOTADO" <?= $pesoDisp <= 0 ? 'selected' : 'disabled' ?>>Agotado <?php if ($pesoDisp <= 0) echo '(automático)'; ?></option>
                    <option value="BLOQUEADO" <?= $estado == 'BLOQUEADO' ? 'selected' : '' ?>>Bloqueado</option>
                </select>
                <small style="color: #666;">
                    <?php if ($pesoDisp <= 0): ?>
                        ⚠️ Estado forzado a AGOTADO (sin peso disponible)
                    <?php else: ?>
                        ℹ️ Se actualizará automáticamente cuando el peso llegue a 0
                    <?php endif; ?>
                </small>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📅 Fechas</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="fecha_recepcion">Fecha de Recepci&oacute;n:</label>
                <?php $fechaRecepcion = htmlspecialchars($costal['fecha_recepcion'] ?? ''); ?>
                <input type="date" id="fecha_recepcion" name="fecha_recepcion" value="<?= $fechaRecepcion ?>" required>
            </div>

            <div class="form-group">
                <label for="fecha_vencimiento">Fecha de Vencimiento:</label>
                <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" value="<?= htmlspecialchars($costal['fecha_vencimiento'] ?? '') ?>">
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📝 Informaci&oacute;n Adicional</h3>
        
        <div class="form-group">
            <label for="ubicacion">Ubicaci&oacute;n de Almacenamiento:</label>
            <input type="text" id="ubicacion" name="ubicacion" value="<?= htmlspecialchars($costal['ubicacion'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="observaciones">Observaciones:</label>
            <textarea id="observaciones" name="observaciones" rows="3"><?= htmlspecialchars($costal['observaciones'] ?? '') ?></textarea>
        </div>
    </div>

    <div style="margin-top: 20px;">
        <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
        <a href="index.php?action=verCostal&id=<?= $costalId ?>" class="btn btn-info">👁️ Ver Trazabilidad</a>
        <a href="index.php?action=listarCostales" class="btn btn-secondary">❌ Cancelar</a>
    </div>
</form>

<div class="audit-box">
    <h3 style="margin-top:0; border-bottom:2px solid #2c5f8d; padding-bottom:8px;">🕓 Historial de Ajustes de Cantidad</h3>
    <?php if (empty($historialAjustes)): ?>
        <div style="padding:10px; border-radius:6px; background:#e9f4ff; color:#1b4f72;">No hay ajustes manuales de cantidad registrados para este costal.</div>
    <?php else: ?>
        <div style="overflow:auto;">
            <table class="audit-table">
                <thead>
                    <tr>
                        <th>Fecha y hora</th>
                        <th>Usuario</th>
                        <th>Cantidad anterior (kg)</th>
                        <th>Cantidad nueva (kg)</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historialAjustes as $row): ?>
                        <tr>
                            <td><?= !empty($row['fecha_evento']) ? date('d/m/Y H:i:s', strtotime($row['fecha_evento'])) : '-' ?></td>
                            <td><?= htmlspecialchars((string)($row['usuario'] ?? 'SISTEMA')) ?></td>
                            <td><?= is_numeric($row['anterior']) ? number_format((float)$row['anterior'], 2) : '-' ?></td>
                            <td><?= is_numeric($row['nuevo']) ? number_format((float)$row['nuevo'], 2) : '-' ?></td>
                            <td><?= htmlspecialchars((string)($row['motivo'] ?? 'Sin motivo')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('form[action="index.php?action=actualizarCostal"]');
    var inputPesoDisponible = document.getElementById('peso_disponible');
    var wrapMotivo = document.getElementById('motivo-ajuste-wrap');
    var inputMotivo = document.getElementById('motivo_ajuste_cantidad');

    if (!form || !inputPesoDisponible) {
        return;
    }

    function hayCambioCantidad() {
        var original = parseFloat(inputPesoDisponible.getAttribute('data-original') || '0');
        var actual = parseFloat(inputPesoDisponible.value || '0');
        if (isNaN(actual)) {
            return false;
        }
        return Math.abs(actual - original) > 0.0001;
    }

    function actualizarEstadoMotivo() {
        var mostrar = hayCambioCantidad();
        if (wrapMotivo) {
            wrapMotivo.classList.toggle('visible', mostrar);
        }
        if (!mostrar && inputMotivo) {
            inputMotivo.value = '';
        }
    }

    inputPesoDisponible.addEventListener('input', actualizarEstadoMotivo);
    actualizarEstadoMotivo();

    form.addEventListener('submit', function (event) {
        if (!hayCambioCantidad()) {
            return;
        }

        var motivo = (inputMotivo ? inputMotivo.value : '').trim();
        if (!motivo) {
            event.preventDefault();
            alert('Debes escribir el motivo del ajuste de cantidad.');
            if (inputMotivo) {
                inputMotivo.focus();
            }
            return;
        }

        var original = parseFloat(inputPesoDisponible.getAttribute('data-original') || '0');
        var actual = parseFloat(inputPesoDisponible.value || '0');
        var mensaje = 'Estas seguro que quieres cambiar la cantidad disponible de '
            + original.toFixed(2) + ' kg a ' + actual.toFixed(2) + ' kg?';
        if (!window.confirm(mensaje)) {
            event.preventDefault();
        }
    });
});
</script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
