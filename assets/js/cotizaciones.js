/**
 * SISTEMA DE COTIZACIÓN DE BOLSAS
 * JavaScript separado
 * Plásticos Universales
 */

// ==================== CONSTANTES Y CONFIGURACIÓN ====================
const INCH_TO_CM = 2.54;
const FT_TO_CM = 30.48;
const MM_TO_CM = 0.1;
const GAGES_TO_INCHES = 0.00001;
const GRAMS_PER_KG = 1000;
const DENSITY = 0.92;

const unitConversion = {
    'cm': 1,
    'mm': 0.1,
    'in': 2.54,
    'ft': 30.48
};

// ==================== VARIABLES GLOBALES ====================
// Estas variables se inicializan desde PHP en el index.php
// let clientsDatabase = []; // Se carga desde PHP
// let quotations = []; // Se carga desde PHP
// let draftQuotations = []; // Borradores locales

let clientsCache = new Map(); // Cache de clientes para búsquedas
let draftQuotations = [];  // Cotizaciones en borrador (no guardadas)
let quotationCounter = 1;
let editingDraftIndex = null;  // Índice de cotización en edición
let selectedClientId = null;
let searchTimeout = null;

// NUEVO: Configuración de formato de cotización
let quotationFormat = {
    logoBase64: '',  // CAMBIO: en lugar de URL, guardamos en base64
    companyName: 'PLÁSTICOS UNIVERSALES',
    companyAddress: 'Av. 24 Poniente #905-A\nColonia Santa Anita\nPuebla, Puebla 72410',
    companyPhone: 'Tel: (222) 264-39-52\nCel: 222-689-78-36',
    ivaRate: 16,  // Porcentaje
    quoteValidityDays: 35,
    termsText: '1. Los precios pueden variar sin previo aviso.\n2. El pago será contra entrega del producto.\n3. Los precios son puestos en el domicilio del solicitante.\n4. Variación permitida: 10% en calibre y ± 2% en medidas.\n5. Tiempo de fabricación: 5 días naturales después de confirmada la orden.\n6. Moneda: MXN (Pesos Mexicanos)'
};

// Cargar configuración desde localStorage al iniciar
function loadQuotationFormatsConfig() {
    const saved = localStorage.getItem('quotationFormatConfig');
    if (saved) {
        try {
            quotationFormat = JSON.parse(saved);
        } catch (e) {
            console.warn('Error al cargar configuración guardada', e);
        }
    }
}

// Guardar configuración en localStorage
function saveQuotationFormatConfig() {
    try {
        localStorage.setItem('quotationFormatConfig', JSON.stringify(quotationFormat));
    } catch (e) {
        console.warn('Error al guardar configuración', e);
    }
}

const APP_BASE_PATH = (() => {
    const path = window.location.pathname;
    // Detectar si estamos en /intranet/ o cualquier subruta
    if (path.indexOf('/intranet/') === 0 || path === '/intranet') {
        return '/intranet';
    }
    return '';
})();

const apiUrl = (path) => {
    // Asegurar que el path siempre comience con /
    const cleanPath = path.startsWith('/') ? path : '/' + path;
    return `${APP_BASE_PATH}${cleanPath}`;
};

// ==================== API PARA COMUNICACIÓN CON SERVIDOR ====================
class API {
    static async saveClient(clientData) {
        try {
            const response = await fetch(apiUrl('/app/models/api/client-save.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(clientData)
            });
            const text = await response.text();

            try {
                return JSON.parse(text);
            } catch (parseError) {

                return { ok: false, error: 'Error parsing JSON' };
            }
        } catch (fetchError) {

            return { ok: false, error: fetchError.message };
        }
    }

    static async saveQuotation(quotationData) {
        try {
            const response = await fetch(apiUrl('/app/models/api/quotation-save.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(quotationData)
            });
            const text = await response.text();

            // Si la respuesta comienza con HTML, hay un error en PHP
            if (text.trim().startsWith('<')) {
                return { 
                    ok: false, 
                    error: 'Error en servidor - revisa la consola. Respuesta: ' + text.substring(0, 200) 
                };
            }

            try {
                const json = JSON.parse(text);
                return json;
            } catch (parseError) {
                return { ok: false, error: 'Error parsing JSON: ' + text.substring(0, 100) };
            }
        } catch (fetchError) {
            return { ok: false, error: fetchError.message };
        }
    }

    static async updateQuotation(quotationData) {
        try {
            const response = await fetch(apiUrl('/app/models/api/quotation-update.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(quotationData)
            });
            const text = await response.text();

            // Si la respuesta comienza con HTML, hay un error en PHP
            if (text.trim().startsWith('<')) {
                return { 
                    ok: false, 
                    error: 'Error en servidor - revisa la consola. Respuesta: ' + text.substring(0, 200) 
                };
            }

            try {
                const json = JSON.parse(text);
                return json;
            } catch (parseError) {
                return { ok: false, error: 'Error parsing JSON: ' + text.substring(0, 100) };
            }
        } catch (fetchError) {
            return { ok: false, error: fetchError.message };
        }
    }

    static async deleteQuotation(id) {
        try {
            const response = await fetch(apiUrl('/app/models/api/quotation-delete.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({id: id})
            });
            const text = await response.text();

            try {
                return JSON.parse(text);
            } catch (parseError) {

                return { ok: false, error: 'Error parsing JSON' };
            }
        } catch (fetchError) {

            return { ok: false, error: fetchError.message };
        }
    }

    static async duplicateQuotation(id) {
        try {
            const response = await fetch(apiUrl('/app/models/api/quotation-duplicate.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({id: id})
            });
            const text = await response.text();

            try {
                return JSON.parse(text);
            } catch (parseError) {

                return { ok: false, error: 'Error parsing JSON' };
            }
        } catch (fetchError) {

            return { ok: false, error: fetchError.message };
        }
    }

    static async getNextQuoteNumber() {
        try {
            const response = await fetch(apiUrl('/app/models/api/quotation-next-number.php'));
            const text = await response.text();

            try {
                return JSON.parse(text);
            } catch (parseError) {

                return { ok: false, error: 'Error parsing JSON' };
            }
        } catch (fetchError) {

            return { ok: false, error: fetchError.message };
        }
    }

    static async searchClients(query, limit = 10) {
        const params = new URLSearchParams();
        if (query) params.append('q', query);
        params.append('limit', limit);
        const url = `${apiUrl('/app/models/api/client-search.php')}?${params}`;

        
        try {
            const response = await fetch(url);
            const text = await response.text();

            
            try {
                return JSON.parse(text);
            } catch (parseError) {

                return { ok: false, error: 'Error parsing JSON', clients: [] };
            }
        } catch (fetchError) {

            return { ok: false, error: fetchError.message, clients: [] };
        }
    }

    static async getQuotation(id) {
        try {
            const response = await fetch(apiUrl(`/app/models/api/quotation-get.php?id=${id}`));
            const text = await response.text();

            try {
                return JSON.parse(text);
            } catch (parseError) {
                return { ok: false, error: 'Error parsing JSON' };
            }
        } catch (fetchError) {
            return { ok: false, error: fetchError.message };
        }
    }
}

// ==================== FUNCIONES DE CLIENTES ====================

async function searchClients(query) {
    try {
        const response = await API.searchClients(query, 10);
        
        if (!response.ok) {
            return [];
        }
        
        return response.clients || [];
    } catch (error) {
        return [];
    }
}

function displaySearchResults(results, searchQuery = '') {
    const resultsContainer = document.getElementById('clientResults');
    
    if (!resultsContainer) {
        return;
    }
    
    // Cachear clientes encontrados
    results.forEach(client => {
        const numericId = parseInt(client.customer_id);
        // Cachear con ID numérico
        clientsCache.set(numericId, client);
        // También agregar a clientsDatabase si no está
        const existsInDb = clientsDatabase.findIndex(c => c.customer_id == client.customer_id);
        if (existsInDb === -1) {
            clientsDatabase.push(client);
        }
    });
    
    if (results.length === 0) {
        if (searchQuery.trim()) {
            resultsContainer.innerHTML = `
                <div class="no-results">
                    <div>No se encontraron clientes para "${searchQuery}"</div>
                    <button class="add-client-btn" style="margin-top: 10px;" 
                            onclick="openAddClientModal('${searchQuery}')">
                        ➕ Crear cliente con nombre "${searchQuery}"
                    </button>
                </div>
            `;
        } else {
            resultsContainer.innerHTML = `
                <div class="no-results">
                    <div>Comienza a escribir para buscar clientes</div>
                </div>
            `;
        }
        resultsContainer.classList.add('active');
        return;
    }
    
    let html = '';
    results.forEach(client => {
        const isSelected = selectedClientId == client.customer_id;
        html += `
            <div class="client-result-item ${isSelected ? 'selected' : ''}" 
                 data-client-id="${client.customer_id}"
                 onclick="selectClient(${client.customer_id})">
                <div class="client-info">
                    <div class="client-name">${client.nombre}</div>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        ${client.email ? `<span class="client-email">${client.email}</span>` : ''}
                        ${client.telefono ? `<span class="client-phone">${client.telefono}</span>` : ''}
                    </div>
                </div>
                <div class="client-actions">
                    <button class="client-action-btn" 
                            onclick="event.stopPropagation(); editClient(${client.customer_id})">
                        ✏️
                    </button>
                </div>
            </div>
        `;
    });
    
    if (searchQuery.trim()) {
        html += `
            <div class="client-result-item" 
                 style="border-top: 2px solid var(--gris-borde);"
                 onclick="openAddClientModal('${searchQuery}')">
                <div class="client-info">
                    <div class="client-name" style="color: var(--verde-acento);">
                        ➕ Crear nuevo cliente
                    </div>
                    <div style="font-size: 12px; color: #666;">
                        "${searchQuery}"
                    </div>
                </div>
            </div>
        `;
    }
    
    resultsContainer.innerHTML = html;
    resultsContainer.classList.add('active');
}

