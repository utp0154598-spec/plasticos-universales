(function () {
    var panelData = [];
    var costalesDisponibles = [];
    var bobinasDisponibles = [];
    try {
        var panelJsonEl = document.getElementById('panel-data-json');
        var costalesJsonEl = document.getElementById('costales-json');
        var bobinasJsonEl = document.getElementById('bobinas-json');
        panelData = panelJsonEl ? JSON.parse(panelJsonEl.textContent || '[]') : [];
        costalesDisponibles = costalesJsonEl ? JSON.parse(costalesJsonEl.textContent || '[]') : [];
        bobinasDisponibles = bobinasJsonEl ? JSON.parse(bobinasJsonEl.textContent || '[]') : [];
    } catch (e) {
        return;
    }

    var panelDataArr = Array.isArray(panelData) ? panelData : Object.values(panelData || {});
    var maquinasActuales = [];

    function htmlEscape(text) {
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
    }

    function limpiarEtiquetaTipo(tipo) {
        var t = String(tipo || '').trim();
        if (!t) return '';

        // Evita mostrar fragmentos de serial en la etiqueta del tipo.
        t = t
            .replace(/\bSERIAL[-_\s]?\d+\b/gi, '')
            .replace(/\bSER[-_\s]?\d+\b/gi, '')
            .replace(/\bID[-_\s]?\d+\b/gi, '')
            .replace(/\s{2,}/g, ' ')
            .trim();

        return t;
    }

    function etiquetaTipoCorta(tipo, maxLen) {
        var limpio = limpiarEtiquetaTipo(tipo);
        var limite = (typeof maxLen === 'number' && maxLen > 6) ? maxLen : 18;
        if (limpio.length <= limite) return limpio;
        return limpio.slice(0, limite - 1).trim() + '...';
    }

    function normalizarTipoMaterial(tipo) {
        var t = limpiarEtiquetaTipo(tipo).toUpperCase();
        t = t
            .replace(/Á/g, 'A')
            .replace(/É/g, 'E')
            .replace(/Í/g, 'I')
            .replace(/Ó/g, 'O')
            .replace(/Ú/g, 'U');

        if (t === 'OTRO' || t === 'OTROS') return '';

        if (t.indexOf('BAJA') !== -1 || t.indexOf('LDPE') !== -1) return 'BAJA';
        if (t.indexOf('LINEAL') !== -1 || t.indexOf('LLDPE') !== -1) return 'LINEAL';
        if (t.indexOf('ALTA') !== -1 || t.indexOf('HDPE') !== -1) return 'ALTA';
        if (t.indexOf('ADIT') !== -1 || t.indexOf('MASTER') !== -1 || t.indexOf('COLOR') !== -1) return 'ADITIVO';

        return t;
    }

    function parsePesoDisponible(valor) {
        var txt = String(valor == null ? '' : valor).trim().replace(',', '.');
        var n = parseFloat(txt);
        return isNaN(n) ? 0 : n;
    }

    function parseKgInput(valor) {
        var txt = String(valor == null ? '' : valor).trim().replace(',', '.');
        var n = parseFloat(txt);
        return isNaN(n) ? 0 : n;
    }

    function inferirTipoCostal(costal) {
        var tipo = normalizarTipoMaterial(costal.tipo_material);
        if (tipo) return tipo;
        var texto = String(costal.descripcion || '');
        return normalizarTipoMaterial(texto);
    }

    function actualizarResaltadoSerialSelect(selectEl) {
        if (!selectEl) return;

        var tieneSeleccion = !!String(selectEl.value || '').trim();
        var row = selectEl.closest('.mezcla-row');

        if (tieneSeleccion) {
            selectEl.style.border = '2px solid #1e7e34';
            selectEl.style.backgroundColor = '#f0fff4';
            selectEl.style.fontWeight = '700';
            selectEl.style.color = '#1b5e20';
            if (row) {
                row.style.background = '#e8f5e9';
                row.style.border = '1px solid #81c784';
                row.style.boxShadow = 'inset 0 0 0 1px rgba(30, 126, 52, 0.12)';
            }
        } else {
            selectEl.style.border = '1px solid #ddd';
            selectEl.style.backgroundColor = '#fff';
            selectEl.style.fontWeight = '400';
            selectEl.style.color = '#333';
            if (row) {
                row.style.background = row.classList.contains('mezcla-extra-row') ? '#fff7df' : '#fff';
                row.style.border = row.classList.contains('mezcla-extra-row') ? '1px dashed #f0cf7d' : 'none';
                row.style.boxShadow = 'none';
            }
        }
    }

    function aplicarResaltadoSeriales(scopeEl) {
        var scope = scopeEl || document;
        var selects = scope.querySelectorAll('select[name="mezcla_bag[]"], select[name="bag_id"]');
        Array.prototype.forEach.call(selects, function (selectEl) {
            actualizarResaltadoSerialSelect(selectEl);
        });
    }

    function esTipoMezclaReconocido(tipo) {
        return tipo === 'BAJA' || tipo === 'LINEAL' || tipo === 'ALTA' || tipo === 'ADITIVO';
    }

    function obtenerTiposMezclaDisponibles() {
        var tiposSet = new Set();
        costalesDisponibles.forEach(function (costal) {
            if (parsePesoDisponible(costal.peso_disponible) <= 0) return;
            var tipo = inferirTipoCostal(costal);
            if (tipo) tiposSet.add(tipo);
        });

        var tipos = Array.from(tiposSet);
        if (!tipos.length) {
            return ['BAJA', 'LINEAL', 'ALTA', 'ADITIVO'];
        }

        var ordenPreferido = ['BAJA', 'LINEAL', 'ALTA', 'ADITIVO'];
        tipos.sort(function (a, b) {
            var ia = ordenPreferido.indexOf(a);
            var ib = ordenPreferido.indexOf(b);
            if (ia !== -1 && ib !== -1) return ia - ib;
            if (ia !== -1) return -1;
            if (ib !== -1) return 1;
            return String(a).localeCompare(String(b));
        });

        return tipos;
    }

    function getActionUrl(action) {
        var url = new URL(window.location.href);
        url.search = '';
        url.hash = '';
        url.searchParams.set('action', action);
        return url.toString();
    }

    function getAnalisisUrl(machineId) {
        var url = new URL(getActionUrl('analisisEstados'));
        url.searchParams.set('id', String(machineId));
        return url.toString();
    }

    function getNuevaOrdenMantenimientoUrl(machineId, machineName) {
        var url = new URL(window.location.href);
        url.search = '';
        url.hash = '';
        url.searchParams.set('controller', 'Mantenimiento');
        url.searchParams.set('action', 'nueva_orden');
        url.searchParams.set('machine_id', String(machineId));
        if (machineName) {
            url.searchParams.set('equipo', String(machineName));
        }
        url.searchParams.set('abrir', '1');
        return url.toString();
    }

    function parseFechaEntrega(fechaStr) {
        if (!fechaStr) return null;
        var txt = String(fechaStr).trim();
        if (!txt) return null;
        var datePart = txt.split(' ')[0];
        var d = new Date(datePart + 'T00:00:00');
        return isNaN(d.getTime()) ? null : d;
    }

    function formatFechaEntrega(fechaStr) {
        var d = parseFechaEntrega(fechaStr);
        if (!d) return 'Sin fecha';
        var dd = String(d.getDate()).padStart(2, '0');
        var mm = String(d.getMonth() + 1).padStart(2, '0');
        var yy = d.getFullYear();
        return dd + '/' + mm + '/' + yy;
    }

    function limpiarOrden() {
        var container = document.getElementById('orden-contenedor');
        if (container) {
            container.innerHTML = '<p class="sin-maquina-seleccionada">Selecciona una máquina para ver la orden</p>';
        }
    }

    function limpiarStatus() {
        var container = document.getElementById('status-contenedor');
        if (container) {
            container.innerHTML = '<p class="sin-maquina-seleccionada">Selecciona una máquina para ver su estado</p>';
        }
    }

    function renderMaquinas(maquinas) {
        var selector = document.getElementById('selector-maquina');
        var mensaje = document.getElementById('maquina-mensaje');

        if (!selector) {
            return;
        }

        selector.innerHTML = '<option value="">-- Selecciona una máquina --</option>';
        maquinasActuales = Array.isArray(maquinas) ? maquinas : [];

        if (maquinasActuales.length === 0) {
            if (mensaje) {
                mensaje.textContent = 'No hay máquinas disponibles';
            }
            return;
        }

        maquinasActuales.forEach(function (maquina) {
            var option = document.createElement('option');
            option.value = maquina.machine_id;
            option.textContent = maquina.nombre;
            selector.appendChild(option);
        });

        if (mensaje) {
            mensaje.textContent = '';
        }

        // Mantener panel vacío al entrar: sin máquina seleccionada automáticamente.
        selector.value = '';
    }

    function mostrarOrden(maquina) {
        var container = document.getElementById('orden-contenedor');
        if (!container) {
            return;
        }

        container.innerHTML = '';

        if (!maquina) {
            container.innerHTML = '<div class="sin-maquina-seleccionada">Selecciona una máquina para ver la orden</div>';
            return;
        }

        // Crear HTML completo con filtros y lista (INCLUSO si no hay órdenes)
        var filtrosHtml = '' +
            '<div id="orden-filtros-panel" style="background: #f8f9fa; padding: 12px; border-radius: 8px; margin-bottom: 12px; border-left: 3px solid #2c5f8d;">' +
            '  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px;">' +
            '    <div>' +
            '      <label style="display: block; font-size: 0.8em; font-weight: bold; color: #666; margin-bottom: 4px;">Prioridad</label>' +
            '      <select id="filtro-prioridad" style="width: 100%; padding: 6px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.85em;">' +
            '        <option value="">-- Todas --</option>' +
            '        <option value="1">🔴 P1 (Alta)</option>' +
            '        <option value="2">🟡 P2 (Media)</option>' +
            '        <option value="3">🟢 P3 (Baja)</option>' +
            '      </select>' +
            '    </div>' +
            '    <div>' +
            '      <label style="display: block; font-size: 0.8em; font-weight: bold; color: #666; margin-bottom: 4px;">Buscar Orden</label>' +
            '      <input type="text" id="filtro-orden" placeholder="Código..." style="width: 100%; padding: 6px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.85em;">' +
            '    </div>' +
            '  </div>' +
            '</div>';

        // Si no hay órdenes, mostrar mensaje pero CON los filtros
        if (!maquina.ordenes_disponibles || maquina.ordenes_disponibles.length === 0) {
            container.innerHTML = '' +
                filtrosHtml +
                '<div class="ordered-lista" style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; border-radius: 6px;">' +
                '  <div class="sin-maquina-seleccionada" style="padding: 20px; text-align: center; color: #999;">✓ Sin órdenes pendientes para este centro</div>' +
                '</div>';
            
            // Agregar event listeners para filtros (aunque no haya órdenes)
            var filtroProioridad = container.querySelector('#filtro-prioridad');
            var filtroOrden = container.querySelector('#filtro-orden');
            if (filtroProioridad) {
                filtroProioridad.addEventListener('change', function() {});
            }
            if (filtroOrden) {
                filtroOrden.addEventListener('input', function() {});
            }
            return;
        }

        var ordenesOrdenadas = (maquina.ordenes_disponibles || []).slice().sort(function (a, b) {
            var da = parseFechaEntrega(a.fecha_entrega);
            var db = parseFechaEntrega(b.fecha_entrega);

            if (da && db && da.getTime() !== db.getTime()) {
                return da.getTime() - db.getTime();
            }
            if (da && !db) return -1;
            if (!da && db) return 1;

            var pa = parseInt(a.prioridad || '999', 10);
            var pb = parseInt(b.prioridad || '999', 10);
            if (pa !== pb) return pa - pb;

            var sa = parseInt(a.secuencia || '999', 10);
            var sb = parseInt(b.secuencia || '999', 10);
            return sa - sb;
        });

        // Crear lista de órdenes con atributos de filtro
        var ordenesHtml = '';
        ordenesOrdenadas.forEach(function (orden) {
            var prioridadText = orden.prioridad === '1' ? 'P1' : (orden.prioridad === '2' ? 'P2' : 'P3');
            var prioridadColor = orden.prioridad === '1' ? '#dc3545' : (orden.prioridad === '2' ? '#ffc107' : '#28a745');
            var urgenteRaw = String(orden.enviado_directo || '').trim().toLowerCase();
            var esUrgente = orden.enviado_directo === true || orden.enviado_directo === 1 || urgenteRaw === '1' || urgenteRaw === 'true' || urgenteRaw === 'si' || urgenteRaw === 'sí';
            var claseUrgente = esUrgente ? ' urgente' : '';
            var urgenteBadge = esUrgente ? '<div class="urgente-badge">⚡ URGENTE</div>' : '';
            var medidaTxt = String(orden.medida || '').trim();
            var clienteTxt = String(orden.cliente_nombre || 'N/A');
            var entregaTxt = formatFechaEntrega(orden.fecha_entrega);
            var bagCodigoTxt = String(orden.bag_codigo || 'N/A');
            ordenesHtml += '' +
                '<div class="orden-item' + claseUrgente + '" data-orden=\'' + JSON.stringify(orden) + '\' data-prioridad="' + orden.prioridad + '" data-codigo="' + (orden.orden || '').toLowerCase() + '">' +
                urgenteBadge +
                '  <div class="orden-item-header">' +
                '    <div class="orden-header-left">' +
                '      <span class="orden-codigo">Orden: ' + htmlEscape(orden.orden) + '</span>' +
                '    </div>' +
                '    <span class="orden-prioridad" style="background: ' + prioridadColor + '; color: white; padding: 2px 8px; border-radius: 3px; font-size: 0.75em; font-weight: bold;">' + prioridadText + '</span>' +
                '  </div>' +
                '  <div class="orden-item-sub">' + htmlEscape(orden.producto || 'N/A') + '</div>' +
                '  <div class="orden-item-meta">' +
                '    <span class="orden-meta-pill"><span class="meta-label">Cliente:</span> ' + htmlEscape(clienteTxt) + '</span>' +
                '    <span class="orden-meta-pill"><span class="meta-label">Medida:</span> ' + htmlEscape(medidaTxt || 'N/A') + '</span>' +
                '    <span class="orden-meta-pill"><span class="meta-label">Entrega:</span> ' + htmlEscape(entregaTxt) + '</span>' +
                '    <span class="orden-meta-pill"><span class="meta-label">Código bolsa:</span> ' + htmlEscape(bagCodigoTxt) + '</span>' +
                '    <span class="orden-meta-pill"><span class="meta-label">Pendiente:</span> ' + htmlEscape(String(orden.pendiente)) + '</span>' +
                '  </div>' +
                '  <div class="orden-item-desc">' + htmlEscape(orden.descripcion || 'Sin descripción') + '</div>' +
                '</div>';
        });

        // Establecer el HTML completo en una sola operación
        container.innerHTML = '' +
            filtrosHtml +
            '<div class="ordenes-lista" style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; border-radius: 6px;">' + 
            ordenesHtml +
            '</div>' +
            '<div id="detalles-orden-contenedor"></div>';

        function aplicarFiltros() {
            var prioridadFiltro = document.getElementById('filtro-prioridad').value;
            var ordenFiltro = (document.getElementById('filtro-orden').value || '').toLowerCase();
            
            var items = container.querySelectorAll('.orden-item');
            var visibles = 0;

            Array.prototype.forEach.call(items, function(item) {
                var prioridad = item.getAttribute('data-prioridad');
                var codigo = item.getAttribute('data-codigo');
                
                var cumplePrioridad = !prioridadFiltro || prioridad === prioridadFiltro;
                var cumpleOrden = !ordenFiltro || codigo.indexOf(ordenFiltro) !== -1;
                
                if (cumplePrioridad && cumpleOrden) {
                    item.style.display = 'block';
                    visibles++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Mostrar u ocultar mensaje de sin resultados
            var detalles = document.getElementById('detalles-orden-contenedor');
            if (visibles === 0 && detalles) {
                detalles.innerHTML = '<div style="text-align: center; padding: 20px; color: #999; background: #f8f9fa; border-radius: 6px; margin-top: 10px;">Sin resultados con estos filtros</div>';
            } else if (detalles) {
                detalles.innerHTML = '';
            }
        }

        // Agregar event listeners para filtros
        var filtroProioridad = container.querySelector('#filtro-prioridad');
        var filtroOrden = container.querySelector('#filtro-orden');
        
        if (filtroProioridad) {
            filtroProioridad.addEventListener('change', aplicarFiltros);
        }
        if (filtroOrden) {
            filtroOrden.addEventListener('input', aplicarFiltros);
        }

        // Agregar event listeners a las órdenes para seleccionar
        Array.prototype.forEach.call(container.querySelectorAll('.orden-item'), function (item) {
            item.addEventListener('click', function () {
                var todosItems = container.querySelectorAll('.orden-item');
                var filtrosPanel = container.querySelector('#orden-filtros-panel');
                Array.prototype.forEach.call(todosItems, function (i) {
                    i.classList.remove('selected');
                });

                // Solo seleccionar si está visible
                if (item.style.display !== 'none') {
                    item.classList.add('selected');

                    // Mostrar únicamente la orden seleccionada.
                    Array.prototype.forEach.call(todosItems, function (i) {
                        i.style.display = (i === item) ? 'block' : 'none';
                    });

                    if (filtrosPanel) {
                        filtrosPanel.style.display = 'none';
                    }

                    var ordenData = JSON.parse(item.getAttribute('data-orden'));
                    mostrarDetallesOrden(ordenData, maquina);

                    var volverBtn = document.getElementById('btn-volver-ordenes');
                    if (volverBtn) {
                        volverBtn.addEventListener('click', function () {
                            Array.prototype.forEach.call(todosItems, function (i) {
                                i.classList.remove('selected');
                                i.style.display = 'block';
                            });

                            if (filtrosPanel) {
                                filtrosPanel.style.display = 'block';
                            }

                            aplicarFiltros();

                            var detalles = document.getElementById('detalles-orden-contenedor');
                            if (detalles) {
                                detalles.innerHTML = '';
                            }
                        });
                    }
                }
            });
        });
    }

    function mostrarDetallesOrden(orden, maquina) {
        var container = document.getElementById('detalles-orden-contenedor');
        if (!container) return;

        var nombreOperacion = String(orden.nombre_operacion || '').toUpperCase();
        var esOperacionExtrusion = (orden.tipo_proceso === 'EXTRUSION') ||
            (nombreOperacion.indexOf('EXTRU') !== -1) ||
            (nombreOperacion.indexOf('BOBINA') !== -1);
        var esOperacionSellado = (orden.tipo_proceso === 'SELLADO') ||
            (nombreOperacion.indexOf('SELLAD') !== -1);
        var tipoProcesoOperacion = esOperacionExtrusion ? 'EXTRUSION' : (esOperacionSellado ? 'SELLADO' : (orden.tipo_proceso || 'EXTRUSION'));
        var unidadPlaneacion = String(orden.unidad_medida || '').trim().toUpperCase();
        if (unidadPlaneacion !== 'PIEZAS') {
            unidadPlaneacion = 'KG';
        }
        var pesoUnitarioG = parseKgInput(orden.peso_unitario_g);
        var factorPiezaKg = pesoUnitarioG > 0 ? (pesoUnitarioG / 1000) : 0.05;

        // Función para generar opciones de costales filtrados por tipo de material
        function generarCostalesHtmlPorTipo(tipoMaterial) {
            var tipoObjetivo = normalizarTipoMaterial(tipoMaterial);
            var costalesConStock = costalesDisponibles.filter(function(costal) {
                return parsePesoDisponible(costal.peso_disponible) > 0;
            });

            var coincidentesTipo = costalesConStock.filter(function(costal) {
                var tipoCostal = inferirTipoCostal(costal);
                return tipoCostal === tipoObjetivo;
            });

            // Fallback: si no hay coincidencias exactas por tipo, mostrar no clasificados para evitar lista vacia.
            var noClasificados = costalesConStock.filter(function(costal) {
                var tipoCostal = inferirTipoCostal(costal);
                return !esTipoMezclaReconocido(tipoCostal);
            });

            var listaFinal = coincidentesTipo.length > 0 ? coincidentesTipo : noClasificados;
            var usaFallback = coincidentesTipo.length === 0 && noClasificados.length > 0;

            var opciones = listaFinal
                .map(function (costal) {
                    var disponibleNum = parsePesoDisponible(costal.peso_disponible);
                    var agotado = disponibleNum <= 0;
                    var critico = disponibleNum > 0 && disponibleNum < 50;
                    var bajo = disponibleNum >= 50 && disponibleNum < 100;
                    var disabled = agotado ? ' disabled' : '';
                    var tipo = costal.tipo_material ? ' - ' + htmlEscape(costal.tipo_material) : '';
                    var desc = costal.descripcion ? ' / ' + htmlEscape(costal.descripcion) : '';
                    var estado = agotado ? ' [AGOTADO]' : '';
                    var alerta = critico ? ' [CRITICO]' : (bajo ? ' [STOCK BAJO]' : '');
                    var fallbackTag = usaFallback ? ' [SIN TIPO]' : '';
                    return '<option value="' + costal.bag_id + '"' + disabled + '>' +
                        htmlEscape(costal.serial) + tipo + desc + ' (' + disponibleNum.toFixed(2) + ' kg)' +
                        estado + alerta + fallbackTag +
                        '</option>';
                }).join('');

            if (!opciones) {
                return '<option value="" disabled>Sin costales de tipo ' + htmlEscape(tipoObjetivo) + '</option>';
            }

            return opciones;
        }

        // Lista completa de costales (para procesos que no sean EXTRUSION)
        var costalesHtml = costalesDisponibles.map(function (costal) {
            var disponibleNum = parsePesoDisponible(costal.peso_disponible);
            var agotado = disponibleNum <= 0;
            var critico = disponibleNum > 0 && disponibleNum < 50;
            var bajo = disponibleNum >= 50 && disponibleNum < 100;
            var disabled = agotado ? ' disabled' : '';
            var tipo = costal.tipo_material ? ' - ' + htmlEscape(costal.tipo_material) : '';
            var desc = costal.descripcion ? ' / ' + htmlEscape(costal.descripcion) : '';
            var estado = agotado ? ' [AGOTADO]' : '';
            var alerta = critico ? ' [CRITICO]' : (bajo ? ' [STOCK BAJO]' : '');
            return '<option value="' + costal.bag_id + '"' + disabled + '>' +
                htmlEscape(costal.serial) + tipo + desc + ' (' + disponibleNum.toFixed(2) + ' kg)' +
                estado + alerta +
                '</option>';
        }).join('');

        // Diferentes interfaces según el tipo de proceso
        var materialInputHtml = '';
        var sinBobinasSellado = false; // Flag para detectar si no hay bobinas en SELLADO
        
        if (esOperacionExtrusion) {
            // EXTRUSIÓN: Mezcla de materiales como tabla dinámica
            var tiposMezcla = obtenerTiposMezclaDisponibles();

            materialInputHtml = '' +
                '<div style="margin-bottom: 12px; padding: 12px; background: #fffdf5; border-radius: 10px; border: 1px solid #f3d694;">' +
                '  <h5 style="margin: 0 0 8px 0; color: #856404; font-size: 0.9em;">📋 Mezcla de Materiales</h5>' +
                '  <div style="font-size: 0.75em; color: #856404; margin-bottom: 8px;">Captura los kg por serial. El porcentaje se calcula automaticamente.</div>' +
                '  <div style="display:grid; grid-template-columns:minmax(0, 1fr) minmax(0, 1fr) 76px 86px 30px; gap:6px; margin-bottom:6px; font-size:0.72em; font-weight:700; color:#666;">' +
                '    <div>Tipo</div><div>Serial</div><div>Kg</div><div>% calc.</div><div></div>' +
                '  </div>' +
                '  <div id="mezcla-container" style="display: grid; gap: 8px;">' +
                '  </div>' +
                '  <div style="margin-top: 8px; display:flex; gap:8px; align-items:center; flex-wrap:wrap;">' +
                '    <button type="button" id="btn-agregar-material" style="padding: 6px 10px; border: 1px solid #c28a06; background: #fff4cf; color: #7a5a00; border-radius: 6px; font-size: 0.8em; font-weight: 700; cursor: pointer;">+ Agregar fila</button>' +
                '    <span style="font-size: 0.72em; color:#7a5a00;">Selecciona el tipo y luego el serial de ese tipo.</span>' +
                '  </div>' +
                '  <div id="porcentaje-total" style="margin-top: 8px; padding: 6px; background: white; border-radius: 4px; text-align: center; font-weight: bold; font-size: 0.85em;"></div>' +
                '</div>';
        } else if (esOperacionSellado) {
            // SELLADO: Selector de bobinas filtradas por medida
            var medidaOrden = orden.medida || '';
            var bobinasFiltradas = bobinasDisponibles.filter(function(bobina) {
                // Filtrar solo las bobinas que coincidan con la medida de la orden
                // Si la orden no tiene medida específica, mostrar todas
                return !medidaOrden || bobina.medida === medidaOrden;
            });
            
            var bobinasHtml = '';
            var mensajeAlerta = '';
            
            if (bobinasFiltradas.length === 0) {
                // No hay bobinas disponibles de esta medida
                sinBobinasSellado = true; // Activar el flag
                mensajeAlerta = '' +
                    '<div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 6px; padding: 10px; margin-bottom: 8px; color: #856404;">' +
                    '  <div style="font-weight: bold; font-size: 0.9em; margin-bottom: 4px;">⚠️ SIN BOBINAS DISPONIBLES</div>' +
                    '  <div style="font-size: 0.8em;">No hay bobinas disponibles de la medida <strong>' + htmlEscape(medidaOrden || 'requerida') + '</strong>.</div>' +
                    '  <div style="font-size: 0.75em; margin-top: 4px; opacity: 0.9;">Por favor, genera nuevas bobinas en EXTRUSIÓN o verifica el inventario.</div>' +
                    '</div>';
            } else {
                bobinasHtml = bobinasFiltradas.map(function (bobina) {
                    var medida = bobina.medida ? ' - ' + htmlEscape(bobina.medida) : '';
                    var ancho = bobina.ancho_mm ? ' / Ancho: ' + bobina.ancho_mm + 'mm' : '';
                    var calibre = bobina.calibre_micras ? ' / Calibre: ' + bobina.calibre_micras + 'µ' : '';
                    var pesoDisp = parseFloat(bobina.peso_kg || 0).toFixed(2);
                    return '<option value="' + bobina.bobina_id + '">' +
                        htmlEscape(bobina.codigo_bobina) + medida + ancho + calibre + ' (Disp: ' + pesoDisp + ' kg)' +
                        '</option>';
                }).join('');
            }
            
            var mensajeFiltro = medidaOrden ? 
                '<div style="font-size: 0.75em; color: #0066cc; margin-bottom: 4px;">📏 Filtrado por medida: ' + htmlEscape(medidaOrden) + '</div>' : 
                '';
            
            var unidad = esOperacionExtrusion ? 'KG' : unidadPlaneacion;
            var mensajeConsumo = unidad === 'KG' ?
                '<div style="font-size: 0.70em; color: #666; margin-top: 2px; font-style: italic;">💡 Consumo 1:1 (1 kg producido = 1 kg consumido de bobina)</div>' :
                '<div style="font-size: 0.70em; color: #666; margin-top: 2px; font-style: italic;">💡 Se consumirá ' + factorPiezaKg.toFixed(3) + ' kg por pieza (' + (factorPiezaKg * 1000).toFixed(0) + 'g), segun peso de bolsa configurado.</div>';
            
            materialInputHtml = '' +
                '<div style="margin-bottom: 8px;">' +
                mensajeAlerta +
                '  <label style="display: block; font-weight: bold; color: #333; margin-bottom: 4px; font-size: 0.85em;">Bobina:</label>' +
                mensajeFiltro +
                '  <select name="bobina_id" style="width: 100%; padding: 6px; border: 2px solid ' + (bobinasFiltradas.length === 0 ? '#dc3545' : '#ddd') + '; border-radius: 6px; font-size: 0.9em; background-color: ' + (bobinasFiltradas.length === 0 ? '#f8d7da' : 'white') + ';" ' + (bobinasFiltradas.length === 0 ? 'disabled' : 'required') + '>' +
                '    <option value="">' + (bobinasFiltradas.length === 0 ? '❌ No hay bobinas disponibles' : '-- Seleccionar Bobina --') + '</option>' +
                bobinasHtml +
                '  </select>' +
                mensajeConsumo +
                '</div>';
        } else {
            // Otros procesos: Selector simple de costal
            materialInputHtml = '' +
                '<div style="margin-bottom: 8px;">' +
                '  <label style="display: block; font-weight: bold; color: #333; margin-bottom: 4px; font-size: 0.85em;">Costal:</label>' +
                '  <select name="bag_id" style="width: 100%; padding: 6px; border: 2px solid #ddd; border-radius: 6px; font-size: 0.9em;">' +
                '    <option value="">-- Ninguno --</option>' +
                costalesHtml +
                '  </select>' +
                '</div>';
        }

        container.innerHTML = '' +
            '<div class="orden-form" style="max-height: 450px; overflow-y: auto;">' +
            '  <button type="button" id="btn-volver-ordenes" style="margin-bottom: 12px; padding: 8px 12px; border: 1px solid #2c5f8d; background: #edf4ff; color: #2c5f8d; border-radius: 7px; font-size: 0.82em; font-weight: 700; cursor: pointer;">← Ver mas ordenes</button>' +
            '  <div style="padding: 10px; background: #f8f9ff; border-radius: 6px; margin-bottom: 10px; border-left: 3px solid #2c5f8d;">' +
            '    <div style="font-size: 0.85em; color: #666; margin-bottom: 3px;">Pendiente:</div>' +
            '    <div style="font-size: 1.1em; font-weight: bold; color: #2c5f8d;">' + orden.pendiente + ' ' + (esOperacionExtrusion ? 'kg' : (unidadPlaneacion === 'PIEZAS' ? 'piezas' : 'kg')) + '</div>' +
            '  </div>' +
            (orden.descripcion && orden.descripcion.trim() && orden.descripcion !== 'Sin descripción' ? 
              '  <div style="padding: 12px; background: #fff8e1; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid #ffc107;">' +
              '    <div style="display: flex; align-items: flex-start; gap: 12px;">' +
              '      <span style="font-size: 1.3em; flex-shrink: 0;">💬</span>' +
              '      <div style="flex: 1;">' +
              '        <div style="font-weight: 600; color: #333; margin-bottom: 4px; font-size: 0.9em;">Comentarios:</div>' +
              '        <div style="color: #555; font-size: 0.9em; line-height: 1.4; word-break: break-word;">' + htmlEscape(orden.descripcion) + '</div>' +
              '      </div>' +
              '    </div>' +
              '  </div>'
            : '') +
            '  <h4 style="margin: 0 0 10px 0; color: #333; font-size: 0.95em;">Registrar Producción</h4>' +
            '  <form id="form-produccion" method="POST" action="index.php?action=guardarProduccion">' +
            '    <input type="hidden" name="operation_id" value="' + orden.operation_id + '">' +
            '    <input type="hidden" name="work_order_id" value="' + orden.work_order_id + '">' +
            '    <input type="hidden" name="lot_id" value="">' +
            '    <input type="hidden" name="machine_id" value="' + maquina.machine_id + '">' +
                        '    <input type="hidden" name="tipo_proceso" id="tipo-proceso-hidden" value="' + tipoProcesoOperacion + '">' +
            // Unidad de medida según tipo de proceso
                        (esOperacionExtrusion 
                // EXTRUSIÓN: Solo kilogramos (fijo)
                ? '    <input type="hidden" name="unidad_medida" value="KG">' +
                  '    <div style="margin-bottom: 12px; padding: 10px; background: #e7f3ff; border-radius: 6px; border-left: 3px solid #2c5f8d;">' +
                  '      <div style="display: flex; align-items: center; gap: 8px;">' +
                  '        <span style="font-size: 1.2em;">⚖️</span>' +
                  '        <div style="flex: 1;">' +
                  '        </div>' +
                  '      </div>' +
                  '    </div>'
                                // SELLADO/OTROS: unidad fija desde planeacion
                                : '    <input type="hidden" name="unidad_medida" value="' + unidadPlaneacion + '">' +
                                    '    <input type="hidden" id="factor-pieza-kg-hidden" value="' + factorPiezaKg.toFixed(6) + '">' +
                                    '    <div style="margin-bottom: 12px; padding: 10px; background: #f0f4ff; border-radius: 6px; border-left: 3px solid #2c5f8d;">' +
                                    '      <label style="display: block; font-weight: bold; color: #333; margin-bottom: 6px; font-size: 0.85em;">📊 Unidad de Medida (Planeación):</label>' +
                                    '      <div style="font-size: 0.92em; font-weight: 700; color: #2c5f8d;">' + (unidadPlaneacion === 'PIEZAS' ? '📦 PIEZAS' : '⚖️ KG') + '</div>' +
                  '      <div id="info-consumo" style="margin-top: 8px; padding: 6px 8px; background: #fff; border-radius: 4px; font-size: 0.75em; color: #666; border-left: 2px solid #ffc107;"></div>' +
                  '    </div>'
            ) +
            '    <div style="margin-bottom: 8px;">' +
                        '      <label id="label-cantidad" style="display: block; font-weight: bold; color: #333; margin-bottom: 4px; font-size: 0.85em;">Cantidad (' + (esOperacionExtrusion ? 'kg' : (unidadPlaneacion === 'PIEZAS' ? 'piezas' : 'kg')) + '):</label>' +
            '      <input type="number" name="cantidad" id="cantidad-input" placeholder="0" step="0.01" style="width: 100%; padding: 6px; border: 2px solid #2c5f8d; border-radius: 6px; font-size: 0.9em;" required>' +
            '    </div>' +
            '    <div style="margin-bottom: 8px;">' +
                        '      <label style="display: block; font-weight: bold; color: #333; margin-bottom: 4px; font-size: 0.85em;">Merma (' + (esOperacionExtrusion ? 'kg' : (unidadPlaneacion === 'PIEZAS' ? 'piezas' : 'kg')) + '):</label>' +
            '      <input type="number" name="merma" id="merma-input" placeholder="0" step="0.01" value="0" style="width: 100%; padding: 6px; border: 2px solid #ddd; border-radius: 6px; font-size: 0.9em;">' +
            '      <div style="font-size: 0.70em; color: #666; margin-top: 2px; font-style: italic;">La merma se descuenta automaticamente y se divide en partes iguales entre los materiales/seriales seleccionados.</div>' +
            '    </div>' +
            materialInputHtml +
            '    <div style="margin-bottom: 8px;">' +
            '      <label style="display: block; font-weight: bold; color: #333; margin-bottom: 4px; font-size: 0.85em;">Observaciones:</label>' +
            '      <textarea name="observaciones" placeholder="Notas..." style="width: 100%; padding: 6px; border: 2px solid #ddd; border-radius: 6px; font-size: 0.85em; min-height: 50px; resize: vertical;"></textarea>' +
            '    </div>' +
            '    <button type="submit" id="btn-submit-produccion" style="width: 100%; padding: 12px; background: ' + (sinBobinasSellado ? '#6c757d' : '#2c5f8d') + '; color: white; border: none; border-radius: 8px; font-weight: bold; font-size: 1em; cursor: ' + (sinBobinasSellado ? 'not-allowed' : 'pointer') + '; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); opacity: ' + (sinBobinasSellado ? '0.6' : '1') + ';" ' + (sinBobinasSellado ? 'disabled' : '') + '>' +
            '      💾 ' + (sinBobinasSellado ? '⚠️ Sin Bobinas Disponibles' : (esOperacionExtrusion ? 'Registrar y Generar Etiqueta' : 'Registrar Producción')) +
            '    </button>' +
            '  </form>' +
            '</div>';
        
        // Inicializar información de consumo según unidad fija/actual
        setTimeout(function() {
            var unidadFija = document.querySelector('input[name="unidad_medida"]');
            if (unidadFija && window.actualizarLabelCantidad) {
                window.actualizarLabelCantidad(unidadFija.value);
            }
        }, 50);
        
        // Si es extrusión, inicializar validación de porcentajes
        if (esOperacionExtrusion) {
            inicializarValidacionMezcla();
            inicializarControlesMezclaExtras(tiposMezcla, generarCostalesHtmlPorTipo);
        }

        aplicarResaltadoSeriales(container);
        
        // Agregar validación al submit del formulario
        var form = document.getElementById('form-produccion');
        if (form) {
            form.addEventListener('change', function(e) {
                if (!e.target || e.target.tagName !== 'SELECT') return;
                if (e.target.name === 'mezcla_bag[]' || e.target.name === 'bag_id') {
                    actualizarResaltadoSerialSelect(e.target);
                }
            });

            form.addEventListener('submit', function(e) {
                // VALIDACIÓN CRÍTICA: Verificar que hay machine_id
                var machineInput = document.querySelector('input[name="machine_id"]');
                if (!machineInput || !machineInput.value) {
                    e.preventDefault();
                    alert('❌ ERROR\n\nNo se ha seleccionado ninguna máquina.\n\nPor favor, selecciona una máquina en el panel izquierdo.');
                    return false;
                }

                var tipoProceso = document.getElementById('tipo-proceso-hidden');
                if (tipoProceso) {
                    var proceso = tipoProceso.value;
                    var tieneMaterialSeleccionado = false;

                    if (proceso === 'EXTRUSION') {
                        var filasMezcla = form.querySelectorAll('.mezcla-row');
                        Array.prototype.forEach.call(filasMezcla, function(row) {
                            var tipoSelect = row.querySelector('select[name="mezcla_tipo[]"]');
                            var serialSelect = row.querySelector('select[name="mezcla_bag[]"]');
                            var kgInput = row.querySelector('input[name="mezcla_kg[]"]');
                            var kg = parseKgInput(kgInput && kgInput.value);
                            if ((tipoSelect && tipoSelect.value) || (serialSelect && serialSelect.value) || kg > 0) {
                                tieneMaterialSeleccionado = true;
                            }
                        });
                    } else if (proceso === 'SELLADO') {
                        var bobinaSelect = form.querySelector('select[name="bobina_id"]');
                        tieneMaterialSeleccionado = !!(bobinaSelect && bobinaSelect.value);
                    } else {
                        var bagSelect = form.querySelector('select[name="bag_id"]');
                        tieneMaterialSeleccionado = !!(bagSelect && bagSelect.value);
                    }

                    if (!tieneMaterialSeleccionado) {
                        e.preventDefault();
                        alert('⚠️ Selecciona materia prima');
                        return false;
                    }
                }

                if (tipoProceso && tipoProceso.value === 'EXTRUSION') {
                    var filas = form.querySelectorAll('.mezcla-row');
                    var totalPct = 0;
                    var totalKg = 0;
                    var filasCompletas = 0;
                    var errorFilaIncompleta = false;
                    var cantidadBruta = parseKgInput(form.querySelector('#cantidad-input') && form.querySelector('#cantidad-input').value);
                    var mermaCap = parseKgInput(form.querySelector('#merma-input') && form.querySelector('#merma-input').value);
                    var kgObjetivo = cantidadBruta;

                    Array.prototype.forEach.call(filas, function(row) {
                        var tipoSelect = row.querySelector('select[name="mezcla_tipo[]"]');
                        var serialSelect = row.querySelector('select[name="mezcla_bag[]"]');
                        var kgInput = row.querySelector('input[name="mezcla_kg[]"]');
                        var pctInput = row.querySelector('input[name="mezcla_pct[]"]');
                        var tipo = String(tipoSelect && tipoSelect.value || '').trim();
                        var serial = String(serialSelect && serialSelect.value || '').trim();
                        var kg = parseKgInput(kgInput && kgInput.value);
                        var pct = parseFloat(pctInput && pctInput.value) || 0;
                        var tieneAlgo = !!tipo || !!serial || kg > 0;
                        var completa = !!tipo && !!serial && kg > 0;

                        if (completa) {
                            totalPct += pct;
                            totalKg += kg;
                            filasCompletas += 1;
                        } else if (tieneAlgo) {
                            errorFilaIncompleta = true;
                        }
                    });

                    if (errorFilaIncompleta) {
                        e.preventDefault();
                        alert('⚠️ ERROR: Hay filas de mezcla incompletas.\n\nCada fila usada debe tener tipo, serial y porcentaje mayor a 0.');
                        return false;
                    }

                    if (filasCompletas === 0) {
                        e.preventDefault();
                        alert('⚠️ ERROR: Debes capturar al menos una fila completa de mezcla (tipo + serial + kg).');
                        return false;
                    }

                    if (kgObjetivo <= 0) {
                        e.preventDefault();
                        alert('⚠️ ERROR: Captura la cantidad a producir antes de registrar la mezcla.');
                        return false;
                    }

                    if (Math.abs(totalKg - kgObjetivo) > 0.05 || Math.abs(totalPct - 100) > 0.05) {
                        e.preventDefault();
                        alert('⚠️ ERROR: Los kg de mezcla deben cubrir la cantidad producida (sin merma).\n\nObjetivo producción: ' + kgObjetivo.toFixed(2) + ' kg\nCapturado: ' + totalKg.toFixed(2) + ' kg\nPorcentaje calculado: ' + totalPct.toFixed(2) + '%\n\nLa merma se sumará aparte y se repartirá parejo entre materiales.');
                        return false;
                    }
                }
            });
        }
    }

    function generarFilaMaterial(opcionesTipoHtml) {
        return '' +
            '<div class="mezcla-row" style="display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) 76px 86px 30px; gap: 6px; align-items: center; padding: 6px; background: white; border-radius: 6px; border: 1px solid #eee;">' +
            '  <select name="mezcla_tipo[]" style="width:100%; min-width:0; box-sizing:border-box; padding: 4px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8em;">' +
            '    <option value="">-- Tipo --</option>' +
            opcionesTipoHtml +
            '  </select>' +
            '  <select name="mezcla_bag[]" disabled style="width:100%; min-width:0; box-sizing:border-box; padding: 4px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8em; background:#f8f9fa;">' +
            '    <option value="">-- Serial --</option>' +
            '  </select>' +
            '  <input type="number" name="mezcla_kg[]" class="kg-input" placeholder="kg" min="0" step="0.01" style="width:100%; min-width:0; box-sizing:border-box; padding: 4px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8em; text-align: center;">' +
            '  <input type="number" name="mezcla_pct[]" class="porcentaje-output" placeholder="%" readonly style="width:100%; min-width:0; box-sizing:border-box; padding: 4px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.78em; text-align: center; background: #f8f9fa; color: #555;">' +
            '  <button type="button" class="btn-remove-extra" title="Quitar" style="height: 28px; width:30px; min-width:30px; border: 1px solid #d9534f; color: #d9534f; background: #fff; border-radius: 4px; font-weight: 700; cursor: pointer;">✕</button>' +
            '</div>';
    }

    function inicializarControlesMezclaExtras(tiposMezcla, generarCostalesHtmlPorTipo) {
        var container = document.getElementById('mezcla-container');
        var btnAdd = document.getElementById('btn-agregar-material');
        if (!container || !btnAdd) return;

        var tipos = Array.isArray(tiposMezcla) ? tiposMezcla : [];
        var opcionesTipoHtml = tipos.map(function(tipo) {
            var limpio = limpiarEtiquetaTipo(tipo);
            return '<option value="' + htmlEscape(limpio) + '">' + htmlEscape(limpio) + '</option>';
        }).join('');

        function actualizarSerialesPorTipo(row, tipoSeleccionado) {
            if (!row) return;
            var serialSelect = row.querySelector('select[name="mezcla_bag[]"]');
            if (!serialSelect) return;

            var tipo = limpiarEtiquetaTipo(tipoSeleccionado);
            if (!tipo) {
                serialSelect.innerHTML = '<option value="">-- Serial --</option>';
                serialSelect.disabled = true;
                serialSelect.style.background = '#f8f9fa';
                return;
            }

            var opcionesSerial = typeof generarCostalesHtmlPorTipo === 'function'
                ? generarCostalesHtmlPorTipo(tipo)
                : '';
            serialSelect.innerHTML = '<option value="">-- Serial --</option>' + opcionesSerial;
            serialSelect.disabled = false;
            serialSelect.style.background = '#fff';
        }

        function agregarFila(tipoInicial) {
            container.insertAdjacentHTML('beforeend', generarFilaMaterial(opcionesTipoHtml));
            var row = container.lastElementChild;
            if (!row) return;

            if (tipoInicial) {
                var tipoSelect = row.querySelector('select[name="mezcla_tipo[]"]');
                if (tipoSelect) {
                    tipoSelect.value = tipoInicial;
                }
                actualizarSerialesPorTipo(row, tipoInicial);
            }
        }

        btnAdd.addEventListener('click', function() {
            agregarFila('');
            container.dispatchEvent(new Event('input', { bubbles: true }));
            aplicarResaltadoSeriales(container);
        });

        container.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('btn-remove-extra')) {
                var row = e.target.closest('.mezcla-row');
                if (row) {
                    row.remove();
                    if (!container.querySelector('.mezcla-row')) {
                        agregarFila('');
                    }
                    container.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }
        });

        container.addEventListener('change', function (e) {
            if (!e.target) return;
            if (e.target.name === 'mezcla_tipo[]') {
                var row = e.target.closest('.mezcla-row');
                actualizarSerialesPorTipo(row, e.target.value);
                if (row) {
                    var serial = row.querySelector('select[name="mezcla_bag[]"]');
                    if (serial) actualizarResaltadoSerialSelect(serial);
                }
                container.dispatchEvent(new Event('input', { bubbles: true }));
            }
            if (e.target.name === 'mezcla_bag[]') {
                actualizarResaltadoSerialSelect(e.target);
                container.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });

        agregarFila('');
        container.dispatchEvent(new Event('input', { bubbles: true }));
    }

    function inicializarValidacionMezcla() {
        var mezclaContainer = document.getElementById('mezcla-container');
        var totalDiv = document.getElementById('porcentaje-total');
        var btnSubmit = document.getElementById('btn-submit-produccion');
        var cantidadInput = document.getElementById('cantidad-input');
        var mermaInput = document.querySelector('input[name="merma"]');

        function obtenerFilas() {
            if (!mezclaContainer) {
                return [];
            }
            return mezclaContainer.querySelectorAll('.mezcla-row');
        }

        function actualizarEstadoMezcla() {
            var filas = obtenerFilas();
            var cantidadBruta = parseFloat(cantidadInput && cantidadInput.value) || 0;
            var merma = parseFloat(mermaInput && mermaInput.value) || 0;
            var cantidad = cantidadBruta;
            var totalPct = 0;
            var totalKg = 0;
            var filasCompletas = 0;
            var filasIncompletas = 0;

            Array.prototype.forEach.call(filas, function(row) {
                var tipoSelect = row.querySelector('select[name="mezcla_tipo[]"]');
                var serialSelect = row.querySelector('select[name="mezcla_bag[]"]');
                var kgInput = row.querySelector('input[name="mezcla_kg[]"]');
                var pctInput = row.querySelector('input[name="mezcla_pct[]"]');

                var tipo = String(tipoSelect && tipoSelect.value || '').trim();
                var serial = String(serialSelect && serialSelect.value || '').trim();
                var kg = parseKgInput(kgInput && kgInput.value);
                var pct = (cantidad > 0 && kg > 0) ? ((kg / cantidad) * 100) : 0;

                if (pctInput) {
                    pctInput.value = pct > 0 ? pct.toFixed(2) : '';
                }

                var tieneAlgo = !!tipo || !!serial || kg > 0;
                var completa = !!tipo && !!serial && kg > 0;

                if (completa) {
                    totalPct += pct;
                    totalKg += kg;
                    filasCompletas += 1;
                    row.style.border = '1px solid #81c784';
                } else if (tieneAlgo) {
                    filasIncompletas += 1;
                    row.style.border = '1px solid #e67e22';
                } else {
                    row.style.border = '1px solid #eee';
                }
            });

            if (totalDiv) {
                var leyendaMerma = merma > 0 ? (' | Merma auto adicional: +' + merma.toFixed(2) + ' kg (reparto parejo)') : '';
                totalDiv.textContent = 'Kg capturados: ' + totalKg.toFixed(2) + ' / ' + cantidad.toFixed(2) + ' kg | % calculado: ' + totalPct.toFixed(2) + '%' + leyendaMerma + (filasIncompletas ? ' | Incompletas: ' + filasIncompletas : '');
                if (filasCompletas > 0 && filasIncompletas === 0 && Math.abs(totalKg - cantidad) < 0.05) {
                    totalDiv.style.color = '#28a745';
                    totalDiv.style.background = '#d4edda';
                    if (btnSubmit) {
                        btnSubmit.style.opacity = '1';
                        btnSubmit.style.cursor = 'pointer';
                    }
                } else if (filasCompletas === 0 && filasIncompletas === 0) {
                    totalDiv.style.color = '#666';
                    totalDiv.style.background = '#f0f0f0';
                    if (btnSubmit) {
                        btnSubmit.style.opacity = '1';
                        btnSubmit.style.cursor = 'pointer';
                    }
                } else {
                    totalDiv.style.color = '#dc3545';
                    totalDiv.style.background = '#f8d7da';
                    if (btnSubmit) {
                        btnSubmit.style.opacity = '0.7';
                        btnSubmit.style.cursor = 'pointer';
                    }
                }
            }
        }

        if (mezclaContainer) {
            mezclaContainer.addEventListener('input', function(e) {
                if (e.target && (e.target.classList.contains('kg-input') || e.target.name === 'mezcla_tipo[]' || e.target.name === 'mezcla_bag[]')) {
                    actualizarEstadoMezcla();
                }
            });
            mezclaContainer.addEventListener('change', function(e) {
                if (e.target && (e.target.name === 'mezcla_tipo[]' || e.target.name === 'mezcla_bag[]')) {
                    actualizarEstadoMezcla();
                }
            });
            mezclaContainer.addEventListener('blur', function(e) {
                if (e.target && e.target.classList.contains('kg-input')) {
                    actualizarEstadoMezcla();
                }
            }, true);
        }

        if (cantidadInput) {
            cantidadInput.addEventListener('input', actualizarEstadoMezcla);
            cantidadInput.addEventListener('blur', actualizarEstadoMezcla);
        }

        if (mermaInput) {
            mermaInput.addEventListener('input', actualizarEstadoMezcla);
            mermaInput.addEventListener('blur', actualizarEstadoMezcla);
        }

        actualizarEstadoMezcla();
    }

    function mostrarStatus(maquina) {
        var container = document.getElementById('status-contenedor');
        if (!container) {
            return;
        }

        var estadoActual = (maquina && maquina.estado_maquina) ? maquina.estado_maquina : 'NO PROGRAMADO';
        
        // Determinar ícono según el estado
        var icono = '⏹️'; // Por defecto
        if (estadoActual === 'FUNCIONANDO' || estadoActual === 'ACTIVA') {
            icono = '▶️';
        } else if (estadoActual === 'MANTENIMIENTO') {
            icono = '🔧';
        } else if (estadoActual === 'CALIDAD') {
            icono = '✅';
        } else if (estadoActual === 'NO PROGRAMADO') {
            icono = '⏹️';
        } else if (estadoActual === 'PARO') {
            icono = '⏸️';
        }
        
        var claseEstado = '';

        // Determinar la clase de color según el estado
        if (estadoActual === 'ACTIVA' || estadoActual === 'FUNCIONANDO') {
            claseEstado = 'estado-produccion';
        } else if (estadoActual === 'MANTENIMIENTO') {
            claseEstado = 'estado-mantenimiento';
        } else if (estadoActual === 'NO PROGRAMADO') {
            claseEstado = 'estado-no-programado';
        } else if (estadoActual === 'CALIDAD') {
            claseEstado = 'estado-calidad';
        } else {
            claseEstado = 'estado-no-programado';
        }

        container.innerHTML = '' +
            '<div class="status-display ' + claseEstado + '">' +
            '  <div style="text-align: center; margin-bottom: 20px;">' +
            '    <div style="font-size: 2em; margin-bottom: 10px;">' + icono + '</div>' +
            '    <div style="font-weight: bold; font-size: 1.2em; color: #333;">' + htmlEscape(estadoActual) + '</div>' +
            '  </div>' +
            '  <div style="display: flex; flex-direction: column; gap: 10px;">' +
            '    <button type="button" class="btn-status-panel produccion ' + (estadoActual === 'ACTIVA' || estadoActual === 'FUNCIONANDO' ? 'activo' : '') + '" data-status="PRODUCCIÓN">PRODUCCIÓN</button>' +
            '    <button type="button" class="btn-status-panel no-programado ' + (estadoActual === 'NO PROGRAMADO' ? 'activo' : '') + '" data-status="NO PROGRAMADO">NO PROGRAMADO</button>' +
            '    <button type="button" class="btn-status-panel calidad ' + (estadoActual === 'CALIDAD' ? 'activo' : '') + '" data-status="CALIDAD">CALIDAD</button>' +
            '    <button type="button" class="btn-status-panel mantenimiento-btn ' + (estadoActual === 'MANTENIMIENTO' ? 'activo' : '') + '" data-status="MANTENIMIENTO CORRECTIVO">MANTENIMIENTO CORRECTIVO</button>' +
            '  </div>' +
            '</div>';

        Array.prototype.forEach.call(container.querySelectorAll('[data-status]'), function (btn) {
            btn.addEventListener('click', function () {
                var status = this.getAttribute('data-status');
                if (status === 'MANTENIMIENTO CORRECTIVO') {
                    // Para mantenimiento, cambiar estado y luego redirigir
                    cambiarStatusMaquinaConRedirect(
                        maquina.machine_id,
                        status,
                        this,
                        getNuevaOrdenMantenimientoUrl(maquina.machine_id, maquina.nombre)
                    );
                } else {
                    cambiarStatusMaquina(maquina.machine_id, status, this);
                }
            });
        });
    }

    function cambiarStatusMaquina(machineId, nuevoStatus, btnElement) {
        // Solo tocar botones del panel de estado actualmente visible (máquina seleccionada).
        var statusContainer = document.querySelector('.status-display');
        var todosBotones = statusContainer
            ? statusContainer.querySelectorAll('.btn-status-panel[data-status]')
            : [];
        Array.prototype.forEach.call(todosBotones, function(b) {
            b.classList.remove('activo', 'procesando');
            b.disabled = false;
            b.style.cursor = 'pointer';
            // Restaurar texto original
            if (b.getAttribute('data-status') === 'PRODUCCIÓN') {
                b.textContent = 'PRODUCCIÓN';
            } else if (b.getAttribute('data-status') === 'NO PROGRAMADO') {
                b.textContent = 'NO PROGRAMADO';
            } else if (b.getAttribute('data-status') === 'CALIDAD') {
                b.textContent = 'CALIDAD';
            } else if (b.getAttribute('data-status') === 'MANTENIMIENTO CORRECTIVO') {
                b.textContent = 'MANTENIMIENTO CORRECTIVO';
            }
        });
        
        // Usar el botón pasado como parámetro
        var btn = btnElement;
        statusContainer = document.querySelector('.status-display');
        
        if (btn) {
            // Cambiar estilo inmediatamente
            btn.classList.add('activo');
            btn.classList.add('procesando');
            btn.disabled = true;
            btn.style.cursor = 'not-allowed';
            btn.textContent = '⏳ PROCESANDO...';
        }

        // Cambiar el color del contenedor según el estado
        if (statusContainer) {
            statusContainer.classList.remove('estado-produccion', 'estado-mantenimiento', 'estado-no-programado', 'estado-calidad');
            if (nuevoStatus === 'PRODUCCIÓN') {
                statusContainer.classList.add('estado-produccion');
            } else if (nuevoStatus === 'MANTENIMIENTO CORRECTIVO') {
                statusContainer.classList.add('estado-mantenimiento');
            } else if (nuevoStatus === 'NO PROGRAMADO') {
                statusContainer.classList.add('estado-no-programado');
            } else if (nuevoStatus === 'CALIDAD') {
                statusContainer.classList.add('estado-calidad');
            }
        }

        // Actualizar el texto del estado actual
        var estadoTexto = statusContainer ? statusContainer.querySelector('div[style*="font-weight: bold"]') : null;
        if (estadoTexto) {
            estadoTexto.textContent = nuevoStatus === 'PRODUCCIÓN' ? 'FUNCIONANDO' : nuevoStatus;
        }

        // Actualizar el icono
        var iconoDiv = statusContainer ? statusContainer.querySelector('div[style*="font-size: 2em"]') : null;
        if (iconoDiv) {
            if (nuevoStatus === 'PRODUCCIÓN') {
                iconoDiv.textContent = '▶️';
            } else if (nuevoStatus === 'NO PROGRAMADO') {
                iconoDiv.textContent = '⏹️';
            } else if (nuevoStatus === 'MANTENIMIENTO CORRECTIVO') {
                iconoDiv.textContent = '🔧';
            } else if (nuevoStatus === 'CALIDAD') {
                iconoDiv.textContent = '✅';
            }
        }

        // Enviar petición AJAX sin recargar la página
        var formData = new FormData();
        formData.append('machine_id', machineId);
        formData.append('nuevo_status', nuevoStatus);

        // Usar ruta absoluta desde la raíz del servidor
        var baseUrl = getActionUrl('cambiarStatusMaquina');
        
        fetch(baseUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            // Cambiar el texto del botón después de completar
            if (btn) {
                if (data.success) {
                        var maquinaActualizada = maquinasActuales.find(function(m) { return Number(m.machine_id) === parseInt(machineId, 10); });
                        if (maquinaActualizada) {
                            var estadoMapeado = {
                                'PRODUCCIÓN': 'FUNCIONANDO',
                                'NO PROGRAMADO': 'NO PROGRAMADO',
                                'MANTENIMIENTO CORRECTIVO': 'MANTENIMIENTO',
                                'CALIDAD': 'CALIDAD'
                            };
                            maquinaActualizada.estado_maquina = estadoMapeado[nuevoStatus] || nuevoStatus;
                        }

                    // Texto dinámico según el estado
                    var textoFinal = '';
                    if (nuevoStatus === 'PRODUCCIÓN') {
                        textoFinal = '✓ PRODUCCIÓN ACTIVA';
                    } else if (nuevoStatus === 'NO PROGRAMADO') {
                        textoFinal = '✓ NO PROGRAMADO';
                    } else if (nuevoStatus === 'MANTENIMIENTO CORRECTIVO') {
                        textoFinal = '✓ EN MANTENIMIENTO';
                    } else if (nuevoStatus === 'CALIDAD') {
                        textoFinal = '✓ EN CALIDAD';
                    }
                    btn.textContent = textoFinal;
                    btn.style.opacity = '1';

                    // Mantener al operador en el mismo panel (sin redirección a análisis).
                    btn.classList.remove('procesando');
                    btn.disabled = false;
                    btn.style.cursor = 'pointer';
                } else {
                    btn.classList.remove('activo');
                    btn.classList.remove('procesando');
                    btn.disabled = false;
                    // Restaurar texto original según el botón
                    if (nuevoStatus === 'PRODUCCIÓN') {
                        btn.textContent = 'PRODUCCIÓN';
                    } else if (nuevoStatus === 'NO PROGRAMADO') {
                        btn.textContent = 'NO PROGRAMADO';
                    } else if (nuevoStatus === 'MANTENIMIENTO CORRECTIVO') {
                        btn.textContent = 'MANTENIMIENTO CORRECTIVO';
                    } else if (nuevoStatus === 'CALIDAD') {
                        btn.textContent = 'CALIDAD';
                    }
                }
            }
        })
        .catch(function(error) {
            if (btn) {
                btn.classList.remove('activo');
                btn.classList.remove('procesando');
                btn.disabled = false;
                // Restaurar texto original según el botón
                if (nuevoStatus === 'PRODUCCIÓN') {
                    btn.textContent = 'PRODUCCIÓN';
                } else if (nuevoStatus === 'NO PROGRAMADO') {
                    btn.textContent = 'NO PROGRAMADO';
                } else if (nuevoStatus === 'MANTENIMIENTO CORRECTIVO') {
                    btn.textContent = 'MANTENIMIENTO CORRECTIVO';
                } else if (nuevoStatus === 'CALIDAD') {
                    btn.textContent = 'CALIDAD';
                }
            }
        });
    }

    function cambiarStatusMaquinaConRedirect(machineId, nuevoStatus, btnElement, urlRedirect) {
        // Solo tocar botones del panel de estado actualmente visible (máquina seleccionada).
        var statusContainer = document.querySelector('.status-display');
        var todosBotones = statusContainer
            ? statusContainer.querySelectorAll('.btn-status-panel[data-status]')
            : [];
        Array.prototype.forEach.call(todosBotones, function(b) {
            b.classList.remove('activo', 'procesando');
            b.disabled = false;
            b.style.cursor = 'pointer';
        });
        
        var btn = btnElement;
        statusContainer = document.querySelector('.status-display');
        
        if (btn) {
            btn.classList.add('activo');
            btn.classList.add('procesando');
            btn.disabled = true;
            btn.style.cursor = 'not-allowed';
            btn.textContent = '⏳ PROCESANDO...';
        }

        // Cambiar el color del contenedor
        if (statusContainer) {
            statusContainer.classList.remove('estado-produccion', 'estado-mantenimiento', 'estado-no-programado', 'estado-calidad');
            statusContainer.classList.add('estado-mantenimiento');
        }

        // Actualizar el texto del estado actual
        var estadoTexto = statusContainer ? statusContainer.querySelector('div[style*="font-weight: bold"]') : null;
        if (estadoTexto) {
            estadoTexto.textContent = 'MANTENIMIENTO';
        }

        // Actualizar el icono
        var iconoDiv = statusContainer ? statusContainer.querySelector('div[style*="font-size: 2em"]') : null;
        if (iconoDiv) {
            iconoDiv.textContent = '🔧';
        }

        // Enviar petición AJAX y luego redirigir
        var formData = new FormData();
        formData.append('machine_id', machineId);
        formData.append('nuevo_status', nuevoStatus);

        var baseUrl = getActionUrl('cambiarStatusMaquina');
        
        fetch(baseUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            // Redirigir al destino solicitado (nueva orden correctiva).
            window.location.href = urlRedirect;
        })
        .catch(function(error) {
            // En error, mantener comportamiento previo.
            window.location.href = urlRedirect;
        });
    }

    function seleccionarMaquinaPorId(machineId) {
        if (!machineId) {
            limpiarOrden();
            limpiarStatus();
            return;
        }

        var numId = parseInt(machineId, 10);
        
        var maquina = maquinasActuales.find(function (m) { 
            return Number(m.machine_id) === numId; 
        });

        if (!maquina) {
            limpiarOrden();
            limpiarStatus();
            return;
        }

        mostrarOrden(maquina);
        mostrarStatus(maquina);
    }

    function cambiarCentro(centroId) {
        var mensaje = document.getElementById('maquina-mensaje');
        if (mensaje) {
            mensaje.textContent = '';
        }

        limpiarOrden();
        limpiarStatus();

        if (!centroId) {
            var todas = [];
            panelDataArr.forEach(function (centro) {
                (centro.maquinas || []).forEach(function (maq) {
                    todas.push(Object.assign({}, maq, { center_nombre: centro.center_nombre }));
                });
            });
            renderMaquinas(todas);
            return;
        }

        var centroEncontrado = panelDataArr.find(function (c) { return Number(c.center_id) === parseInt(centroId, 10); });
        if (centroEncontrado) {
            renderMaquinas(centroEncontrado.maquinas || []);
        } else if (mensaje) {
            mensaje.textContent = 'Centro no encontrado';
        }
    }

    // Actualizar etiqueta y mensaje de consumo cuando cambia la unidad
    function actualizarLabelCantidad(unidad) {
        var label = document.getElementById('label-cantidad');
        var infoConsumo = document.getElementById('info-consumo');
        var tipoProceso = document.getElementById('tipo-proceso-hidden');
        
        if (label) {
            if (unidad === 'KG') {
                label.textContent = 'Cantidad (kilogramos):';
            } else {
                label.textContent = 'Cantidad (piezas):';
            }
        }
        
        if (infoConsumo && tipoProceso) {
            if (tipoProceso.value === 'SELLADO') {
                if (unidad === 'KG') {
                    infoConsumo.innerHTML = '💡 <strong>Consumo 1:1</strong> - Por cada kg registrado se consumirá 1 kg de bobina.';
                } else {
                    var factorHidden = document.getElementById('factor-pieza-kg-hidden');
                    var factorPieza = parseKgInput(factorHidden && factorHidden.value) || 0.05;
                    infoConsumo.innerHTML = '💡 <strong>Consumo por pieza</strong> - Cada pieza consume ' + factorPieza.toFixed(3) + ' kg (' + (factorPieza * 1000).toFixed(0) + ' g) de bobina.';
                }
            } else if (tipoProceso.value === 'EXTRUSION') {
                if (unidad === 'KG') {
                    infoConsumo.innerHTML = '💡 Registrando bobina en <strong>kilogramos</strong>.';
                } else {
                    infoConsumo.innerHTML = '⚠️ Para EXTRUSIÓN se recomienda usar <strong>kilogramos</strong>.';
                }
            } else {
                infoConsumo.innerHTML = '';
            }
        }
    }
    
    // Hacer la función global para poder llamarla desde el HTML generado dinámicamente
    window.actualizarLabelCantidad = actualizarLabelCantidad;

    document.addEventListener('DOMContentLoaded', function () {
        var selectorCentro = document.getElementById('selector-wc');
        
        if (selectorCentro) {
            selectorCentro.addEventListener('change', function () {
                cambiarCentro(this.value);
            });
        }

        var selectorMaquina = document.getElementById('selector-maquina');
        
        if (selectorMaquina) {
            selectorMaquina.addEventListener('change', function () {
                seleccionarMaquinaPorId(this.value);
            });
        }

        cambiarCentro('');
    });
})();
