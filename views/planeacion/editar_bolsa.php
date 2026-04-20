<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<a href="index.php?action=listarBagCodes" class="btn btn-secondary" style="margin-bottom: 20px; display: inline-block;">← Atrás</a>

<style>
    .contenedor-formulario {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .encabezado-seccion {
        background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
        color: white;
        padding: 15px 20px;
        font-size: 15px;
        font-weight: 600;
        border-bottom: 3px solid #0d47a1;
        margin: 0;
    }
    
    .contenido-formulario {
        padding: 30px;
    }
    
    .fila-formulario {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }
    
    @media (max-width: 768px) {
        .fila-formulario {
            grid-template-columns: 1fr;
        }
    }
    
    .grupo-campo {
        display: flex;
        flex-direction: column;
    }
    
    .grupo-campo label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
        font-size: 13px;
    }
    
    .grupo-campo input,
    .grupo-campo select,
    .grupo-campo textarea {
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: inherit;
        font-size: 14px;
        transition: border-color 0.2s;
    }
    
    .grupo-campo input:focus,
    .grupo-campo select:focus,
    .grupo-campo textarea:focus {
        outline: none;
        border-color: #1e88e5;
        box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.1);
    }
    
    .seccion-especial {
        background: #f8f9fa;
        border-left: 4px solid #1e88e5;
        padding: 20px;
        margin: 25px 0;
        border-radius: 4px;
    }
    
    .seccion-especial h4 {
        margin: 0 0 15px 0;
        color: #1e88e5;
        font-size: 14px;
        font-weight: 600;
    }
    
    .inventario-badge {
        background: #2c5f8d;
        color: white;
        padding: 12px 16px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
    }
    
    .botones-accion {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    
    .btn-limpiar {
        background: #ef5350;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .btn-limpiar:hover {
        background: #e53935;
    }
    
    .btn-guardar {
        background: #43a047;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .btn-guardar:hover {
        background: #388e3c;
    }
</style>

<script>
// Especificaciones estándar por tipo de bolsa
const especificacionesPorTipo = {
    'SENCILLA': { ancho: 20, calibre: 100, espesor: 0.5, aditivos: 'Estándar' },
    'FUENTE': { ancho: 25, calibre: 120, espesor: 0.6, aditivos: 'Refuerzo en base' },
    'ROLLO_PUNTEADO': { ancho: 30, calibre: 80, espesor: 0.4, aditivos: 'Puntos de sello' },
    'TUBULAR': { ancho: 50, calibre: 100, espesor: 0.5, aditivos: 'Sistema tubular' },
    'LAMINA': { ancho: 60, calibre: 150, espesor: 0.7, aditivos: 'Lámina rígida' }
};

function autoCompletarPorTipo() {
    const tipoBolsa = document.querySelector('select[name="tipo_bolsa"]').value;
    
    if (tipoBolsa && especificacionesPorTipo[tipoBolsa]) {
        const especif = especificacionesPorTipo[tipoBolsa];
        
        // Auto-llenar solo si están vacíos
        const anchoInput = document.querySelector('input[name="ancho"]');
        const calibreInput = document.querySelector('input[name="calibre"]');
        const espesorInput = document.querySelector('input[name="espesor"]');
        const aditivosInput = document.querySelector('textarea[name="aditivos"]');
        
        if (anchoInput && !anchoInput.value) anchoInput.value = especif.ancho;
        if (calibreInput && !calibreInput.value) calibreInput.value = especif.calibre;
        if (espesorInput && !espesorInput.value) espesorInput.value = especif.espesor;
        if (aditivosInput && !aditivosInput.value) aditivosInput.value = especif.aditivos;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const tipoSelect = document.querySelector('select[name="tipo_bolsa"]');
    if (tipoSelect) {
        tipoSelect.addEventListener('change', autoCompletarPorTipo);
    }
});
</script>

<?php if (!$bag_code): ?>
    <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 6px; border-left: 4px solid #c62828;">
        <strong>⚠️ Error:</strong> Código de bolsa no encontrado
    </div>
    <a href="index.php?action=listarBagCodes" class="btn btn-secondary" style="margin-top: 20px; display: inline-block;">← Volver</a>
<?php else: ?>
<div class="contenedor-formulario">
    <h2 class="encabezado-seccion">✏️ EDITAR CÓDIGO DE BOLSA</h2>
    
    <div class="contenido-formulario">
        <form method="POST" action="/index.php?action=actualizarBagCode" id="formBolsa">
            <input type="hidden" name="bag_code_id" value="<?= $bag_code['bag_code_id'] ?>">
            
            <!-- Información General -->
            <div class="fila-formulario">
                <div class="grupo-campo">
                    <label>Código *</label>
                    <input type="text" name="codigo" value="<?= htmlspecialchars($bag_code['codigo']) ?>" required>
                </div>
                <div class="grupo-campo">
                    <label>Descripción *</label>
                    <input type="text" name="descripcion" value="<?= htmlspecialchars($bag_code['descripcion']) ?>" required>
                </div>
            </div>

            <div class="fila-formulario">
                <div class="grupo-campo">
                    <label>Tipo de Bolsa</label>
                    <select name="tipo_bolsa">
                        <option value="">-- Selecciona --</option>
                        <option value="SENCILLA" <?= ($bag_code['tipo_bolsa'] ?? '') === 'SENCILLA' ? 'selected' : '' ?>>📄 Sencilla</option>
                        <option value="FUENTE" <?= ($bag_code['tipo_bolsa'] ?? '') === 'FUENTE' ? 'selected' : '' ?>>🔦 Fuelle</option>
                        <option value="ROLLO_PUNTEADO" <?= ($bag_code['tipo_bolsa'] ?? '') === 'ROLLO_PUNTEADO' ? 'selected' : '' ?>>📌 Rollo punteado</option>
                        <option value="TUBULAR" <?= ($bag_code['tipo_bolsa'] ?? '') === 'TUBULAR' ? 'selected' : '' ?>>🔲 Tubular (Bobina)</option>
                        <option value="LAMINA" <?= ($bag_code['tipo_bolsa'] ?? '') === 'LAMINA' ? 'selected' : '' ?>>📰 Lámina (Hoja)</option>
                    </select>
                </div>
                <div class="grupo-campo">
                    <label>Tipo de Material</label>
                    <input type="text" name="tipo_material" value="<?= htmlspecialchars($bag_code['tipo_material'] ?? '') ?>" placeholder="Ej: HDPE, LDPE, LLDPE">
                </div>
            </div>

            <div class="fila-formulario">
                <div class="grupo-campo">
                    <label>Medida</label>
                    <input type="text" name="medida" value="<?= htmlspecialchars($bag_code['medida'] ?? '') ?>">
                </div>
                <div class="grupo-campo">
                    <label>Tipo de Uso</label>
                    <select name="tipo_uso">
                        <option value="">-- Selecciona --</option>
                        <option value="COMERCIAL" <?= ($bag_code['tipo_uso'] ?? '') === 'COMERCIAL' ? 'selected' : '' ?>>🏪 Comercial</option>
                        <option value="ESPECIAL" <?= ($bag_code['tipo_uso'] ?? '') === 'ESPECIAL' ? 'selected' : '' ?>>⭐ Especial</option>
                    </select>
                </div>
            </div>

            <!-- Especificaciones -->
            <h2 class="encabezado-seccion" style="margin: 30px 0 0 0;">📦 ESPECIFICACIONES</h2>

            <!-- Sección Medidas -->
            <div class="seccion-especial">
                <h4>📏 Medidas</h4>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Ancho (cm)</label>
                        <input type="number" name="ancho" value="<?= $bag_code['ancho'] ?? '' ?>" step="0.01">
                    </div>
                    <div class="grupo-campo">
                        <label>Largo (cm)</label>
                        <input type="number" name="largo" value="<?= $bag_code['largo'] ?? '' ?>" step="0.01">
                    </div>
                </div>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Calibre (micras)</label>
                        <input type="number" name="calibre" value="<?= $bag_code['calibre'] ?? '' ?>" step="0.01">
                    </div>
                    <div class="grupo-campo">
                        <label>Espesor (mm)</label>
                        <input type="number" name="espesor" value="<?= $bag_code['espesor'] ?? '' ?>" step="0.01">
                    </div>
                </div>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Fuelle</label>
                        <input type="text" name="fuelle" value="<?= htmlspecialchars($bag_code['fuelle'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Sección Uso y Cantidad -->
            <div class="seccion-especial">
                <h4>📊 Uso y Cantidad</h4>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Peso Total (kg)</label>
                        <input type="number" name="peso_kg" value="<?= $bag_code['peso_kg'] ?? '' ?>" step="0.01">
                    </div>
                    <div class="grupo-campo">
                        <label>Cantidad (piezas)</label>
                        <input type="number" name="cantidad" value="<?= $bag_code['cantidad'] ?? 100 ?>" min="0">
                    </div>
                </div>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Peso Unitario (gramos)</label>
                        <input type="number" name="peso_unitario_g" value="<?= $bag_code['peso_unitario_g'] ?? '' ?>" step="0.01">
                    </div>
                    <div class="grupo-campo">
                        <label>Unidad de Medida</label>
                        <select name="unidad_medida">
                            <option value="PIEZAS" <?= ($bag_code['unidad_medida'] ?? 'PIEZAS') === 'PIEZAS' ? 'selected' : '' ?>>Piezas</option>
                            <option value="KG" <?= ($bag_code['unidad_medida'] ?? '') === 'KG' ? 'selected' : '' ?>>Kilogramos</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Sección Aditivos y Color -->
            <div class="seccion-especial">
                <h4>⚗️ Aditivos y Color</h4>
                <div class="grupo-campo">
                    <label>Contenido de Aditivos</label>
                    <textarea name="aditivos" rows="2"><?= htmlspecialchars($bag_code['aditivos'] ?? '') ?></textarea>
                </div>
                <div class="fila-formulario" style="margin-top: 15px;">
                    <div class="grupo-campo">
                        <label>Porcentaje de Aditivo (%)</label>
                        <input type="number" name="porcentaje_aditivo" value="<?= $bag_code['porcentaje_aditivo'] ?? '' ?>" step="0.01" min="0" max="100">
                    </div>
                    <div class="grupo-campo">
                        <label>Color</label>
                        <input type="text" name="color" value="<?= htmlspecialchars($bag_code['color'] ?? '') ?>">
                    </div>
                </div>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Porcentaje de Color (%)</label>
                        <input type="number" name="porcentaje_color" value="<?= $bag_code['porcentaje_color'] ?? '' ?>" step="0.01" min="0" max="100">
                    </div>
                    <div class="grupo-campo">
                        <label>Tipo de Proceso</label>
                        <select name="tipo_proceso">
                            <option value="EXTRUSION" <?= ($bag_code['tipo_proceso'] ?? 'EXTRUSION') === 'EXTRUSION' ? 'selected' : '' ?>>🏭 Extrusión</option>
                            <option value="SELLADO" <?= ($bag_code['tipo_proceso'] ?? '') === 'SELLADO' ? 'selected' : '' ?>>📎 Sellado</option>
                            <option value="AMBOS" <?= ($bag_code['tipo_proceso'] ?? '') === 'AMBOS' ? 'selected' : '' ?>>🔄 Ambos</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Botones de Acción -->
            <div class="botones-accion">
                <button type="reset" class="btn-limpiar">🗑️ Limpiar</button>
                <button type="submit" class="btn-guardar">💾 Guardar Cambios</button>
            </div>

        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>