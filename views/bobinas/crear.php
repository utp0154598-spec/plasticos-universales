<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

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

.costal-selector {
    margin: 10px 0;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background: #f8f9fa;
}

.consumo-item {
    display: grid;
    grid-template-columns: 2fr 1fr 100px;
    gap: 10px;
    margin-bottom: 10px;
    align-items: end;
}

.btn-remove {
    background: #dc3545;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
}
</style>

<h1>➕ Registrar Nueva Bobina</h1>

<form method="POST" action="index.php?action=guardarBobina">
    <div class="form-section">
        <h3>📋 Información Básica</h3>
        
        <div class="form-group">
            <label for="codigo_bobina">Código de Bobina:</label>
            <input type="text" id="codigo_bobina" name="codigo_bobina" value="<?= htmlspecialchars($codigo_bobina_sugerido ?? '') ?>" readonly style="background: #e9ecef;">
            <small>Formato: BOB-MXX-AAAAMMDD-XXX (generado automáticamente)</small>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="work_order_id">Orden de Trabajo:</label>
                <select id="work_order_id" name="work_order_id" required>
                    <option value="">-- Seleccionar Orden --</option>
                    <?php foreach ($ordenes as $orden): ?>
                        <option value="<?= $orden['id'] ?>">
                            <?= htmlspecialchars($orden['codigo']) ?> - <?= htmlspecialchars($orden['producto']) ?>
                            (Pendiente: <?= $orden['pendiente'] ?> kg)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="operation_id">Operación:</label>
                <select id="operation_id" name="operation_id" required>
                    <option value="">-- Seleccionar Operación --</option>
                    <?php if (!empty($operaciones)): ?>
                        <?php foreach ($operaciones as $op): ?>
                            <option value="<?= $op['id'] ?? '' ?>">
                                <?= htmlspecialchars($op['work_center'] ?? 'Desconocido') ?> - <?= htmlspecialchars($op['name'] ?? 'Sin nombre') ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">No hay operaciones disponibles</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="machine_id">Máquina:</label>
                <select id="machine_id" name="machine_id">
                    <option value="">-- Seleccionar Máquina --</option>
                    <?php if (!empty($maquinas)): ?>
                        <?php foreach ($maquinas as $m): ?>
                            <option value="<?= $m['machine_id'] ?? '' ?>">
                                <?= htmlspecialchars($m['nombre'] ?? 'Desconocida') ?> - <?= htmlspecialchars($m['centro'] ?? 'Desconocido') ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">No hay máquinas disponibles</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="calidad">Calidad:</label>
                <select id="calidad" name="calidad" required>
                    <option value="A">A - Primera</option>
                    <option value="B">B - Segunda</option>
                    <option value="C">C - Tercera</option>
                    <option value="RECHAZO">Rechazo</option>
                </select>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📏 Especificaciones Técnicas</h3>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
            <div class="form-group">
                <label for="peso_kg">Peso (kg):</label>
                <input type="number" step="0.01" id="peso_kg" name="peso_kg" required>
            </div>

            <div class="form-group">
                <label for="metraje">Metraje (m):</label>
                <input type="number" step="0.01" id="metraje" name="metraje">
            </div>

            <div class="form-group">
                <label for="ancho_mm">Ancho (mm):</label>
                <input type="number" step="0.1" id="ancho_mm" name="ancho_mm">
            </div>

            <div class="form-group">
                <label for="calibre_micras">Calibre (µ):</label>
                <input type="number" step="0.1" id="calibre_micras" name="calibre_micras">
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📦 Consumo de Materia Prima</h3>
        <p style="color: #666;">Registrar los costales de materia prima utilizados para producir esta bobina</p>
        
        <?php if (!empty($costales)): ?>
            <div id="consumos-container">
                <div class="consumo-item">
                    <div class="form-group" style="margin: 0;">
                        <label>Costal de Materia Prima:</label>
                        <select name="consumo_costal_id[]" required>
                            <option value="">-- Seleccionar Costal --</option>
                            <?php foreach ($costales as $c): ?>
                                <option value="<?= $c['bag_id'] ?? $c['id'] ?? '' ?>">
                                    <?= htmlspecialchars($c['serial'] ?? 'Desconocido') ?> 
                                    - <?= htmlspecialchars($c['tipo_material'] ?? 'Desconocido') ?> 
                                    (Disponible: <?= number_format($c['peso_disponible'] ?? 0, 2) ?> kg)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                
                <div class="form-group" style="margin: 0;">
                    <label>Peso Consumido (kg):</label>
                    <input type="number" step="0.01" name="consumo_peso[]" required>
                </div>
                
                <button type="button" class="btn-remove" onclick="removeConsumo(this)">❌</button>
            </div>
        </div>
        
        <button type="button" class="btn" onclick="addConsumo()">➕ Agregar Costal</button>
        <?php else: ?>
            <div style="padding: 15px; background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 4px; color: #856404;">
                ⚠️ No hay costales disponibles. Por favor, registra costales de materia prima primero.
            </div>
        <?php endif; ?>
    </div>

    <div class="form-section">
        <h3>📅 Fecha y Turno</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="fecha_produccion">Fecha de Producción:</label>
                <input type="date" id="fecha_produccion" name="fecha_produccion" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="hora_produccion">Hora de Producción:</label>
                <input type="time" id="hora_produccion" name="hora_produccion" value="<?= date('H:i') ?>" required>
            </div>

            <div class="form-group">
                <label for="turno">Turno:</label>
                <select id="turno" name="turno">
                    <option value="">-- Seleccionar --</option>
                    <option value="MATUTINO">Matutino</option>
                    <option value="VESPERTINO">Vespertino</option>
                    <option value="NOCTURNO">Nocturno</option>
                </select>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📝 Información Adicional</h3>
        
        <div class="form-group">
            <label for="ubicacion">Ubicación de Almacenamiento:</label>
            <input type="text" id="ubicacion" name="ubicacion" placeholder="Ej: Almacén A - Pasillo 3 - Estante 2">
        </div>

        <div class="form-group">
            <label for="observaciones">Observaciones:</label>
            <textarea id="observaciones" name="observaciones" rows="3"></textarea>
        </div>
    </div>

    <div style="margin-top: 20px;">
        <button type="submit" class="btn btn-success">💾 Guardar Bobina</button>
        <a href="index.php?action=listarBobinas" class="btn btn-secondary">❌ Cancelar</a>
    </div>