function selectClient(clientId) {
    // Convertir a número si es string
    const numericId = parseInt(clientId);
    
    // Buscar en cache con ambos tipos
    let client = clientsCache.get(clientId) || 
                 clientsCache.get(numericId) || 
                 clientsDatabase.find(c => c.customer_id == clientId);
    
    if (!client) {
        return;
    }
    
    selectedClientId = numericId;
    
    document.getElementById('clientResults').classList.remove('active');
    document.getElementById('clientSearch').value = '';
    displaySelectedClient(client);
    
    // Guardar en cache con el ID correcto
    clientsCache.set(numericId, client);
    localStorage.setItem('lastSelectedClient', JSON.stringify(client));
}

function displaySelectedClient(client) {
    const display = document.getElementById('selectedClientDisplay');
    const nameElement = document.getElementById('selectedClientName');
    const detailsElement = document.getElementById('selectedClientDetails');
    
    if (!display || !nameElement || !detailsElement) {
        return;
    }
    
    nameElement.textContent = client.nombre;
    
    let detailsHtml = '';
    if (client.email) {
        detailsHtml += `
            <div class="client-detail">
                <span class="client-detail-label">Email</span>
                <span class="client-detail-value">${client.email}</span>
            </div>
        `;
    }
    
    if (client.telefono) {
        detailsHtml += `
            <div class="client-detail">
                <span class="client-detail-label">Teléfono</span>
                <span class="client-detail-value">${client.telefono}</span>
            </div>
        `;
    }

    const contactName = client.nombre_contacto || client.contact_name || client.contacto || '';
    if (contactName) {
        detailsHtml += `
            <div class="client-detail">
                <span class="client-detail-label">Contacto</span>
                <span class="client-detail-value">${contactName}</span>
            </div>
        `;
    }
    
    if (client.direccion) {
        detailsHtml += `
            <div class="client-detail">
                <span class="client-detail-label">Dirección</span>
                <span class="client-detail-value">${client.direccion}</span>
            </div>
        `;
    }
    
    detailsElement.innerHTML = detailsHtml;
    display.classList.add('active');
}

function changeSelectedClient() {
    selectedClientId = null;
    document.getElementById('selectedClientDisplay').classList.remove('active');
    document.getElementById('clientSearch').focus();
}

function openAddClientModal(prefillName = '') {
    const modal = document.getElementById('clientModal');
    const modalTitle = document.getElementById('modalTitle');
    const form = document.getElementById('clientForm');
    
    modalTitle.textContent = 'Agregar Nuevo Cliente';
    form.reset();
    document.getElementById('clientId').value = '';
    
    if (prefillName) {
        document.getElementById('modalName').value = prefillName;
    }
    
    modal.classList.add('active');
    document.getElementById('modalName').focus();
}

function editClient(clientId) {
    // Convertir a número
    const numericId = parseInt(clientId);
    // Buscar en cache primero, luego en clientsDatabase con comparación flexible
    const client = clientsCache.get(clientId) || 
                   clientsCache.get(numericId) || 
                   clientsDatabase.find(c => c.customer_id == clientId);
    
    if (!client) {
        return;
    }
    
    const modal = document.getElementById('clientModal');
    const modalTitle = document.getElementById('modalTitle');
    
    modalTitle.textContent = 'Editar Cliente';
    
    document.getElementById('clientId').value = client.customer_id;
    document.getElementById('modalName').value = client.nombre || '';
    document.getElementById('modalEmail').value = client.email || '';
    document.getElementById('modalPhone').value = client.telefono || '';
    document.getElementById('modalCompany').value = client.company || '';
    document.getElementById('modalContactName').value = client.nombre_contacto || client.contact_name || client.contacto || '';
    document.getElementById('modalAddress').value = client.direccion || '';
    
    modal.classList.add('active');
    document.getElementById('modalName').focus();
}

async function saveClient(clientData) {
    const saved = await API.saveClient(clientData);
    if (!saved || !saved.ok) {
        showNotification('Error al guardar cliente: ' + (saved?.error || 'Error desconocido'), 'error');
        return;
    }

    const numericId = parseInt(saved.client.customer_id);
    
    // Update clients database and cache with new/updated client
    const idx = clientsDatabase.findIndex(c => c.customer_id == saved.client.customer_id);
    if (idx === -1) {
        clientsDatabase.unshift(saved.client);
    } else {
        clientsDatabase[idx] = saved.client;
    }
    // Actualizar también en cache con ID numérico
    clientsCache.set(numericId, saved.client);

    selectedClientId = numericId;
    displaySelectedClient(saved.client);

    showNotification('Cliente guardado correctamente', 'success');
}

// ==================== FUNCIONES DE COTIZACIONES ====================

function convertToCm(value, fromUnit) {
    return value * unitConversion[fromUnit];
}

function convertFromCm(value, toUnit) {
    return value / unitConversion[toUnit];
}

/**
 * Convierte cualquier valor a cm (igual que en el template HTML)
 */
function convertirACm(valor, unidad) {
    switch(unidad) {
        case 'cm': return valor;
        case 'in': return valor * 2.54;
        case 'ft': return valor * 30.48;
        case 'mm': return valor * 0.1;
        case 'mil': return valor * 0.00254; // 1 mil = 0.001 in
        case 'diezmil': return valor * 0.0000254; // 1 diezmil = 0.00001 in
        default: return valor;
    }
}

function isTubularSingleMeasureMode() {
    const measureModeEl = document.getElementById('measureMode');
    const mode = measureModeEl ? String(measureModeEl.value || 'standard') : 'standard';
    return mode === 'tubular_single';
}

function getTubularReferenceLength(unitType) {
    // Referencia operativa para estimar peso en tubular cuando solo se captura una medida.
    return convertFromCm(100, unitType);
}

function syncMeasureModeUI() {
    const lengthInput = document.getElementById('length');
    const lengthLabel = document.querySelector('label[for="length"]');
    const priceModeSelect = document.getElementById('priceMode');
    if (!lengthInput || !lengthLabel || !priceModeSelect) return;

    if (isTubularSingleMeasureMode()) {
        lengthInput.value = '';
        lengthInput.disabled = true;
        lengthInput.placeholder = 'No aplica (tubular)';
        lengthLabel.textContent = 'Largo (no aplica)';
        // En tubular una medida se cotiza por kg para mantener coherencia.
        priceModeSelect.value = 'kg';
        priceModeSelect.disabled = true;
    } else {
        lengthInput.disabled = false;
        lengthInput.placeholder = '0';
        lengthLabel.textContent = 'Largo';
        priceModeSelect.disabled = false;
    }
}

function calculateBagResults(width, length, gauge, price, priceMode, unitType, quantity, fuelle = 0) {
    /**
     * Calcula los resultados de una bolsa plástica
     * MEJORADA CON SOPORTE PARA FUELLE
     * @param width {number} Ancho en la unidad especificada
     * @param length {number} Largo en la unidad especificada
     * @param gauge {number} Calibre en unidades de 0.00001 pulgadas (diezmilésimas)
     * @param price {number} Precio por kg o por unidad
     * @param priceMode {string} 'kg' o 'unit'
     * @param unitType {string} 'cm', 'mm', 'in', 'ft'
     * @param quantity {number} Cantidad de bolsas
     * @param fuelle {number} Fuelle opcional en cm (para cierre)
     * @returns {object} Resultados de cálculo
     */
    
    // Convertir dimensiones a cm
    const anchoCm = convertirACm(width, unitType);
    const largoCm = convertirACm(length, unitType);
    const espesorCm = convertirACm(gauge, 'diezmil'); // Calibre siempre en diezmilésimas
    const fuelleConvertido = convertirACm(fuelle, unitType); // Fuelle en cm

    // Densidad
    const DENSIDAD = 0.92; // g/cm³

    // El fuelle se suma al ancho efectivo para el cálculo.
    const anchoEfectivoCm = anchoCm + fuelleConvertido;
    const volumeFactor = 2;
    const volumen = anchoEfectivoCm * largoCm * volumeFactor * espesorCm;

    // Peso en gramos
    const pesoGramos = volumen * DENSIDAD;

    // Bolsas por kg
    const bolsasPorKg = (pesoGramos > 0) ? 1000 / pesoGramos : 0;

    // Precio por bolsa y total - LÓGICA MEJORADA
    // Cuando priceMode = 'kg', quantity es kilos directamente
    // Cuando priceMode = 'unit', quantity es piezas
    let precioBolsa = 0;
    let precioBolsaTotal = 0;
    let pesoTotal = 0;
    
    if (priceMode === 'kg') {
        // quantity está en kilos directamente
        precioBolsa = price;  // Precio por kilo (para referencia)
        precioBolsaTotal = quantity * price;  // Total: kilos × precio por kilo
        pesoTotal = quantity;  // Directamente los kilos
    } else {
        // priceMode = 'unit', quantity es piezas
        // Calcular basado en el peso de cada pieza
        precioBolsa = (price * pesoGramos) / 1000; // Precio por pieza basado en peso
        precioBolsaTotal = precioBolsa * quantity;  // Total: piezas × precio por pieza
        pesoTotal = (pesoGramos / 1000) * quantity;  // Peso total de las piezas
    }

    const precioPorKg = priceMode === 'kg'
        ? price
        : (pesoGramos > 0 ? (precioBolsa * 1000) / pesoGramos : 0);

    // Cálculos de equivalencia para el espesor (sin mostrar en equivalencias)
    const espesorIn = espesorCm / 2.54;
    const espesorFt = espesorCm / 30.48;
    const espesorMm = espesorCm * 10;
    const espesorMil = espesorCm / 0.00254;
    const espesorDiezmil = espesorCm / 0.0000254;

    return {
        // Valores principales
        espesorCm: espesorCm,
        volumen: volumen,
        pesoGramos: pesoGramos,
        bolsasPorKg: bolsasPorKg,
        precioBolsa: precioBolsa,
        precioBolsaTotal: precioBolsaTotal,
        pesoTotal: pesoTotal,
        fuelle: fuelle,
        effectiveWidthCm: anchoEfectivoCm,
        volumeFactor: volumeFactor,
        pricePerKg: precioPorKg,
        
        // Equivalencias del espesor
        espesorIn: espesorIn,
        espesorFt: espesorFt,
        espesorMm: espesorMm,
        espesorMil: espesorMil,
        espesorDiezmil: espesorDiezmil,
        
        // Valores originales
        originalWidth: width,
        originalLength: length,
        originalUnit: unitType,
        priceMode,
        
        // Valores redondeados para display
        gaugeInCm: espesorCm,
        weightPerBagGrams: pesoGramos,
        bagsPerKg: bolsasPorKg,
        costPerBag: precioBolsa,
        costPerTotalBags: precioBolsaTotal,
        totalWeightKg: pesoTotal,
        volume: volumen
    };
}

