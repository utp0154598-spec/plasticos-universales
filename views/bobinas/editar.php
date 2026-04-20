<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>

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
</style>

<h1>✏️ Editar Bobina</h1>

<form method="POST" action="index.php?action=actualizarBobina">
    <?php $bobinaId = htmlspecialchars($bobina['bobina_id'] ?? ''); ?>
    <input type="hidden" name="bobina_id" value="<?= $bobinaId ?>">
    
    <div class="form-section">
        <h3>📋 Información Básica</h3>
        
        <div class="form-group">
            <label for="codigo_bobina">Código de Bobina:</label>
            <?php $codigoBobina = htmlspecialchars($bobina['codigo_bobina'] ?? ''); ?>
            <input type="text" id="codigo_bobina" name="codigo_bobina" value="<?= $codigoBobina ?>" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="estado">Estado:</label>
                <?php $estado = $bobina['estado'] ?? ''; ?>
                <select id="estado" name="estado" required>
                    <option value="DISPONIBLE" <?= $estado == 'DISPONIBLE' ? 'selected' : '' ?>>Disponible</option>
                    <option value="ASIGNADA" <?= $estado == 'ASIGNADA' ? 'selected' : '' ?>>Asignada</option>
                    <option value="EN_USO" <?= $estado == 'EN_USO' ? 'selected' : '' ?>>En Uso</option>
                    <option value="CONSUMIDA" <?= $estado == 'CONSUMIDA' ? 'selected' : '' ?>>Consumida</option>
                    <option value="DEFECTUOSA" <?= $estado == 'DEFECTUOSA' ? 'selected' : '' ?>>Defectuosa</option>
                </select>
            </div>

            <div class="form-group">
                <label for="calidad">Calidad:</label>
                <?php $calidad = $bobina['calidad'] ?? ''; ?>
                <select id="calidad" name="calidad" required>
                    <option value="A" <?= $calidad == 'A' ? 'selected' : '' ?>>A - Primera</option>
                    <option value="B" <?= $calidad == 'B' ? 'selected' : '' ?>>B - Segunda</option>
                    <option value="C" <?= $calidad == 'C' ? 'selected' : '' ?>>C - Tercera</option>
                    <option value="RECHAZO" <?= $calidad == 'RECHAZO' ? 'selected' : '' ?>>Rechazo</option>
                </select>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📏 Especificaciones Técnicas</h3>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
            <div class="form-group">
                <label for="peso_kg">Peso (kg):</label>
                <?php $pesoKg = htmlspecialchars($bobina['peso_kg'] ?? ''); ?>
                <input type="number" step="0.01" id="peso_kg" name="peso_kg" value="<?= $pesoKg ?>" required>
            </div>

            <div class="form-group">
                <label for="metraje">Metraje (m):</label>
                <?php $metraje = htmlspecialchars($bobina['metraje'] ?? ''); ?>
                <input type="number" step="0.01" id="metraje" name="metraje" value="<?= $metraje ?>">
            </div>

            <div class="form-group">
                <label for="ancho_mm">Ancho (mm):</label>
                <?php $anchoMm = htmlspecialchars($bobina['ancho_mm'] ?? ''); ?>
                <input type="number" step="0.1" id="ancho_mm" name="ancho_mm" value="<?= $anchoMm ?>">
            </div>

            <div class="form-group">
                <label for="calibre_micras">Calibre (µ):</label>
                <?php $calibreMicras = htmlspecialchars($bobina['calibre_micras'] ?? ''); ?>
                <input type="number" step="0.1" id="calibre_micras" name="calibre_micras" value="<?= $calibreMicras ?>">
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📅 Fecha y Turno</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label for="fecha_produccion">Fecha de Producción:</label>
                <?php $fechaProduccion = htmlspecialchars($bobina['fecha_produccion'] ?? ''); ?>
                <input type="date" id="fecha_produccion" name="fecha_produccion" value="<?= $fechaProduccion ?>" required>
            </div>

            <div class="form-group">
                <label for="hora_produccion">Hora de Producción:</label>
                <?php $horaProduccion = htmlspecialchars($bobina['hora_produccion'] ?? ''); ?>
                <input type="time" id="hora_produccion" name="hora_produccion" value="<?= $horaProduccion ?>" required>
            </div>

            <div class="form-group">
                <label for="turno">Turno:</label>
                <?php $turno = $bobina['turno'] ?? ''; ?>
                <select id="turno" name="turno">
                    <option value="">-- Seleccionar --</option>
                    <option value="MATUTINO" <?= $turno == 'MATUTINO' ? 'selected' : '' ?>>Matutino</option>
                    <option value="VESPERTINO" <?= $turno == 'VESPERTINO' ? 'selected' : '' ?>>Vespertino</option>
                    <option value="NOCTURNO" <?= $turno == 'NOCTURNO' ? 'selected' : '' ?>>Nocturno</option>
                </select>
            </div>
        </div>
    </div>

    <div class="form-section">
        <h3>📝 Información Adicional</h3>
        
        <div class="form-group">
            <label for="ubicacion">Ubicación de Almacenamiento:</label>
            <input type="text" id="ubicacion" name="ubicacion" value="<?= htmlspecialchars($bobina['ubicacion'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="observaciones">Observaciones:</label>
            <textarea id="observaciones" name="observaciones" rows="3"><?= htmlspecialchars($bobina['observaciones'] ?? '') ?></textarea>
        </div>
    </div>

    <div style="margin-top: 20px;">
        <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
        <a href="index.php?action=verBobina&id=<?= $bobinaId ?>" class="btn btn-info">👁️ Ver Trazabilidad</a>
        <a href="index.php?action=listarBobinas" class="btn btn-secondary">❌ Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