</form>

<script>
// Template para nuevos consumos
const costalOptions = `
    <option value="">-- Seleccionar Costal --</option>
    <?php if (!empty($costales)): foreach ($costales as $c): ?>
        <option value="<?= $c['bag_id'] ?? $c['id'] ?? '' ?>">
            <?= htmlspecialchars($c['serial'] ?? 'Desconocido') ?> 
            - <?= htmlspecialchars($c['tipo_material'] ?? 'Desconocido') ?> 
            (Disponible: <?= number_format($c['peso_disponible'] ?? 0, 2) ?> kg)
        </option>
    <?php endforeach; endif; ?>
`;

function addConsumo() {
    const container = document.getElementById('consumos-container');
    const newItem = document.createElement('div');
    newItem.className = 'consumo-item';
    newItem.innerHTML = `
        <div class="form-group" style="margin: 0;">
            <label>Costal de Materia Prima:</label>
            <select name="consumo_costal_id[]" required>
                ${costalOptions}
            </select>
        </div>
        
        <div class="form-group" style="margin: 0;">
            <label>Peso Consumido (kg):</label>
            <input type="number" step="0.01" name="consumo_peso[]" required>
        </div>
        
        <button type="button" class="btn-remove" onclick="removeConsumo(this)">❌</button>
    `;
    container.appendChild(newItem);
}

function removeConsumo(button) {
    const container = document.getElementById('consumos-container');
    if (container.children.length > 1) {
        button.closest('.consumo-item').remove();
    } else {
        alert('Debe haber al menos un consumo de materia prima');
    }
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