/**
 * Formatea números con el formato mexicano estándar
 * Separador de miles: coma (,)
 * Separador decimal: punto (.)
 * Elimina ceros innecesarios al final
 * Ejemplos: 1,234.56 | 2.68 | 10,000 | 7.88
 */
function formatNumber(num, decimals = 2) {
    const numValue = Number(num) || 0;
    // Usar toFixed para asegurar los decimales
    const fixed = numValue.toFixed(decimals);
    // Eliminar ceros innecesarios al final (parseFloat elimina trailing zeros)
    const cleaned = parseFloat(fixed).toString();
    const parts = cleaned.split('.');
    // Agregar comas solo a la parte entera (separador de miles)
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    // Unir con punto decimal
    return parts.join('.');
}

/**
 * Actualiza el panel de resultados de cálculo en tiempo real
 * MEJORADA CON FUELLE Y SIN (×0.00001in)
 */
function updateCalculationDisplay() {
    const width = parseFloat(document.getElementById('width').value) || 0;
    const singleMeasureMode = isTubularSingleMeasureMode();
    const rawLength = parseFloat(document.getElementById('length').value) || 0;
    const length = singleMeasureMode ? getTubularReferenceLength(document.getElementById('unitType').value) : rawLength;
    const gauge = parseFloat(document.getElementById('gauge').value) || 0;
    const price = parseFloat(document.getElementById('price').value) || 0;
    const priceMode = document.getElementById('priceMode').value;
    const unitType = document.getElementById('unitType').value;
    const quantity = 1; // Cantidad fija
    
    // Fuelle opcional
    const useFuellCheckbox = document.getElementById('useFuelleCheckbox');
    const fuelleInput = document.getElementById('fuelle');
    let fuelle = 0;
    if (useFuellCheckbox && useFuellCheckbox.checked && fuelleInput) {
        fuelle = parseFloat(fuelleInput.value) || 0;
    }
    
    // Si falta algún valor requerido, no mostrar cálculos
    if (!width || (!singleMeasureMode && !rawLength) || !gauge || !price) {
        document.getElementById('resultEspesor').textContent = '-- cm';
        document.getElementById('resultVolumen').textContent = '-- cm³';
        document.getElementById('resultPeso').textContent = '-- g';
        document.getElementById('resultBolsasKg').textContent = '--';
        document.getElementById('resultPrecioBolsa').textContent = '-- $';
        document.getElementById('resultPrecioKg').textContent = '-- $/kg';
        document.getElementById('resultEquivalencias').textContent = '';
        return;
    }
    
    // Realizar cálculos CON FUELLE
    const results = calculateBagResults(width, length, gauge, price, priceMode, unitType, quantity, fuelle);
    
    // FORMATO MEJORADO
    document.getElementById('resultEspesor').textContent = results.espesorCm.toFixed(6) + ' cm';
    document.getElementById('resultVolumen').textContent = formatNumber(results.volumen, 2) + ' cm³';
    document.getElementById('resultPeso').textContent = formatNumber(results.pesoGramos, 4) + ' g';
    document.getElementById('resultBolsasKg').textContent = formatNumber(results.bolsasPorKg, 2);
    document.getElementById('resultPrecioBolsa').textContent = '$' + formatNumber(results.precioBolsa, 4);
    document.getElementById('resultPrecioKg').textContent = '$' + formatNumber(results.pricePerKg, 4) + '/kg';
    
    // Equivalencias SIN (×0.00001 in)
    const equivalenciasText = `
        <strong>Equivalencias de espesor:</strong> 
        ${results.espesorIn.toFixed(6)} in • 
        ${results.espesorFt.toFixed(6)} ft • 
        ${results.espesorMm.toFixed(4)} mm • 
        ${results.espesorMil.toFixed(2)} mil
    ` + (singleMeasureMode ? `<br><strong>Modo tubular:</strong> largo de referencia ${formatNumber(length, 1)} ${unitType}` : '');
    
    document.getElementById('resultEquivalencias').innerHTML = equivalenciasText;
}

async function addQuotation() {
    if (!selectedClientId) {
        showNotification('Por favor selecciona un cliente primero', 'error');
        document.getElementById('clientSearch').focus();
        return;
    }
    
    // Buscar en cache primero, luego en clientsDatabase (comparación flexible por tipos)
    const clientFromCache = clientsCache.get(selectedClientId);
    const clientFromDb = clientsDatabase.find(c => c.customer_id == selectedClientId);
    const client = clientFromCache || clientFromDb;
    
    if (!client) {
        showNotification('Cliente no encontrado', 'error');
        return;
    }
    
    const quoteNumber = document.getElementById('quoteNumber').value.trim();
    const quoteNotes = document.getElementById('quoteNotes').value.trim();
    const width = parseFloat(document.getElementById('width').value) || 0;
    const measureMode = (document.getElementById('measureMode')?.value || 'standard');
    const singleMeasureMode = measureMode === 'tubular_single';
    const unitType = document.getElementById('unitType').value;
    const rawLength = parseFloat(document.getElementById('length').value) || 0;
    const length = singleMeasureMode ? getTubularReferenceLength(unitType) : rawLength;
    const gauge = parseFloat(document.getElementById('gauge').value) || 0;
    const price = parseFloat(document.getElementById('price').value) || 0;
    const priceMode = document.getElementById('priceMode').value;
    const bagTypeInput = document.getElementById('bagType');
    const bagType = (bagTypeInput?.value || '').trim();
    const quantity = parseFloat(document.getElementById('quantity').value) || 1;
    
    // Fuelle opcional
    const useFuelleCheckbox = document.getElementById('useFuelleCheckbox');
    let fuelle = 0;
    if (useFuelleCheckbox && useFuelleCheckbox.checked) {
        fuelle = parseFloat(document.getElementById('fuelle').value) || 0;
    }
    
    if (!quoteNumber) {
        showNotification('Error: número de cotización inválido', 'error');
        return;
    }
	
    if (!bagType) {
        showNotification('Por favor especifica el tipo de bolsa', 'error');
        if (bagTypeInput) {
            bagTypeInput.focus();
            bagTypeInput.reportValidity();
        }
        return;
    }
    
    if (width <= 0 || (!singleMeasureMode && rawLength <= 0) || gauge <= 0) {
        showNotification('Por favor ingresa valores válidos (ancho, largo y calibre)', 'error');
        return;
    }

    if (singleMeasureMode && priceMode !== 'kg') {
        showNotification('Para tubular (una medida) selecciona precio por kilo.', 'warning');
        document.getElementById('priceMode').value = 'kg';
        return;
    }
    
    // Calcular resultados CON FUELLE
    const results = calculateBagResults(width, length, gauge, price, priceMode, unitType, quantity, fuelle);
    
    // Crear objeto de cotización en borrador
    const draftQuotation = {
        id: null,  // No tiene ID hasta guardarse en BD
        client_id: selectedClientId,
        client_name: client.nombre,
        quote_number: quoteNumber,
        quote_notes: quoteNotes,
        width,
        length,
        raw_length: rawLength,
        measure_mode: measureMode,
        gauge,
        price,
        bag_type: bagType,
        price_mode: priceMode,
        unit_type: unitType,
        quantity,
        fuelle,  // NUEVO: incluir fuelle
        results,
        date: new Date().toLocaleDateString('es-MX'),
        isDraft: true
    };
    
    // Si estamos editando, reemplazar el borrador existente
    if (editingDraftIndex !== null) {
        draftQuotations[editingDraftIndex] = draftQuotation;
        editingDraftIndex = null;
        
        // Restaurar texto del botón
        const addBtnText = document.getElementById('addBtnText');
        if (addBtnText) {
            addBtnText.textContent = 'Agregar a Lista';
        }
        
        showNotification(`Cotización actualizada`, 'success');
    } else {
        // Agregar como nuevo borrador
        draftQuotations.unshift(draftQuotation);
        showNotification(`Producto agregado a cotización ${draftQuotation.quote_number}`, 'success');
    }
    
    // NO incrementar el folio - mantener el mismo para agregar más productos a la misma cotización
    // El folio solo se incrementará después de guardar todo
    
    // Limpiar form para agregar el siguiente producto
    document.getElementById('width').value = '';
    document.getElementById('length').value = '';
    document.getElementById('gauge').value = '';
    document.getElementById('price').value = '';
    document.getElementById('quantity').value = '1';
    document.getElementById('fuelle').value = '';
    // Mantener el cliente y folio seleccionado para seguir agregando productos
    
    updateQuotationsList();
}

