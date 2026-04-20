<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/headerProduccion.php';
?>

<main class="page-planeacion">

<div class="quick-actions">
    <a href="/dashboard" class="btn btn-secondary">← Atrás</a>
</div>

<style>
    .page-planeacion {
        --primary: #1f5d8f;
        --primary-dark: #123a5a;
        --surface: #ffffff;
        --line: #d6e2ee;
        --text: #1d2a35;
        width: min(1380px, calc(100% - 24px));
        margin: 2rem auto;
        padding: 0;
        box-sizing: border-box;
    }

    .page-planeacion,
    .page-planeacion * {
        box-sizing: border-box;
    }

    .quick-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 14px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: linear-gradient(125deg, #f8fbff 0%, #eef5fb 100%);
    }

    .quick-actions .btn {
        border-radius: 8px;
        font-weight: 600;
    }

    .contenedor-formulario {
        background: var(--surface);
        border-radius: 14px;
        border: 1px solid var(--line);
        box-shadow: 0 16px 34px rgba(16, 44, 72, 0.09);
        overflow: hidden;
    }
    
    .encabezado-seccion {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 14px 20px;
        font-size: 14px;
        letter-spacing: 0.3px;
        font-weight: 700;
        border-bottom: 2px solid rgba(255,255,255,0.2);
        margin: 0;
    }
    
    .contenido-formulario {
        padding: 26px;
        background:
            radial-gradient(1100px 380px at 120% -20%, rgba(30,136,229,0.09), transparent 55%),
            var(--surface);
    }
    
    .fila-formulario {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }
    
    @media (max-width: 1024px) {
        .fila-formulario {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .fila-formulario {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    
    .grupo-campo {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .grupo-campo-unidad {
        grid-column: 1 / -1;
        background: linear-gradient(135deg, #f4f9ff 0%, #eef6ff 100%);
        border: 1px solid #c9def2;
        border-left: 5px solid #1e88e5;
        border-radius: 10px;
        padding: 14px;
    }

    .cantidad-unidad-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        width: 100%;
    }

    .cantidad-unidad-wrap #cantidadInput {
        flex: 1 1 260px;
        min-width: 160px;
    }

    .cantidad-unidad-wrap #unidadSelect {
        flex: 0 1 150px;
        min-width: 120px;
    }

    .unidad-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 82px;
        min-width: 82px;
        height: 42px;
        border-radius: 999px;
        font-weight: 800;
        letter-spacing: 0.5px;
        border: 1px solid #b9d4ec;
        background: #ffffff;
        color: #1b5788;
    }

    #unidadSelect:disabled {
        background: #eaf3fb;
        color: #1d4f78;
        border-color: #b8d2e8;
        font-weight: 700;
        opacity: 1;
    }

    .unidad-help {
        margin-top: 8px;
        font-size: 12px;
        color: #51677a;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .contenido-formulario {
            padding: 16px;
        }

        .cantidad-unidad-wrap {
            flex-direction: column;
            align-items: stretch;
        }

        .cantidad-unidad-wrap #cantidadInput,
        .cantidad-unidad-wrap #unidadSelect,
        .unidad-badge {
            width: 100%;
            flex: 1 1 auto;
        }
    }
    
    .grupo-campo label {
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--text);
        font-size: 12px;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }
    
    .grupo-campo input,
    .grupo-campo select,
    .grupo-campo textarea {
        padding: 12px;
        border: 1px solid var(--line);
        border-radius: 6px;
        font-family: inherit;
        font-size: 14px;
        color: var(--text);
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s, transform 0.15s;
    }
    
    .grupo-campo input:focus,
    .grupo-campo select:focus,
    .grupo-campo textarea:focus {
        outline: none;
        border-color: #2a78b8;
        box-shadow: 0 0 0 4px rgba(42, 120, 184, 0.14);
        transform: translateY(-1px);
    }
    
    .seccion-especial {
        background: linear-gradient(180deg, #fbfdff 0%, #f5f9fd 100%);
        border: 1px solid var(--line);
        border-left: 4px solid #1e88e5;
        padding: 16px;
        margin: 18px 0;
        border-radius: 10px;
    }
    
    .seccion-especial h4 {
        margin: 0 0 15px 0;
        color: #185f98;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.35px;
    }
    
    .grupo-especial-contenido {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }
    
    @media (max-width: 768px) {
        .grupo-especial-contenido {
            grid-template-columns: 1fr;
        }
    }
    
    .grupo-especial-contenido .grupo-campo textarea {
        grid-column: 1 / -1;
    }
    
    .contenido-formulario > .grupo-campo:not(.seccion-especial) {
        margin-bottom: 16px;
    }
    
    .botones-accion {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px dashed var(--line);
    }
    
    .btn-limpiar {
        background: #ef5350;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s;
    }
    
    .btn-limpiar:hover {
        background: #e53935;
        transform: translateY(-1px);
    }
    
    .btn-guardar {
        background: #43a047;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.15s;
    }
    
    .btn-guardar:hover {
        background: #388e3c;
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .botones-accion {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="contenedor-formulario">
    <h2 class="encabezado-seccion">📋 EDITAR PLANEACIÓN</h2>
    
    <div class="contenido-formulario">
        <form method="POST" action="index.php?action=actualizarPlaneacion" id="formPlaneacion">
            <input type="hidden" name="work_order_id" value="<?= htmlspecialchars($orden['work_order_id']) ?>">
            
            <!-- Información General -->
            <div class="fila-formulario">
                <div class="grupo-campo">
                    <label>Cliente</label>
                    <select name="customer_id">
                        <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['customer_id'] ?>" <?= ($orden['customer_id'] == $c['customer_id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grupo-campo">
                    <label>Código de Bolsa</label>
                    <select name="bag_code_id" id="bagCodeSelect" onchange="cargarDetallesBolsa()">
                        <option value="">-- Ninguna --</option>
                        <?php foreach ($bags as $b): ?>
                            <?php
                            $tipoMap = [
                                'SENCILLA' => 'Sencilla',
                                'FUENTE' => 'Fuente',
                                'ROLLO_PUNTEADO' => 'Rollo punteado',
                                'TUBULAR' => 'Tubular',
                                'LAMINA' => 'Lamina'
                            ];
                            $tipo = $b['tipo_bolsa'] ?? '';
                            $tipoLabel = $tipoMap[$tipo] ?? '';
                            if ($tipoLabel === '') {
                                $descInfer = strtolower($b['descripcion'] ?? '');
                                $descInfer = strtr($descInfer, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n']);
                                if (strpos($descInfer, 'punteado') !== false) {
                                    $tipoLabel = 'Rollo punteado';
                                } elseif (strpos($descInfer, 'tubular') !== false || strpos($descInfer, 'bobina') !== false) {
                                    $tipoLabel = 'Tubular';
                                } elseif (strpos($descInfer, 'lamina') !== false || strpos($descInfer, 'hoja') !== false) {
                                    $tipoLabel = 'Lamina';
                                } elseif (strpos($descInfer, 'fuente') !== false) {
                                    $tipoLabel = 'Fuente';
                                } elseif (strpos($descInfer, 'sencilla') !== false) {
                                    $tipoLabel = 'Sencilla';
                                } else {
                                    $tipoLabel = 'Sin tipo';
                                }
                            }
                            $desc = $b['descripcion'] ?? '';
                            $label = $tipoLabel . ' - ' . $b['codigo'];
                            if (!empty($desc)) {
                                $label .= ' - ' . $desc;
                            }
                            ?>
                            <option value="<?= $b['bag_code_id'] ?>" 
                                    data-codigo="<?= htmlspecialchars($b['codigo']) ?>"
                                    data-tipo-bolsa="<?= htmlspecialchars($b['tipo_bolsa'] ?? '') ?>"
                                    data-medida="<?= htmlspecialchars($b['medida'] ?? '') ?>"
                                    data-ancho="<?= $b['ancho'] ?? '' ?>"
                                    data-largo="<?= $b['largo'] ?? '' ?>"
                                    data-calibre="<?= $b['calibre'] ?? '' ?>"
                                    data-espesor="<?= $b['espesor'] ?? '' ?>"
                                    data-fuelle="<?= htmlspecialchars($b['fuelle'] ?? '') ?>"
                                    data-aditivos="<?= htmlspecialchars($b['aditivos'] ?? '') ?>"
                                    data-tipo-proceso="<?= $b['tipo_proceso'] ?>"
                                    data-tipo-material="<?= htmlspecialchars($b['tipo_material'] ?? '') ?>"
                                    data-tipo-uso="<?= htmlspecialchars($b['tipo_uso'] ?? '') ?>"
                                    data-peso-kg="<?= $b['peso_kg'] ?? '' ?>"
                                    data-peso-unitario-g="<?= $b['peso_unitario_g'] ?? '' ?>"
                                    data-porcentaje-aditivo="<?= $b['porcentaje_aditivo'] ?? '' ?>"
                                    data-color="<?= htmlspecialchars($b['color'] ?? '') ?>"
                                    data-porcentaje-color="<?= $b['porcentaje_color'] ?? '' ?>"
                                    <?= ($orden['bag_code_id'] == $b['bag_code_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grupo-campo">
                    <label>Código del Pedido</label>
                    <input type="text" name="codigo" value="<?= htmlspecialchars($orden['codigo'] ?? '') ?>" readonly style="background: #f0f0f0; cursor: not-allowed;">
                </div>
            </div>

            <div class="fila-formulario">
                <div class="grupo-campo">
                    <label>Fecha de Producción</label>
                    <input type="date" name="fecha_produccion" value="<?= htmlspecialchars($orden['fecha_produccion'] ?? '') ?>" min="<?= date('Y-m-d') ?>">
                </div>
                <div class="grupo-campo">
                    <label>Fecha de Entrega</label>
                    <input type="date" name="fecha_entrega" value="<?= htmlspecialchars($orden['fecha_entrega'] ?? '') ?>" min="<?= date('Y-m-d') ?>">
                </div>
                <div class="grupo-campo grupo-campo-unidad">
                    <label>Cantidad Planeada</label>
                    <div class="cantidad-unidad-wrap">
                        <input type="number" id="cantidadInput" name="cantidad_planeada" value="<?= htmlspecialchars($orden['cantidad_planeada'] ?? 0) ?>" min="1" step="0.01" required>
                        <select name="unidad_medida" id="unidadSelect">
                            <option value="KG" <?= strtoupper((string)($orden['unidad_medida'] ?? '')) === 'KG' ? 'selected' : '' ?>>Kg</option>
                            <option value="PIEZAS" <?= strtoupper((string)($orden['unidad_medida'] ?? 'PIEZAS')) === 'PIEZAS' ? 'selected' : '' ?>>Piezas</option>
                        </select>
                        <span id="unidadVistaBadge" class="unidad-badge"><?= strtoupper((string)($orden['unidad_medida'] ?? 'PIEZAS')) ?></span>
                    </div>
                    <small class="unidad-help">
                        <input type="checkbox" id="unidadAutoProceso" style="margin-right:6px;"> Ajustar unidad automática por proceso
                    </small>
                </div>
            </div>

            <!-- Especificaciones -->
            <h2 class="encabezado-seccion" style="margin: 30px 0 0 0;">📦 ESPECIFICACIONES</h2>

            <!-- Sección Detalles del Producto -->
            <div class="seccion-especial">
                <h4>📏 Detalles del Producto</h4>
                <div class="grupo-especial-contenido">
                    <div class="grupo-campo">
                        <label>Tipo de Bolsa</label>
                        <input type="text" id="tipoBolsaField" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Medida</label>
                        <input type="text" name="medida" id="medidaField" value="<?= htmlspecialchars($orden['medida'] ?? '') ?>">
                    </div>
                    <div class="grupo-campo">
                        <label>Material</label>
                        <input type="text" id="tipoMaterialField" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Tipo de Uso</label>
                        <input type="text" id="tipoUsoField" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                </div>
            </div>

            <!-- Sección Tipo de Proceso -->
            <div class="seccion-especial" style="border-left: 4px solid #1e88e5; background: #e3f2fd;">
                <h4>🏭 Tipo de Proceso <small style="color: #666; font-weight: normal;">(Selecciona si será solo extrusión, solo sellado o ambos)</small></h4>
                <div class="grupo-campo">
                    <label>Proceso para esta orden *</label>
                    <select name="tipo_proceso" id="tipoProcesoField" required style="border: 2px solid #1e88e5; padding: 12px; font-size: 14px;">
                        <option value="">-- Selecciona el tipo de proceso --</option>
                        <option value="EXTRUSION" <?= ($orden['tipo_proceso'] ?? '') === 'EXTRUSION' ? 'selected' : '' ?>>🏭 Extrusión</option>
                        <option value="SELLADO" <?= ($orden['tipo_proceso'] ?? '') === 'SELLADO' ? 'selected' : '' ?>>📎 Sellado</option>
                        <option value="AMBOS" <?= ($orden['tipo_proceso'] ?? '') === 'AMBOS' ? 'selected' : '' ?>>🔄 Ambos (Extrusión + Sellado)</option>
                    </select>
                    <small style="color: #666; display: block; margin-top: 5px;">💡 Puedes cambiar el proceso según las necesidades de esta orden específica</small>
                </div>
            </div>

            <!-- Sección Dimensiones -->
            <div class="seccion-especial">
                <h4>📏 Dimensiones</h4>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Ancho (cm)</label>
                        <input type="number" id="especif_ancho" name="especif_ancho" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Ancho (pulg)</label>
                        <input type="number" id="especif_ancho_pulg" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Largo (cm)</label>
                        <input type="number" id="especif_largo" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Largo (pulg)</label>
                        <input type="number" id="especif_largo_pulg" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Calibre (micras)</label>
                        <input type="number" id="especif_calibre" name="especif_calibre" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Espesor (mm)</label>
                        <input type="number" id="especif_espesor" name="especif_espesor" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Fuelle</label>
                        <input type="text" id="especif_fuelle" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                </div>
            </div>

            <!-- Sección Peso -->
            <div class="seccion-especial">
                <h4>⚖️ Peso del Producto</h4>
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Peso Total (kg)</label>
                        <input type="number" id="especif_peso_kg" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Peso Unitario (g)</label>
                        <input type="number" id="especif_peso_unitario_g" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                </div>
            </div>

            <!-- Sección Aditivos y Color -->
            <div class="seccion-especial">
                <h4>⚗️ Aditivos y Color</h4>
                <div class="grupo-campo">
                    <label>Contenido de Aditivos</label>
                    <textarea name="aditivos" id="aditivos" rows="2"><?= htmlspecialchars($orden['aditivos'] ?? '') ?></textarea>
                </div>
                <div class="fila-formulario" style="margin-top: 15px;">
                    <div class="grupo-campo">
                        <label>Porcentaje de Aditivo (%)</label>
                        <input type="number" id="especif_porcentaje_aditivo" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Color</label>
                        <input type="text" id="especif_color" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                    <div class="grupo-campo">
                        <label>Porcentaje de Color (%)</label>
                        <input type="number" id="especif_porcentaje_color" step="0.01" readonly style="background: #f0f0f0; cursor: not-allowed;">
                    </div>
                </div>
            </div>

            <!-- Sección Prioridad -->
            <div class="seccion-especial">
                <h4>⚡ Prioridad</h4>
                <div class="grupo-campo">
                    <label>Nivel de Prioridad</label>
                    <select name="prioridad">
                        <option value="1" <?= ($orden['prioridad'] == 1) ? 'selected' : '' ?>>🔴 P1 - Alta</option>
                        <option value="2" <?= ($orden['prioridad'] == 2) ? 'selected' : '' ?>>🟡 P2 - Media</option>
                        <option value="3" <?= ($orden['prioridad'] == 3) ? 'selected' : '' ?>>🟢 P3 - Baja</option>
                    </select>
                </div>
            </div>

            <!-- Sección Máquinas -->
            <div class="seccion-especial">
                <h4>⚙️ Asignar Máquinas</h4>

                <div id="extrusionContainer" style="display: none; margin-bottom: 20px;">
                    <div class="grupo-campo">
                        <label>🏭 Máquina Extrusión</label>
                        <select name="machine_extrusion_id" id="extrusionSelect">
                            <option value="">-- Ninguna --</option>
                            <?php
                            $extrusoras = array_filter($machines, function($m) {
                                return strpos(strtolower($m['nombre']), 'extrusora') !== false || strpos(strtolower($m['nombre']), 'extrusión') !== false;
                            });
                            foreach ($extrusoras as $m): ?>
                                <option value="<?= $m['machine_id'] ?>" <?= (($orden['machine_extrusion_id'] ?? '') == $m['machine_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['nombre'] ?? $m['machine_nombre'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div id="selladoContainer" style="display: none;">
                    <div class="grupo-campo">
                        <label>📎 Máquina Sellado</label>
                        <select name="machine_sellado_id" id="selladoSelect">
                            <option value="">-- Ninguna --</option>
                            <?php
                            $selladoras = array_filter($machines, function($m) {
                                return strpos(strtolower($m['nombre']), 'selladora') !== false || strpos(strtolower($m['nombre']), 'sellado') !== false;
                            });
                            foreach ($selladoras as $m): ?>
                                <option value="<?= $m['machine_id'] ?>" <?= (($orden['machine_sellado_id'] ?? '') == $m['machine_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['nombre'] ?? $m['machine_nombre'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Sección Observaciones -->
            <div class="seccion-especial">
                <h4>📝 Observaciones</h4>
                <div class="grupo-campo">
                    <label>Notas Especiales</label>
                    <textarea name="observaciones"><?= htmlspecialchars($orden['observaciones'] ?? '') ?></textarea>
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

<script>
function normalizarNumero(valor) {
    if (valor === null || valor === undefined) return '';
    const limpio = String(valor).trim().replace(',', '.');
    if (limpio === '') return '';
    const num = parseFloat(limpio);
    return Number.isNaN(num) ? '' : num.toString();
}

function obtenerDimensionesDesdeMedida(medida) {
    if (!medida) return { ancho: '', largo: '' };
    const texto = String(medida).toLowerCase().replace(',', '.');
    const match = texto.match(/(\d+(?:\.\d+)?)\s*[x×]\s*(\d+(?:\.\d+)?)/);
    if (!match) return { ancho: '', largo: '' };
    return { ancho: match[1], largo: match[2] };
}

function cmAPulgadas(valorCm) {
    const normalizado = normalizarNumero(valorCm);
    if (normalizado === '') return '';
    const cm = parseFloat(normalizado);
    if (Number.isNaN(cm)) return '';
    return (cm / 2.54).toFixed(2);
}

function setFieldValue(id, value) {
    const el = document.getElementById(id);
    if (el) {
        el.value = value ?? '';
    }
}

function mostrarMaquinas() {
    const tipo = document.getElementById('tipoProcesoField')?.value;
    const extrusionContainer = document.getElementById('extrusionContainer');
    const selladoContainer = document.getElementById('selladoContainer');
    if (!extrusionContainer || !selladoContainer) return;

    if (!tipo) {
        extrusionContainer.style.display = 'none';
        selladoContainer.style.display = 'none';
        return;
    }

    extrusionContainer.style.display = (tipo === 'EXTRUSION' || tipo === 'AMBOS') ? 'block' : 'none';
    selladoContainer.style.display = (tipo === 'SELLADO' || tipo === 'AMBOS') ? 'block' : 'none';
}

function actualizarUnidadPorProceso() {
    const autoUnidad = document.getElementById('unidadAutoProceso');
    const unidadSelect = document.getElementById('unidadSelect');
    const tipoProceso = (document.getElementById('tipoProcesoField')?.value || '').toUpperCase();

    if (!unidadSelect) return;

    if (autoUnidad && autoUnidad.checked) {
        if (tipoProceso === 'SELLADO') {
            unidadSelect.value = 'PIEZAS';
        } else if (tipoProceso === 'EXTRUSION' || tipoProceso === 'AMBOS') {
            unidadSelect.value = 'KG';
        }
        unidadSelect.setAttribute('disabled', 'disabled');
    } else {
        unidadSelect.removeAttribute('disabled');
    }

    actualizarBadgeUnidad();
}

function actualizarBadgeUnidad() {
    const unidadSelect = document.getElementById('unidadSelect');
    const badge = document.getElementById('unidadVistaBadge');
    if (!unidadSelect || !badge) return;
    badge.textContent = (unidadSelect.value || 'PIEZAS').toUpperCase();
}

function cargarDetallesBolsa() {
    const select = document.getElementById('bagCodeSelect');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        // Auto-rellenar campos básicos del producto
        setFieldValue('tipoBolsaField', option.dataset.tipoBolsa || '');
        const medida = option.dataset.medida || '';
        setFieldValue('medidaField', medida);
        setFieldValue('tipoMaterialField', option.dataset.tipoMaterial || '');
        setFieldValue('tipoUsoField', option.dataset.tipoUso || '');
        
        // No sobrescribir el tipo de proceso en edición (ya tiene valor guardado)
        // Solo sugerir si está vacío
        const tipoProcesoField = document.getElementById('tipoProcesoField');
        const tipoProcesoSugerido = option.dataset.tipoProceso || '';
        if (tipoProcesoSugerido && !tipoProcesoField.value) {
            setFieldValue('tipoProcesoField', tipoProcesoSugerido);
        }
        
        // Auto-rellenar dimensiones
        const fallback = obtenerDimensionesDesdeMedida(medida);
        const anchoCm = normalizarNumero(option.dataset.ancho) || fallback.ancho;
        const largoCm = normalizarNumero(option.dataset.largo) || fallback.largo;
        setFieldValue('especif_ancho', anchoCm);
        setFieldValue('especif_largo', largoCm);
        setFieldValue('especif_ancho_pulg', cmAPulgadas(anchoCm));
        setFieldValue('especif_largo_pulg', cmAPulgadas(largoCm));
        setFieldValue('especif_calibre', option.dataset.calibre || '');
        setFieldValue('especif_espesor', option.dataset.espesor || '');
        setFieldValue('especif_fuelle', option.dataset.fuelle || '');
        
        // Auto-rellenar peso
        setFieldValue('especif_peso_kg', option.dataset.pesoKg || '');
        setFieldValue('especif_peso_unitario_g', option.dataset.pesoUnitarioG || '');
        
        // Auto-rellenar aditivos y color
        setFieldValue('aditivos', option.dataset.aditivos || '');
        setFieldValue('especif_porcentaje_aditivo', option.dataset.porcentajeAditivo || '');
        setFieldValue('especif_color', option.dataset.color || '');
        setFieldValue('especif_porcentaje_color', option.dataset.porcentajeColor || '');

        mostrarMaquinas();
    } else {
        // Limpiar campos
        setFieldValue('tipoBolsaField', '');
        setFieldValue('medidaField', '');
        setFieldValue('tipoMaterialField', '');
        setFieldValue('tipoUsoField', '');
        setFieldValue('tipoProcesoField', '');
        setFieldValue('especif_ancho', '');
        setFieldValue('especif_largo', '');
        setFieldValue('especif_ancho_pulg', '');
        setFieldValue('especif_largo_pulg', '');
        setFieldValue('especif_calibre', '');
        setFieldValue('especif_espesor', '');
        setFieldValue('especif_fuelle', '');
        setFieldValue('especif_peso_kg', '');
        setFieldValue('especif_peso_unitario_g', '');
        setFieldValue('aditivos', '');
        setFieldValue('especif_porcentaje_aditivo', '');
        setFieldValue('especif_color', '');
        setFieldValue('especif_porcentaje_color', '');

        mostrarMaquinas();
    }
}

// Al cargar la página, verificar si ya hay una bolsa seleccionada
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('bagCodeSelect');
    if (select && select.value) {
        cargarDetallesBolsa();
    }

    const tipoProcesoField = document.getElementById('tipoProcesoField');
    if (tipoProcesoField) {
        tipoProcesoField.addEventListener('change', function() {
            mostrarMaquinas();
            actualizarUnidadPorProceso();
        });
    }

    const autoUnidad = document.getElementById('unidadAutoProceso');
    if (autoUnidad) {
        autoUnidad.addEventListener('change', actualizarUnidadPorProceso);
    }

    const unidadSelect = document.getElementById('unidadSelect');
    if (unidadSelect) {
        unidadSelect.addEventListener('change', actualizarBadgeUnidad);
    }

    mostrarMaquinas();
    actualizarBadgeUnidad();

    const form = document.getElementById('formPlaneacion');
    if (form) {
        form.addEventListener('submit', function() {
            const unidadSelect = document.getElementById('unidadSelect');
            if (unidadSelect && unidadSelect.hasAttribute('disabled')) {
                unidadSelect.removeAttribute('disabled');
            }
        });
    }
});
</script>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>