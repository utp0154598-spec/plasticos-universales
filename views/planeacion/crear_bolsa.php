<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<main class="page-planeacion">
    <div class="quick-actions">
        <a href="index.php?action=listarBagCodes" class="btn btn-secondary">← Atrás</a>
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
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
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

        .section-block {
            background: linear-gradient(180deg, #fbfdff 0%, #f5f9fd 100%);
            border: 1px solid var(--line);
            border-left: 4px solid #1e88e5;
            padding: 16px;
            margin: 18px 0;
            border-radius: 10px;
        }

        .section-block h4 {
            margin: 0 0 14px 0;
            color: #185f98;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.35px;
        }

        .field-inline {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .field-inline input {
            flex: 1;
            min-width: 0;
        }

        .hint-box {
            margin-top: 8px;
            font-size: 12px;
            color: #51677a;
            font-weight: 600;
        }

        .action-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px dashed var(--line);
        }

        .btn-limpiar,
        .btn-guardar {
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            color: white;
        }

        .btn-limpiar {
            background: #ef5350;
        }

        .btn-limpiar:hover {
            background: #e53935;
            transform: translateY(-1px);
        }

        .btn-guardar {
            background: #43a047;
        }

        .btn-guardar:hover {
            background: #388e3c;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .contenido-formulario {
                padding: 16px;
            }

            .field-inline {
                flex-direction: column;
                align-items: stretch;
            }

            .action-row {
                grid-template-columns: 1fr;
            }

            .action-row .btn-limpiar,
            .action-row .btn-guardar,
            .field-inline .btn {
                width: 100%;
            }
        }
    </style>

    <script>
    const especificacionesPorTipo = {
        'SENCILLA': { ancho: 20, calibre: 100, espesor: 0.5, aditivos: 'Estándar', prefix: 'SEN' },
        'FUENTE': { ancho: 25, calibre: 120, espesor: 0.6, aditivos: 'Refuerzo en base', prefix: 'FUE' },
        'ROLLO_PUNTEADO': { ancho: 30, calibre: 80, espesor: 0.4, aditivos: 'Puntos de sello', prefix: 'RPT' },
        'TUBULAR': { ancho: 50, calibre: 100, espesor: 0.5, aditivos: 'Sistema tubular', prefix: 'TUB' },
        'LAMINA': { ancho: 60, calibre: 150, espesor: 0.7, aditivos: 'Lámina rígida', prefix: 'LAM' }
    };

    function generarCodigoAutomatico(tipoBolsa) {
        if (!tipoBolsa || !especificacionesPorTipo[tipoBolsa]) return '';
        const prefix = especificacionesPorTipo[tipoBolsa].prefix;
        const timestamp = Date.now().toString().slice(-6);
        return `BAG-${prefix}-${timestamp}`;
    }

    function autoCompletarPorTipo() {
        const tipoBolsa = document.querySelector('select[name="tipo_bolsa"]').value;
        if (!tipoBolsa || !especificacionesPorTipo[tipoBolsa]) return;

        const especif = especificacionesPorTipo[tipoBolsa];
        const codigoInput = document.querySelector('input[name="codigo"]');
        const anchoInput = document.querySelector('input[name="ancho"]');
        const largoInput = document.querySelector('input[name="largo"]');
        const calibreInput = document.querySelector('input[name="calibre"]');
        const espesorInput = document.querySelector('input[name="espesor"]');
        const aditivosInput = document.querySelector('textarea[name="aditivos"]');
        const procesoInput = document.querySelector('select[name="tipo_proceso"]');
        const unidadInput = document.querySelector('select[name="unidad_medida"]');

        if (codigoInput) codigoInput.value = generarCodigoAutomatico(tipoBolsa);
        if (anchoInput && !anchoInput.value) anchoInput.value = especif.ancho;
        if (largoInput && !largoInput.value) largoInput.value = 30;
        if (calibreInput && !calibreInput.value) calibreInput.value = especif.calibre;
        if (espesorInput && !espesorInput.value) espesorInput.value = especif.espesor;
        if (aditivosInput && !aditivosInput.value) aditivosInput.value = especif.aditivos;

        if (tipoBolsa === 'SENCILLA' || tipoBolsa === 'ROLLO_PUNTEADO') {
            if (procesoInput) procesoInput.value = 'SELLADO';
            if (unidadInput) unidadInput.value = 'PIEZAS';
        } else {
            if (procesoInput) procesoInput.value = 'EXTRUSION';
            if (unidadInput) unidadInput.value = 'KG';
        }
    }

    function regenerarCodigo() {
        const tipoBolsa = document.querySelector('select[name="tipo_bolsa"]').value;
        if (!tipoBolsa) {
            alert('⚠️ Primero selecciona un tipo de bolsa');
            return;
        }
        const codigoInput = document.querySelector('input[name="codigo"]');
        if (codigoInput) {
            codigoInput.value = generarCodigoAutomatico(tipoBolsa);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const tipoSelect = document.querySelector('select[name="tipo_bolsa"]');
        if (tipoSelect) {
            tipoSelect.addEventListener('change', autoCompletarPorTipo);
        }
    });
    </script>

    <div class="contenedor-formulario">
        <h2 class="encabezado-seccion">➕ CREAR CÓDIGO DE BOLSA</h2>

        <div class="contenido-formulario">
            <div class="hint-box">Completa los datos básicos y ajusta las especificaciones antes de guardar.</div>

            <form method="POST" action="/index.php?action=guardarBagCode" id="formBolsa">
                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Código *</label>
                        <div class="field-inline">
                            <input type="text" name="codigo" placeholder="Selecciona un tipo primero" required>
                            <button type="button" class="btn btn-secondary" onclick="regenerarCodigo()">🔄 Regenerar</button>
                        </div>
                    </div>
                    <div class="grupo-campo">
                        <label>Descripción *</label>
                        <input type="text" name="descripcion" placeholder="Ej: Bolsa transparente 20x30" required>
                    </div>
                </div>

                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Tipo de Bolsa *</label>
                        <select name="tipo_bolsa" required>
                            <option value="">-- Selecciona --</option>
                            <option value="SENCILLA">📄 Sencilla</option>
                            <option value="FUENTE">🔦 Fuente</option>
                            <option value="ROLLO_PUNTEADO">📌 Rollo punteado</option>
                            <option value="TUBULAR">🔲 Tubular (Bobina)</option>
                            <option value="LAMINA">📰 Lámina (Hoja)</option>
                        </select>
                    </div>
                    <div class="grupo-campo">
                        <label>Tipo de Material</label>
                        <input type="text" name="tipo_material" placeholder="Ej: Polietileno, Polipropileno">
                    </div>
                </div>

                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Medida</label>
                        <input type="text" name="medida" placeholder="Ej: 20x30 cm">
                    </div>
                    <div class="grupo-campo">
                        <label>Tipo de Uso</label>
                        <select name="tipo_uso">
                            <option value="">-- Selecciona --</option>
                            <option value="COMERCIAL">🏪 Comercial</option>
                            <option value="ESPECIAL">⭐ Especial</option>
                        </select>
                    </div>
                </div>

                <div class="fila-formulario">
                    <div class="grupo-campo">
                        <label>Tipo de Proceso</label>
                        <select name="tipo_proceso">
                            <option value="EXTRUSION" selected>🏭 Extrusión</option>
                            <option value="SELLADO">📎 Sellado</option>
                            <option value="AMBOS">🔄 Ambos</option>
                        </select>
                    </div>
                    <div class="grupo-campo">
                        <label>Unidad de Medida</label>
                        <select name="unidad_medida">
                            <option value="PIEZAS" selected>Piezas</option>
                            <option value="KG">Kilogramos</option>
                        </select>
                    </div>
                </div>

                <h2 class="encabezado-seccion" style="margin: 30px 0 0 0;">📦 ESPECIFICACIONES</h2>

                <div class="section-block">
                    <h4>📏 Medidas</h4>
                    <div class="fila-formulario">
                        <div class="grupo-campo">
                            <label>Ancho (cm)</label>
                            <input type="number" name="ancho" placeholder="Ej: 20" step="0.01">
                        </div>
                        <div class="grupo-campo">
                            <label>Largo (cm)</label>
                            <input type="number" name="largo" placeholder="Ej: 30" step="0.01">
                        </div>
                    </div>
                    <div class="fila-formulario">
                        <div class="grupo-campo">
                            <label>Calibre (micras)</label>
                            <input type="number" name="calibre" placeholder="Ej: 100" step="0.01">
                        </div>
                        <div class="grupo-campo">
                            <label>Espesor (mm)</label>
                            <input type="number" name="espesor" placeholder="Ej: 0.5" step="0.01">
                        </div>
                    </div>
                    <div class="fila-formulario">
                        <div class="grupo-campo">
                            <label>Fuelle</label>
                            <input type="text" name="fuelle" placeholder="Ej: Fuelle sin costura">
                        </div>
                        <div class="grupo-campo">
                            <label>Peso Unitario (g)</label>
                            <input type="number" name="peso_unitario_g" placeholder="0" step="0.1" min="0">
                        </div>
                    </div>
                </div>

                <div class="section-block">
                    <h4>🏭 Uso y Cantidad</h4>
                    <div class="fila-formulario">
                        <div class="grupo-campo">
                            <label>Peso Total (kg)</label>
                            <input type="number" name="peso_kg" placeholder="0" step="0.1" min="0">
                        </div>
                        <div class="grupo-campo">
                            <label>Cantidad (piezas)</label>
                            <input type="number" name="cantidad" placeholder="100" min="0">
                        </div>
                    </div>
                </div>

                <div class="section-block">
                    <h4>⚗️ Aditivos y Color</h4>
                    <div class="grupo-campo">
                        <label>Descripción de Aditivos</label>
                        <textarea name="aditivos" placeholder="Ej: Antistático, Refuerzo PP..." rows="2"></textarea>
                    </div>
                    <div class="fila-formulario" style="margin-top: 15px;">
                        <div class="grupo-campo">
                            <label>Porcentaje de Aditivo (%)</label>
                            <input type="number" name="porcentaje_aditivo" placeholder="0" step="0.1" min="0" max="100">
                        </div>
                        <div class="grupo-campo">
                            <label>Color</label>
                            <input type="text" name="color" placeholder="Ej: Transparente, Azul">
                        </div>
                    </div>
                    <div class="fila-formulario">
                        <div class="grupo-campo">
                            <label>Porcentaje de Color (%)</label>
                            <input type="number" name="porcentaje_color" placeholder="0" step="0.1" min="0" max="100">
                        </div>
                    </div>
                </div>

                <div class="action-row">
                    <button type="reset" class="btn-limpiar">🗑️ Limpiar</button>
                    <button type="submit" class="btn-guardar">💾 Guardar</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