function updateQuotationsList() {
    const container = document.getElementById('quotationsList');
    if (!container) return;

    let emptyState = document.getElementById('emptyState');
    if (!emptyState) {
        emptyState = document.createElement('div');
        emptyState.id = 'emptyState';
        emptyState.className = 'empty-state';
        emptyState.innerHTML = `
            <div class="empty-state-icon">📋</div>
            <h3>No hay cotizaciones en lista</h3>
            <p>Agrega cotizaciones usando el formulario</p>
        `;
    }

    if (draftQuotations.length === 0) {
        container.innerHTML = '';
        container.appendChild(emptyState);
        return;
    }

    container.innerHTML = '';
    
    const unitSymbols = {
        'cm': 'cm',
        'mm': 'mm',
        'in': 'in',
        'ft': 'ft'
    };
    
    // Mostrar solo cotizaciones en borrador
    draftQuotations.forEach((q, index) => {
        const result = q.results;
        const item = document.createElement('div');
        item.className = 'quotation-item';
        item.style.borderLeftColor = '#f39c12';  // Naranja para borradores
        
        item.innerHTML = `
            <div class="quotation-header">
                <div style="display: flex; gap: 10px; align-items: center;">
                    <div class="quotation-client">${q.client_name}</div>
                    <span style="background: #f39c12; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: bold;">BORRADOR</span>
                </div>
                <div class="quotation-date">${q.date}</div>
            </div>
            <div style="font-size: 14px; color: #666; margin-bottom: 5px;">
                <strong>${q.quote_number}</strong>
                ${q.quote_notes ? ` • ${q.quote_notes}` : ''}
            </div>
            
            <div class="quotation-details">
                <div class="detail-box">
                    Dimensiones
                    <span class="detail-value">
                        ${q.measure_mode === 'tubular_single'
                            ? `${formatNumber((Number(q.width) || 0) + (Number(q.fuelle) || 0), 1)} ${unitSymbols[q.unit_type]} (tubular)`
                            : `${formatNumber((Number(q.width) || 0) + (Number(q.fuelle) || 0), 1)} × ${formatNumber(q.length, 1)} ${unitSymbols[q.unit_type]}`}
                    </span>
                </div>
                <div class="detail-box">
                    Tipo
                    <span class="detail-value">
                        ${q.bag_type || 'SIN TIPO'}
                    </span>
                </div>
                <div class="detail-box">
                    Calibre
                    <span class="detail-value">
                        ${q.gauge} (×0.00001 in)
                    </span>
                </div>
                <div class="detail-box">
                    Cantidad
                    <span class="detail-value">
                        ${formatNumber(q.quantity, 0)} ${q.price_mode === 'kg' ? 'kg' : 'pza'}
                    </span>
                </div>
                <div class="detail-box">
                    Peso/ud
                    <span class="detail-value">
                        ${formatNumber(result.weightPerBagGrams, 2)} g
                    </span>
                </div>
                <div class="detail-box">
                    Precio/kg
                    <span class="detail-value">
                        $${formatNumber(result.pricePerKg, 4)}
                    </span>
                </div>
                <div class="detail-box">
                    Costo total
                    <span class="detail-value">
                        $${formatNumber(result.costPerTotalBags, 2)}
                    </span>
                </div>
            </div>
            
            <div class="quotation-actions">
                <button class="action-btn" onclick="editDraftQuotation(${index})">
                    <span>✏️</span> Editar
                </button>
                <button class="action-btn" onclick="deleteDraftQuotation(${index})">
                    <span>🗑️</span> Eliminar
                </button>
            </div>
        `;
        
        container.appendChild(item);
    });
}

// ==================== FUNCIONES DE IMPRESIÓN PDF ====================

function printQuotation(id) {
    const quotation = quotations.find(q => q.id === id);
    if (!quotation) return;
    
    // Detectar si es cotización nueva (con productos) o antigua
    const isMultiProduct = quotation.products && Array.isArray(quotation.products) && quotation.products.length > 0;
    
    if (isMultiProduct) {
        // Usar la función de PDF combinado para cotizaciones nuevas
        generateCombinedPDF(quotation, { saveToServer: false, download: true });
    } else {
        // Generar PDF antiguo para cotizaciones con estructura antigua
        generateSingleProductPDF(quotation);
    }
}

function escapeHtml(value) {
    if (value === null || value === undefined) return '';
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function nl2brSafe(value) {
    return escapeHtml(value).replace(/\n/g, '<br>');
}

function generateSingleProductPDF(quotation) {
    if (!quotation || !quotation.results) return;

    const legacyProduct = {
        width: Number(quotation.width) || 0,
        length: Number(quotation.length) || 0,
        gauge: Number(quotation.gauge) || 0,
        bagType: quotation.bag_type || quotation.bagType || '',
        unitType: quotation.unit_type || 'cm',
        priceMode: quotation.price_mode || 'kg',
        quantity: Number(quotation.quantity) || 1,
        fuelle: Number(quotation.fuelle) || 0,
        results: quotation.results
    };

    const normalizedQuotation = {
        ...quotation,
        products: [legacyProduct],
        quote_notes: quotation.quote_notes || quotation.quoteNotes || ''
    };

    generateCombinedPDF(normalizedQuotation, {
        saveToServer: false,
        download: true,
        fileName: `Cotizacion_${quotation.quote_number || 'sin_numero'}.pdf`
    });
}

async function duplicateQuotation(id) {
    try {
        const resp = await API.duplicateQuotation(id);
        if (!resp || !resp.ok) {
            showNotification('Error al duplicar', 'error');
            return;
        }
        
        const newQuote = resp.quotation;
        quotations.unshift(newQuote);
        quotationCounter = Math.max(quotationCounter, newQuote.id + 1);
        showNotification(`Cotización duplicada. Consulta el historial en Ventas para verla.`, 'success');
    } catch (e) {

        showNotification('Error al duplicar', 'error');
    }
}

async function deleteQuotation(id) {
    if (!confirm('¿Estás seguro de desactivar esta cotización del historial?')) return;
    
    try {
        const resp = await API.deleteQuotation(id);
        if (!resp || !resp.ok) {
            showNotification('Error al desactivar', 'error');
            return;
        }
        
        quotations = quotations.filter(q => q.id !== id);
        showNotification('Cotización desactivada del historial', 'success');
    } catch (e) {

        showNotification('Error al desactivar', 'error');
    }
}

function clearAllQuotations() {
    if (draftQuotations.length === 0) {
        showNotification('No hay cotizaciones en la lista para limpiar', 'warning');
        return;
    }
    
    if (confirm(`¿Eliminar ${draftQuotations.length} cotización(es) de la lista?`)) {
        draftQuotations = [];
        updateQuotationsList();
        showNotification('Lista de cotizaciones limpiada', 'info');
    }
}

function clearForm() {
    document.getElementById('width').value = '';
    document.getElementById('length').value = '';
    document.getElementById('gauge').value = '';
    document.getElementById('price').value = '';
    document.getElementById('quantity').value = '1';
    document.getElementById('quoteNotes').value = '';
    document.getElementById('bagType').value = '';
    document.getElementById('fuelle').value = '';
    const measureModeEl = document.getElementById('measureMode');
    if (measureModeEl) measureModeEl.value = 'standard';
    
    // Desmarcar checkbox de fuelle y ocultar el input
    const useFuelleCheckbox = document.getElementById('useFuelleCheckbox');
    const fuelleInput = document.getElementById('fuelle');
    if (useFuelleCheckbox) {
        useFuelleCheckbox.checked = false;
    }
    if (fuelleInput) {
        fuelleInput.style.display = 'none';
    }
    
    // Cancelar cualquier edición en progreso
    editingDraftIndex = null;
    
    // Restaurar texto del botón
    const addBtnText = document.getElementById('addBtnText');
    if (addBtnText) {
        addBtnText.textContent = 'Agregar a Lista';
    }
    
    // Actualizar el panel de cálculos
    syncMeasureModeUI();
    updateCalculationDisplay();
}

function convertUnits() {
    // Verificar que los elementos existen antes de acceder a ellos
    const convertValueEl = document.getElementById('convertValue');
    const convertFromEl = document.getElementById('convertFrom');
    const convertToEl = document.getElementById('convertTo');
    const conversionResultEl = document.getElementById('conversionResult');
    
    // Si los elementos no existen, salir silenciosamente
    if (!convertValueEl || !convertFromEl || !convertToEl) {
        return;
    }
    
    const value = parseFloat(convertValueEl.value);
    const fromUnit = convertFromEl.value;
    const toUnit = convertToEl.value;
    
    if (isNaN(value)) {
        showNotification('Valor numérico inválido', 'warning');
        return;
    }
    
    const valueInCm = convertToCm(value, fromUnit);
    const convertedValue = convertFromCm(valueInCm, toUnit);
    
    const unitSymbols = {
        'cm': 'cm',
        'mm': 'mm',
        'in': 'in',
        'ft': 'ft'
    };
    
    if (conversionResultEl) {
        conversionResultEl.textContent = 
            `Resultado: ${formatNumber(convertedValue, 4)} ${unitSymbols[toUnit]}`;
    }
}

// ==================== FUNCIONES PARA BORRADORES ====================

function editDraftQuotation(index) {
    const draft = draftQuotations[index];
    if (!draft) {
        showNotification('Borrador no encontrado', 'error');
        return;
    }
    
    // Marcar que estamos editando
    editingDraftIndex = index;
    
    // Cambiar texto del botón
    const addBtnText = document.getElementById('addBtnText');
    if (addBtnText) {
        addBtnText.textContent = 'Actualizar Cotización';
    }
    
    // Rellenar el formulario con los datos del borrador
    document.getElementById('quoteNumber').value = draft.quote_number;
    document.getElementById('quoteNotes').value = draft.quote_notes;
    document.getElementById('bagType').value = draft.bag_type || '';
    document.getElementById('width').value = draft.width;
    document.getElementById('length').value = draft.raw_length ?? draft.length;
    const measureModeEl = document.getElementById('measureMode');
    if (measureModeEl) measureModeEl.value = draft.measure_mode || 'standard';
    document.getElementById('gauge').value = draft.gauge;
    document.getElementById('price').value = draft.price;
    document.getElementById('priceMode').value = draft.price_mode;
    document.getElementById('unitType').value = draft.unit_type;
    document.getElementById('quantity').value = draft.quantity || 1;
    
    // Seleccionar el cliente
    selectedClientId = draft.client_id;
    const client = clientsCache.get(draft.client_id) || clientsDatabase.find(c => c.customer_id == draft.client_id);
    if (client) {
        displaySelectedClient(client);
    }
    
    // Actualizar el panel de cálculos
    syncMeasureModeUI();
    updateCalculationDisplay();
    
    showNotification('Editando cotización - presiona "Actualizar Cotización" para guardar cambios', 'info');
    
    // Scroll al formulario
    document.querySelector('.panel h2').scrollIntoView({ behavior: 'smooth' });
}

function deleteDraftQuotation(index) {
    if (!confirm('¿Eliminar esta cotización de la lista?')) return;
    
    draftQuotations.splice(index, 1);
    updateQuotationsList();
    showNotification('Cotización eliminada de la lista', 'success');
}

async function saveAllAndGeneratePDF() {
    if (draftQuotations.length === 0) {
        showNotification('No hay cotizaciones en la lista para guardar', 'warning');
        return;
    }
    
    showNotification(`Guardando cotización con ${draftQuotations.length} producto(s) en base de datos...`, 'info');
    
    // Validar que todos los productos tengan el mismo cliente
    const firstClientId = draftQuotations[0].client_id;
    const sameClient = draftQuotations.every(d => d.client_id == firstClientId);
    
    if (!sameClient) {
        showNotification('Todos los productos deben ser para el mismo cliente', 'error');
        return;
    }
    
    const isEditingMode = !!window.editingQuotationId;

    // En edición conservar el folio actual; en alta nueva pedir el siguiente folio
    let quoteNumber = '';
    if (isEditingMode) {
        quoteNumber = String(document.getElementById('quoteNumber').value || '').trim();
        if (!quoteNumber) {
            showNotification('Error: número de cotización inválido', 'error');
            return;
        }
    } else {
        try {
            const resp = await API.getNextQuoteNumber();
            if (resp && resp.ok && resp.nextQuoteNumber) {
                quoteNumber = resp.nextQuoteNumber;
            } else {
                showNotification('Error al obtener número de cotización', 'error');
                return;
            }
        } catch (e) {
            showNotification('Error al obtener número de cotización', 'error');
            return;
        }
    }
    
    // Construir array de productos - SIMPLIFICADO
    const products = [];
    for (let i = 0; i < draftQuotations.length; i++) {
        const draft = draftQuotations[i];

        const draftMeasureMode = String(draft.measure_mode || 'standard');
        const draftUnitType = String(draft.unit_type || 'cm');
        const draftBagType = String(draft.bag_type || '').trim();
        const draftRawLength = Number(draft.raw_length ?? draft.length) || 0;
        const draftLength = draftMeasureMode === 'tubular_single'
            ? getTubularReferenceLength(draftUnitType)
            : draftRawLength;
        
        // Validar que todos los datos estén presentes antes de enviar
        if (!draft.width || !draftLength || !draft.gauge || !draft.price || !draftBagType) {
            showNotification('Datos incompletos en uno de los productos', 'error');
            return;
        }
        
        // Limpiar y preparar datos - INCLUYET FUELLE
        const draftResults = draft.results || calculateBagResults(
            Number(draft.width) || 0,
            Number(draftLength) || 0,
            Number(draft.gauge) || 0,
            Number(draft.price) || 0,
            String(draft.price_mode || 'kg'),
            draftUnitType,
            Number(draft.quantity) || 1,
            Number(draft.fuelle) || 0
        );

        const product = {
            width: Number(draft.width) || 0,
            length: Number(draftLength) || 0,
            measureMode: draftMeasureMode,
            gauge: Number(draft.gauge) || 0,
            price: Number(draft.price) || 0,
            bagType: draftBagType,
            priceMode: String(draft.price_mode || 'kg'),
            unitType: draftUnitType,
            quantity: Number(draft.quantity) || 1,
            fuelle: Number(draft.fuelle) || 0,
            results: draftResults
        };
        
        // Validar que no haya NaN
        if (isNaN(product.width) || isNaN(product.length) || isNaN(product.gauge) || isNaN(product.price)) {
            showNotification('Valores numéricos inválidos en producto ' + (i + 1), 'error');
            return;
        }
        
        products.push(product);
    }
    
    // Construir payload limpio
    const payload = {
        clientId: parseInt(firstClientId),
        quoteNumber: String(quoteNumber),
        quoteNotes: String(draftQuotations[0].quote_notes || ''),
        products: products
    };
    
    // Si estamos editando, agregar el ID
    if (window.editingQuotationId) {
        payload.id = window.editingQuotationId;
    }
    
    // Guardar o actualizar cotización
    try {
        let resp;
        if (window.editingQuotationId) {
            showNotification('Actualizando cotización en base de datos...', 'info');
            resp = await API.updateQuotation(payload);
        } else {
            showNotification(`Guardando cotización con ${draftQuotations.length} producto(s) en base de datos...`, 'info');
            resp = await API.saveQuotation(payload);
        }
        
        // Validar que la respuesta sea un objeto válido
        if (!resp || typeof resp !== 'object') {
            showNotification('Error: Respuesta inválida del servidor', 'error');
            return;
        }
        
        if (resp.ok) {
            const isEditing = !!window.editingQuotationId;
            const successMsg = isEditing ? 'Cotización actualizada exitosamente' : 'Cotización guardada exitosamente';
            showNotification(successMsg, 'success');
            
            // Agregar a historial solo si es una nueva cotización
            if (!isEditing) {
                quotations.unshift(resp.quotation);
            }
            
            // Limpiar lista de borradores
            draftQuotations = [];
            
            // Actualizar vistas
            updateQuotationsList();
            
            // Si estábamos editando, limpiar el estado de edición
            if (isEditing) {
                window.editingQuotationId = null;
                
                // Limpiar la URL del parámetro edit
                window.history.replaceState({}, document.title, window.location.pathname);
                
                // Restaurar interfaz
                const addBtn = document.getElementById('addQuotationBtn');
                if (addBtn) {
                    addBtn.innerHTML = '<span>➕</span> <span id="addBtnText">Agregar a Lista</span>';
                }
                
                // Mostrar búsqueda de cliente nuevamente
                const clientSearch = document.getElementById('clientSearch');
                const selectedDisplay = document.getElementById('selectedClientDisplay');
                if (clientSearch) clientSearch.style.display = 'block';
                if (selectedDisplay) selectedDisplay.style.display = 'none';
                
                // Limpiar cliente seleccionado
                selectedClientId = null;
                
                // Limpiar el formulario
                clearForm();
            }
            
            // Actualizar el número de folio en el formulario
            const nextResp = await API.getNextQuoteNumber();
            if (nextResp && nextResp.ok && nextResp.nextQuoteNumber) {
                const nextNumber = nextResp.nextQuoteNumber;
                document.getElementById('quoteNumber').value = nextNumber;
                
                // Actualizar contador basado en el número del servidor
                const match = nextNumber.match(/(\d+)/);
                if (match) {
                    quotationCounter = parseInt(match[1]);
                }
            }
            
            // Generar PDF y guardar en servidor
            setTimeout(() => {
                generateCombinedPDF(resp.quotation, { saveToServer: true, download: true });
            }, 500);
        } else {
            const errorMsg = resp.error || 'Error desconocido';
            showNotification('Error al guardar: ' + errorMsg, 'error');
        }
    } catch (e) {
        showNotification('Error al guardar cotización: ' + e.message, 'error');
    }
}

function buildPdfFileName(quotation) {
    const rawDate = quotation.created_at || quotation.date || '';
    const parsed = rawDate ? new Date(rawDate) : new Date();
    const datePart = isNaN(parsed.getTime()) ? new Date().toISOString().slice(0, 10) : parsed.toISOString().slice(0, 10);
    return `${quotation.quote_number}_${datePart}.pdf`;
}

async function uploadPdfToServer(blob, fileName, quoteId) {
    try {
        const formData = new FormData();
        formData.append('pdf', blob, fileName);
        formData.append('fileName', fileName);
        if (quoteId) {
            formData.append('quoteId', String(quoteId));
        }

        const resp = await fetch(apiUrl('/app/models/api/quotation-pdf-upload.php'), {
            method: 'POST',
            body: formData
        });

        const data = await resp.json();
        if (!data || !data.ok) {
        }
    } catch (e) {
    }
}

function generateCombinedPDF(quotation, options = {}) {
    if (!quotation || !quotation.products || quotation.products.length === 0) {
        return;
    }
    
    const fechaActual = new Date();
    const fechaVencimiento = new Date();
    fechaVencimiento.setDate(fechaVencimiento.getDate() + (Number(quotationFormat.quoteValidityDays) || 35));

    let totalGeneral = 0;
    const ivaRate = Number(quotationFormat.ivaRate) || 0;
    const notes = quotation.quote_notes || quotation.quoteNotes || '';
    const clientId = quotation.client_id || quotation.clientId || '--';
    const logoHtml = quotationFormat.logoBase64
        ? `<img src="${quotationFormat.logoBase64}" alt="Logo" onerror="this.style.display='none'">`
        : '<img src="/assets/img/logos/logo_plasticos_universales.png" alt="Plásticos Universales" onerror="this.style.display=\'none\'">';
    const termsLines = String(quotationFormat.termsText || '')
        .split('\n')
        .map(line => line.trim())
        .filter(Boolean);

    let productosRows = '';
    let productCount = 0;
    quotation.products.forEach((product) => {
        productCount += 1;
        const result = product.results || {};
        const productUnitType = product.unit_type || product.unitType || 'cm';
        const productPriceMode = product.price_mode || product.priceMode || 'kg';
        const productBagType = String(product.bag_type || product.bagType || '').trim() || 'SIN TIPO';
        const productMeasureMode = String(product.measure_mode || product.measureMode || 'standard');
        const anchoConFuelle = (Number(product.width) || 0) + (Number(product.fuelle) || 0);
        const productLength = productMeasureMode === 'tubular_single'
            ? getTubularReferenceLength(productUnitType)
            : (Number(product.length) || 0);
        const pricePerKg = Number(result.pricePerKg) || (Number(result.pesoGramos) > 0 ? ((Number(result.costPerBag) || 0) * 1000) / Number(result.pesoGramos) : 0);
        const descripcionMedidas = productMeasureMode === 'tubular_single'
            ? `${formatNumber(anchoConFuelle, 1)} ${productUnitType.toUpperCase()} TUBULAR`
            : `${formatNumber(anchoConFuelle, 1)}X${formatNumber(productLength, 1)} ${productUnitType.toUpperCase()}`;
        const descripcion = `${productBagType} ${descripcionMedidas} C.${formatNumber(product.gauge, 0)}`;

        const precioUnitario = productPriceMode === 'kg'
            ? (Number(product.price) || Number(result.pricePerKg) || pricePerKg)
            : (Number(result.costPerBag) || 0);
        const subtotalLinea = Number(result.costPerTotalBags) || 0;

        productosRows += `
            <tr>
                <td class="col-desc">${escapeHtml(descripcion)}</td>
                <td class="col-price">$ ${formatNumber(precioUnitario, 2)}</td>
                <td class="col-unit">${productPriceMode === 'kg' ? 'KG' : 'PZA'}</td>
                <td class="col-qty">${formatNumber(product.quantity, 0)}</td>
                <td class="col-tax">X</td>
                <td class="col-total">$ ${formatNumber(subtotalLinea, 2)}</td>
            </tr>
        `;

        totalGeneral += subtotalLinea;
    });

    // Mantener altura visual de la tabla como en el formato de referencia.
    const minRows = 26;
    const emptyRows = Math.max(0, minRows - productCount);
    for (let i = 0; i < emptyRows; i += 1) {
        productosRows += `
            <tr>
                <td class="col-desc">&nbsp;</td>
                <td class="col-price">&nbsp;</td>
                <td class="col-unit">&nbsp;</td>
                <td class="col-qty">&nbsp;</td>
                <td class="col-tax">&nbsp;</td>
                <td class="col-total">&nbsp;</td>
            </tr>
        `;
    }

    const totalImpuestos = totalGeneral * (ivaRate / 100);
    const otros = 0;
    const totalFinal = totalGeneral + totalImpuestos + otros;

    const element = document.createElement('div');
    element.style.cssText = 'font-family: Arial, Helvetica, sans-serif; background: #fff; margin: 0; padding: 0;';

    element.innerHTML = `
        <div style="padding: 9mm 9mm 7mm 9mm; background:#fff;">
            <style>
                .cot-wrap { width: 100%; color: #111; background: #fff; }
                .top-logo { margin-bottom: 3px; }
                .logo-box img { width: auto; height: auto; max-width: 300px; max-height: 95px; object-fit: contain; object-position: left center; display: block; }
                .meta-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 5px; gap: 10px; }
                .company-block { flex: 1; }
                .company-meta { font-family: Arial, sans-serif; font-size: 10px; line-height: 1.28; white-space: pre-line; }
                .quote-right { width: 168px; margin-top: 14px; }
                .quote-caption { font-family: 'Trebuchet MS', sans-serif; font-size: 16px; font-weight: 700; text-align: center; margin-bottom: 2px; text-transform: uppercase; }
                .quote-box { width: 168px; border-collapse: collapse; font-family: 'Trebuchet MS', sans-serif; font-size: 10px; }
                .quote-box td { border: 1px solid #444; padding: 2px 3px; white-space: normal; overflow-wrap: break-word; }
                .quote-box .label { width: 56%; font-weight: 700; text-transform: uppercase; }
                .quote-box .value { width: 44%; text-align: center; }
                .client-block { margin: 3px 0 4px 0; font-size: 9px; line-height: 1.18; text-transform: uppercase; }
                .client-title { font-weight: 700; }
                .products { width: 100%; border-collapse: collapse; table-layout: fixed; }
                .products th { background: #666; color: #fff; border: 1px solid #555; font-family: Arial, sans-serif; font-size: 8px; font-weight: 700; text-transform: uppercase; padding: 1px 2px; line-height: 1.05; }
                .products td { border-left: 1px solid #888; border-right: 1px solid #888; border-bottom: 1px solid #d7d7d7; font-family: Arial, sans-serif; font-size: 9.5px; padding: 0 2px; height: 12px; line-height: 1.15; }
                .products tr:nth-child(even) td { background: #f2f2f2; }
                .products .col-desc { width: 49%; }
                .products .col-price { width: 13%; text-align: right; }
                .products .col-unit { width: 10%; text-align: center; }
                .products .col-qty { width: 10%; text-align: center; }
                .products .col-tax { width: 8%; text-align: center; font-weight: 700; }
                .products .col-total { width: 10%; text-align: right; font-weight: 700; }
                .bottom-row { display: flex; gap: 8px; margin-top: 8px; align-items: flex-start; }
                .terms-wrap { flex: 1; border: 1px solid #b4b4b4; min-height: 102px; background: #fff; }
                .terms-title { background: #666; border-top: 2px solid #b93a3a; color: #fff; text-align: center; font-size: 8px; font-weight: 700; padding: 2px 0; text-transform: uppercase; }
                .terms-body { font-size: 7px; line-height: 1.28; padding: 4px 6px; }
                .client-sign { font-size: 8px; margin-top: 7px; }
                .totals-wrap { width: 194px; border-collapse: collapse; font-size: 8.6px; margin-top: 2px; }
                .totals-wrap td { padding: 0; line-height: 1.15; }
                .totals-wrap td:nth-child(1) { width: 60%; text-align: left; }
                .totals-wrap td:nth-child(2) { width: 3%; text-align: right; font-weight: 700; }
                .totals-wrap td:nth-child(3) { width: 37%; text-align: right; font-weight: 700; }
                .totals-wrap .grand-total td { background: #d9e5f7; font-size: 10.8px; font-weight: 700; padding-top: 2px; padding-bottom: 2px; }
                .footer-note { text-align: center; margin-top: 8px; font-size: 7px; color: #333; }
            </style>

            <div class="cot-wrap">
                <div class="top-logo"><div class="logo-box">${logoHtml}</div></div>

                <div class="meta-row">
                    <div class="company-block">
                        <div class="company-meta">${nl2brSafe(quotationFormat.companyAddress)}<br>${nl2brSafe(quotationFormat.companyPhone)}</div>
                    </div>
                    <div class="quote-right">
                        <div class="quote-caption">COTIZACIÓN</div>
                        <table class="quote-box">
                            <tr><td class="label">FECHA</td><td class="value">${fechaActual.toLocaleDateString('es-MX')}</td></tr>
                            <tr><td class="label">CLIENTE ID</td><td class="value">${escapeHtml(clientId)}</td></tr>
                            <tr><td class="label">VALIDO HASTA</td><td class="value">${fechaVencimiento.toLocaleDateString('es-MX')}</td></tr>
                        </table>
                    </div>
                </div>

                <div class="client-block">
                    <div class="client-title">CLIENTE</div>
                    <div><strong>${escapeHtml(quotation.client_name || 'N/A')}</strong></div>
                    ${notes ? `<div>${escapeHtml(notes)}</div>` : ''}
                </div>

                <table class="products">
                    <tr>
                        <th class="col-desc">DESCRIPCIÓN</th>
                        <th style="width:13%; text-align:right;">PRECIO UNIT.</th>
                        <th style="width:10%; text-align:center;">UNIDAD</th>
                        <th style="width:10%; text-align:center;">CANT.</th>
                        <th style="width:8%; text-align:center;">IMPUESTOS</th>
                        <th style="width:10%; text-align:right;">TOTAL</th>
                    </tr>
                    ${productosRows}
                </table>

                <div class="bottom-row">
                    <div style="flex:1;">
                        <div class="terms-wrap">
                            <div class="terms-title">TERMINOS Y CONDICIONES</div>
                            <div class="terms-body">${termsLines.map(line => escapeHtml(line)).join('<br>')}</div>
                        </div>
                        <div class="client-sign">Nombre del cliente</div>
                    </div>
                    <table class="totals-wrap">
                        <tr><td>Subtotal</td><td>$</td><td>${formatNumber(totalGeneral, 2)}</td></tr>
                        <tr><td>Imponible</td><td>$</td><td>${formatNumber(totalGeneral, 2)}</td></tr>
                        <tr><td>Impuesto %</td><td></td><td>${formatNumber(ivaRate, 2)}%</td></tr>
                        <tr><td>Total Impuesto $</td><td>$</td><td>${formatNumber(totalImpuestos, 2)}</td></tr>
                        <tr><td>Otros</td><td>$</td><td>${formatNumber(otros, 2)}</td></tr>
                        <tr class="grand-total"><td>TOTAL</td><td>$</td><td>${formatNumber(totalFinal, 2)}</td></tr>
                    </table>
                </div>

                <div class="footer-note">Si usted tiene alguna pregunta sobre esta cotizacion, por favor pongase en contacto con nosotros</div>
            </div>
        </div>
    `;
    
    // Configurar html2pdf para CARTA
    const fileName = options.fileName || buildPdfFileName(quotation);
    const opt = {
        margin: 8,
        filename: fileName,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { orientation: 'portrait', unit: 'mm', format: 'letter' }
    };

    // Generar PDF una sola vez, subir y descargar
    const worker = html2pdf().set(opt).from(element).toPdf();
    worker.get('pdf').then(pdf => {
        const blob = pdf.output('blob');
        if (options.saveToServer) {
            uploadPdfToServer(blob, fileName, quotation.id);
        }
        if (options.download !== false) {
            pdf.save(fileName);
            showNotification('PDF generado exitosamente', 'success');
        }
    });
}

// ==================== UTILIDADES ====================

function showNotification(message, type = 'info') {
    const existing = document.querySelector('.notification');
    if (existing) existing.remove();
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        z-index: 1000;
        animation: slideIn 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    `;
    
    const colors = {
        'success': '#6FB23F',
        'warning': '#FF9800',
        'error': '#F44336',
        'info': '#2196F3'
    };
    
    notification.style.backgroundColor = colors[type] || colors.info;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ==================== FUNCIONES PAR EDICIÓN DE COTIZACIONES ====================

/**
 * Cargar una cotización existente para editar
 */
async function loadQuotationForEdit(quotationId) {
    try {
        const response = await API.getQuotation(quotationId);
        
        if (!response.ok) {
            showNotification('Error al cargar la cotización: ' + (response.error || 'Desconocido'), 'error');
            return false;
        }
        
        const quotation = response.quotation;
        
        if (quotation.client_id) {
            selectedClientId = quotation.client_id;
            document.getElementById('selectedClientName').textContent = quotation.client_name;
            document.getElementById('selectedClientDetails').innerHTML = `
                <div><strong>Email:</strong> ${quotation.client_email || ''}</div>
                <div><strong>Teléfono:</strong> ${quotation.client_phone || ''}</div>
                <div><strong>Empresa:</strong> ${quotation.client_company || ''}</div>
            `;
            document.getElementById('selectedClientDisplay').style.display = 'block';
            document.getElementById('clientSearch').style.display = 'none';
            document.getElementById('clientResults').innerHTML = '';
        }
        
        // Cargar número de cotización
        document.getElementById('quoteNumber').value = quotation.quote_number;
        
        // Cargar observaciones
        document.getElementById('quoteNotes').value = quotation.quote_notes || '';
        
        // Cargar productos en draftQuotations con el formato que usa la UI (snake_case)
        draftQuotations = (quotation.products || []).map(product => {
            const unitType = product.unitType || product.unit_type || 'cm';
            const priceMode = product.priceMode || product.price_mode || 'kg';
            const quantity = Number(product.quantity) || 1;
            const fuelle = Number(product.fuelle) || 0;
            const width = Number(product.width) || 0;
            const length = Number(product.length) || 0;
            const gauge = Number(product.gauge) || 0;
            const price = Number(product.price) || 0;

            // Si por compatibilidad no viene results, los recalculamos
            const results = product.results || calculateBagResults(
                width,
                (product.measureMode || product.measure_mode) === 'tubular_single' ? getTubularReferenceLength(unitType) : length,
                gauge,
                price,
                priceMode,
                unitType,
                quantity,
                fuelle
            );

            return {
                id: null,
                client_id: quotation.client_id,
                client_name: quotation.client_name,
                quote_number: quotation.quote_number,
                quote_notes: quotation.quote_notes || '',
                bag_type: (product.bagType || product.bag_type || '').trim(),
                width,
                length,
                measure_mode: product.measureMode || product.measure_mode || 'standard',
                gauge,
                price,
                price_mode: priceMode,
                unit_type: unitType,
                quantity,
                fuelle,
                results,
                date: new Date(quotation.created_at || Date.now()).toLocaleDateString('es-MX'),
                isDraft: true
            };
        });
        
        // Actualizar la lista de cotizaciones
        updateQuotationsList();
        
        // Cambiar el texto del botón de agregar
        const addBtn = document.getElementById('addQuotationBtn');
        if (addBtn) {
            addBtn.innerHTML = '<span>💾</span> <span id="addBtnText">Actualizar</span>';
        }
        
        // Guardar el ID de la cotización siendo editada
        window.editingQuotationId = quotationId;
        
        showNotification('Cotización cargada para edición', 'success');
        return true;
    } catch (error) {
        console.error('Error cargando cotización:', error);
        showNotification('Error al cargar la cotización', 'error');
        return false;
    }
}

/**
 * Detectar parámetro de edición en URL
 */
function getEditQuotationIdFromUrl() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('edit');
}

function setupAutoClearNumericInputs() {
    const defaults = {
        width: '0',
        length: '0',
        gauge: '0',
        price: '0',
        quantity: '1',
        fuelle: '0'
    };

    Object.keys(defaults).forEach((id) => {
        const input = document.getElementById(id);
        if (!input) return;

        input.addEventListener('focus', function() {
            const raw = String(this.value || '').trim();
            if (raw === defaults[id] || raw === '0.0' || raw === '0.00') {
                this.value = '';
            }
        });
    });
}

// ==================== FUNCIONES DE CONFIGURACIÓN ====================

function openFormatConfigModal() {
    const modal = document.getElementById('formatConfigModal');
    if (!modal) return;
    
    // Cargar valores actuales en el form
    document.getElementById('configCompanyName').value = quotationFormat.companyName;
    document.getElementById('configCompanyAddress').value = quotationFormat.companyAddress;
    document.getElementById('configCompanyPhone').value = quotationFormat.companyPhone;
    document.getElementById('configIvaRate').value = quotationFormat.ivaRate;
    document.getElementById('configQuoteValidityDays').value = quotationFormat.quoteValidityDays;
    document.getElementById('configTermsText').value = quotationFormat.termsText;
    
    // NUEVO: Mostrar preview del logo si existe
    const logoPreviewContainer = document.getElementById('logoPreviewContainer');
    if (quotationFormat.logoBase64) {
        document.getElementById('logoPreview').src = quotationFormat.logoBase64;
        logoPreviewContainer.style.display = 'block';
    } else {
        logoPreviewContainer.style.display = 'none';
    }
    document.getElementById('configLogoFile').value = '';  // Limpiar input de archivo
    
    modal.classList.add('active');
    document.getElementById('configCompanyName').focus();
}

function closeFormatConfigModal() {
    const modal = document.getElementById('formatConfigModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

// NUEVO: Manejar carga de archivo del logo
function handleLogoFileUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    // Validar tamaño (máx 2MB)
    if (file.size > 2 * 1024 * 1024) {
        showNotification('El archivo es demasiado grande (máx 2MB)', 'error');
        event.target.value = '';
        return;
    }
    
    // Validar que sea imagen
    if (!file.type.startsWith('image/')) {
        showNotification('El archivo debe ser una imagen (JPG, PNG, GIF)', 'error');
        event.target.value = '';
        return;
    }
    
    // Leer y convertir a base64
    const reader = new FileReader();
    reader.onload = function(e) {
        quotationFormat.logoBase64 = e.target.result;
        
        // Mostrar preview
        document.getElementById('logoPreview').src = quotationFormat.logoBase64;
        document.getElementById('logoPreviewContainer').style.display = 'block';
        
        showNotification('Logo cargado exitosamente', 'success');
    };
    reader.onerror = function() {
        showNotification('Error al leer el archivo', 'error');
        event.target.value = '';
    };
    reader.readAsDataURL(file);
}

// NUEVO: Eliminar logo
function clearLogo() {
    quotationFormat.logoBase64 = '';
    document.getElementById('configLogoFile').value = '';
    document.getElementById('logoPreviewContainer').style.display = 'none';
    showNotification('Logo eliminado', 'success');
}

function resetFormatConfig() {
    if (confirm('¿Restaurar configuración predeterminada?')) {
        quotationFormat = {
            logoBase64: '',  // CAMBIO: sin logo por defecto
            companyName: 'PLÁSTICOS UNIVERSALES',
            companyAddress: 'Av. 24 Poniente #905-A\nColonia Santa Anita\nPuebla, Puebla 72410',
            companyPhone: 'Tel: (222) 264-39-52\nCel: 222-689-78-36',
            ivaRate: 16,
            quoteValidityDays: 35,
            termsText: '1. Los precios pueden variar sin previo aviso.\n2. El pago será contra entrega del producto.\n3. Los precios son puestos en el domicilio del solicitante.\n4. Variación permitida: 10% en calibre y ± 2% en medidas.\n5. Tiempo de fabricación: 5 días naturales después de confirmada la orden.\n6. Moneda: MXN (Pesos Mexicanos)'
        };
        
        // Actualizar formulario
        document.getElementById('configLogoFile').value = '';
        document.getElementById('logoPreviewContainer').style.display = 'none';
        document.getElementById('configCompanyName').value = quotationFormat.companyName;
        document.getElementById('configCompanyAddress').value = quotationFormat.companyAddress;
        document.getElementById('configCompanyPhone').value = quotationFormat.companyPhone;
        document.getElementById('configIvaRate').value = quotationFormat.ivaRate;
        document.getElementById('configQuoteValidityDays').value = quotationFormat.quoteValidityDays;
        document.getElementById('configTermsText').value = quotationFormat.termsText;
        
        saveQuotationFormatConfig();
        showNotification('Configuración restaurada', 'success');
    }
}

// ==================== INICIALIZACIÓN ====================

function initApp() {
    // Inicializar cache con clientes desde PHP
    clientsDatabase.forEach(client => {
        const numericId = parseInt(client.customer_id);
        clientsCache.set(numericId, client);
    });
    
    // Inicializar contador de cotizaciones desde el número inicial
    const initialNumber = document.getElementById('quoteNumber').value;
    const match = initialNumber.match(/(\d+)/);
    if (match) {
        quotationCounter = parseInt(match[1]);
    }
    
    updateQuotationsList();
    convertUnits();
    
    // NUEVO: Cargar configuración de formato desde localStorage
    loadQuotationFormatsConfig();
    
    // NUEVO: Detectar si estamos editando una cotización
    const editId = getEditQuotationIdFromUrl();
    if (editId) {
        loadQuotationForEdit(parseInt(editId));
    }
    loadQuotationFormatsConfig();
    
    // Agregar listeners con null checks
    const addQuotationBtn = document.getElementById('addQuotationBtn');
    if (addQuotationBtn) addQuotationBtn.addEventListener('click', addQuotation);
    
    const clearFormBtn = document.getElementById('clearFormBtn');
    if (clearFormBtn) clearFormBtn.addEventListener('click', () => {
        clearForm();
        const clientSearch = document.getElementById('clientSearch');
        if (clientSearch) clientSearch.focus();
    });
    
    // NUEVO: Event listeners para configuración de formato
    const configFormatBtn = document.getElementById('configFormatBtn');
    if (configFormatBtn) configFormatBtn.addEventListener('click', openFormatConfigModal);
    
    const formatConfigCloseBtn = document.getElementById('formatConfigCloseBtn');
    if (formatConfigCloseBtn) formatConfigCloseBtn.addEventListener('click', closeFormatConfigModal);
    
    const formatConfigForm = document.getElementById('formatConfigForm');
    if (formatConfigForm) formatConfigForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Actualizar configuración desde el formulario (logo se guarda automáticamente al cargar)
        quotationFormat.companyName = document.getElementById('configCompanyName').value.trim();
        quotationFormat.companyAddress = document.getElementById('configCompanyAddress').value.trim();
        quotationFormat.companyPhone = document.getElementById('configCompanyPhone').value.trim();
        quotationFormat.ivaRate = parseFloat(document.getElementById('configIvaRate').value) || 16;
        quotationFormat.quoteValidityDays = parseInt(document.getElementById('configQuoteValidityDays').value) || 35;
        quotationFormat.termsText = document.getElementById('configTermsText').value.trim();
        
        // Guardar en localStorage
        saveQuotationFormatConfig();
        
        // Cerrar modal
        closeFormatConfigModal();
        showNotification('Configuración guardada exitosamente', 'success');
    });
    
    // NUEVO: Event listeners para el logo
    const configLogoFile = document.getElementById('configLogoFile');
    if (configLogoFile) {
        configLogoFile.addEventListener('change', handleLogoFileUpload);
    }
    
    const clearLogoBtn = document.getElementById('clearLogoBtn');
    if (clearLogoBtn) {
        clearLogoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            clearLogo();
        });
    }
    
    const formatConfigResetBtn = document.getElementById('formatConfigResetBtn');
    if (formatConfigResetBtn) formatConfigResetBtn.addEventListener('click', resetFormatConfig);
    
    const saveAndGeneratePdfBtn = document.getElementById('saveAndGeneratePdfBtn');
    if (saveAndGeneratePdfBtn) saveAndGeneratePdfBtn.addEventListener('click', saveAllAndGeneratePDF);
    
    const clearAllBtn = document.getElementById('clearAllBtn');
    if (clearAllBtn) clearAllBtn.addEventListener('click', clearAllQuotations);
    
    const convertBtn = document.getElementById('convertBtn');
    if (convertBtn) convertBtn.addEventListener('click', convertUnits);
    
    // Listeners para actualizar el panel de cálculos en tiempo real
    const formInputs = ['width', 'length', 'gauge', 'price', 'quantity', 'unitType', 'priceMode', 'fuelle'];
    formInputs.forEach(inputId => {
        const element = document.getElementById(inputId);
        if (element) {
            element.addEventListener('input', updateCalculationDisplay);
            element.addEventListener('change', updateCalculationDisplay);
        }
    });

    setupAutoClearNumericInputs();

    // NUEVO: Event listener para el checkbox de fuelle
    const useFuelleCheckbox = document.getElementById('useFuelleCheckbox');
    const fuelleInput = document.getElementById('fuelle');
    if (useFuelleCheckbox && fuelleInput) {
        useFuelleCheckbox.addEventListener('change', function() {
            if (this.checked) {
                fuelleInput.style.display = 'block';
                fuelleInput.focus();
            } else {
                fuelleInput.style.display = 'none';
                fuelleInput.value = '';
            }
            updateCalculationDisplay();
        });
    }

    const measureModeEl = document.getElementById('measureMode');
    if (measureModeEl) {
        measureModeEl.addEventListener('change', () => {
            syncMeasureModeUI();
            updateCalculationDisplay();
        });
    }

    syncMeasureModeUI();
    
    // Actualizar cálculos al cargar página
    updateCalculationDisplay();
    
    const addNewClientBtn = document.getElementById('addNewClientBtn');
    if (addNewClientBtn) addNewClientBtn.addEventListener('click', () => openAddClientModal());
    
    const changeClientBtn = document.getElementById('changeClientBtn');
    if (changeClientBtn) changeClientBtn.addEventListener('click', changeSelectedClient);
    
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    if (modalCloseBtn) modalCloseBtn.addEventListener('click', () => {
        const clientModal = document.getElementById('clientModal');
        if (clientModal) clientModal.classList.remove('active');
    });
    
    const modalCancelBtn = document.getElementById('modalCancelBtn');
    if (modalCancelBtn) modalCancelBtn.addEventListener('click', () => {
        const clientModal = document.getElementById('clientModal');
        if (clientModal) clientModal.classList.remove('active');
    });
    
    const clientForm = document.getElementById('clientForm');
    if (clientForm) clientForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const clientData = {
            id: parseInt(document.getElementById('clientId').value) || null,
            name: document.getElementById('modalName').value.trim(),
            email: document.getElementById('modalEmail').value.trim(),
            phone: document.getElementById('modalPhone').value.trim(),
            company: document.getElementById('modalCompany').value.trim(),
            contactName: document.getElementById('modalContactName').value.trim(),
            address: document.getElementById('modalAddress').value.trim()
        };
        
        if (!clientData.name) {
            showNotification('El nombre es requerido', 'error');
            return;
        }
        
        // Guardar cliente y esperar resultado
        await saveClient(clientData);
        
        // Cerrar modal
        document.getElementById('clientModal').classList.remove('active');
    });

    const toggleBtn = document.getElementById('toggleFormBtn');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const panel = this.closest('.panel');
            if (!panel) return;
            const expanded = panel.classList.toggle('collapsed');
            this.textContent = expanded ? 'Mostrar' : 'Ocultar';
        });
    }

    const openQuotationModalBtn = document.getElementById('openQuotationModalBtn');
    if (openQuotationModalBtn) {
        openQuotationModalBtn.addEventListener('click', async () => {
            clearForm();
            
            // Obtener el próximo número de cotización del servidor
            try {
                const resp = await API.getNextQuoteNumber();
                if (resp && resp.ok && resp.nextQuoteNumber) {
                    const nextNumber = resp.nextQuoteNumber;
                    document.getElementById('quoteNumber').value = nextNumber;
                    
                    // Actualizar contador basado en el número del servidor
                    const match = nextNumber.match(/(\d+)/);
                    if (match) {
                        quotationCounter = parseInt(match[1]);
                    }
                }
            } catch (e) {
            }
            
            // Limpiar cliente seleccionado para nueva cotización
            selectedClientId = null;
            document.getElementById('selectedClientDisplay').classList.remove('active');
            
            const clientSearch = document.getElementById('clientSearch');
            if (clientSearch) {
                clientSearch.value = '';
                clientSearch.focus();
            }
            
            showNotification('Listo para nueva cotización', 'info');
        });
    }
    
    const clientSearch = document.getElementById('clientSearch');
    if (clientSearch) {

        clientSearch.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();

            searchTimeout = setTimeout(async () => {

                const results = await searchClients(query);

                displaySearchResults(results, query);
            }, 300);
        });
    } else {

    }
    
    document.addEventListener('click', function(e) {
        // No cerrar si se hace click en los resultados de búsqueda o en el contenedor de búsqueda
        if (!e.target.closest('.client-search-container') && 
            !e.target.closest('.client-results')) {
            const resultsContainer = document.getElementById('clientResults');
            if (resultsContainer) {
                resultsContainer.classList.remove('active');
            }
        }
    });
}

// Arrancar la aplicación cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', initApp);

// Exponer funciones necesarias en el scope global para onclick
window.selectClient = selectClient;
window.editClient = editClient;
window.openAddClientModal = openAddClientModal;
window.editDraftQuotation = editDraftQuotation;
window.deleteDraftQuotation = deleteDraftQuotation;
window.printQuotation = printQuotation;
window.duplicateQuotation = duplicateQuotation;
window.deleteQuotation = deleteQuotation;
