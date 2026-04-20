<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planeación de Producción | Plásticos Universales</title>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/assets/css/cotizaciones.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        main {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .header-section {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .back-btn:hover {
            background: #e0e0e0;
            border-color: #ccc;
        }

        .header-section h1 {
            margin: 0;
            color: var(--color-primary, #1866A2);
            font-weight: 300;
            font-size: 2rem;
        }

        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding: 10px;
        }

        .form-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        .section-title {
            background-color: #3498db;
            color: white;
            padding: 10px;
            margin: 12px 0;
            font-weight: bold;
            border-radius: 4px;
            font-size: clamp(0.9rem, 2vw, 1rem);
            flex-shrink: 0;
        }

        .form-group {
            margin-bottom: 12px;
            flex-shrink: 0;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: 600;
            color: #2c3e50;
            font-size: clamp(0.8rem, 2vw, 0.9rem);
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: clamp(0.85rem, 2vw, 0.95rem);
            transition: border-color 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        input[type="checkbox"] {
            width: auto;
            padding: 0;
            margin-top: 33px;
            margin-right: 8px;
            cursor: pointer;
        }

        textarea {
            resize: vertical;
            min-height: 60px;
            max-height: 100px;
        }

        .two-columns {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
        }

        .three-columns {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 12px;
        }

        .specifications-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .spec-group {
            background-color: #f9f9f9;
            padding: 12px;
            border-radius: 6px;
            border-left: 4px solid #3498db;
            display: flex;
            flex-direction: column;
        }

        .spec-group h3 {
            margin-bottom: 12px;
            color: #2c3e50;
            font-size: clamp(0.85rem, 2vw, 0.95rem);
            border-bottom: 1px solid #eee;
            padding-bottom: 6px;
            white-space: nowrap;
        }

        .form-fields-container {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 5px;
            padding-bottom: 20px;
        }

        .form-fields-container::-webkit-scrollbar {
            width: 5px;
        }

        .form-fields-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .form-fields-container::-webkit-scrollbar-thumb {
            background: #3498db;
            border-radius: 10px;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            flex-shrink: 0;
            flex-wrap: wrap;
        }

        button {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            font-size: clamp(0.85rem, 2vw, 0.95rem);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex: 1;
            min-width: 120px;
        }

        #saveBtn {
            background-color: #2ecc71;
            color: white;
        }

        #saveBtn:hover {
            background-color: #27ae60;
        }

        #resetBtn {
            background-color: #e74c3c;
            color: white;
        }

        #resetBtn:hover {
            background-color: #c0392b;
        }

        button i {
            font-size: clamp(0.9rem, 2vw, 1rem);
        }

        .required::after {
            content: " *";
            color: #e74c3c;
        }

        select[size] {
            height: 120px;
        }

        /* Sección de órdenes guardadas */
        .orders-section {
            margin-top: 20px;
        }

        #ordersTable {
            width: 100%;
            border-collapse: collapse;
        }

        #ordersTable thead th {
            text-align: left;
            padding: 6px;
            border-bottom: 1px solid #ddd;
            background: #f5f5f5;
            font-weight: 600;
        }

        #ordersTable tbody td {
            padding: 6px;
            border-bottom: 1px solid #eee;
        }

        .btn-edit, .btn-del {
            padding: 6px 12px;
            font-size: 0.85rem;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            margin-right: 4px;
        }

        .btn-edit:hover {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        .btn-del:hover {
            background: #e74c3c;
            color: white;
            border-color: #e74c3c;
        }

        @media (max-width: 768px) {
            main {
                padding: 0 1rem;
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-section h1 {
                font-size: 1.5rem;
            }

            .two-columns, .three-columns {
                grid-template-columns: 1fr;
            }

            .specifications-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main>
        <div class="header-section">
            <a href="/planeacion" class="back-btn">
                <span style="font-size: 18px;">←</span>
                <span>Atrás</span>
            </a>
            <h1>📅 Planeación de Producción</h1>
        </div>

        <div class="container">
            <div class="form-container">
                <div class="form-fields-container">
                    <div class="section-title">DATOS GENERALES</div>
                    
                    <div class="two-columns">
                        <div class="form-group">
                            <label for="orderNumber" class="required">Número de Orden:</label>
                            <input type="number" id="orderNumber" placeholder="Ej: 1" required readonly>
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" id="extrusionCheck"> Extrusión
                            </label>
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" id="selladoCheck"> Sellado
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="extruder">Extrusora:</label>
                        <select id="extruder" disabled>
                            <option value="">Seleccionar extrusora...</option>
                            <option value="Extrusora 1">Extrusora 1</option>
                            <option value="Extrusora 2">Extrusora 2</option>
                            <option value="Extrusora 3">Extrusora 3</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="sealer" class="required">Selladora:</label>
                        <select id="sealer" disabled>
                            <option value="">Seleccionar selladora...</option>
                            <option value="Selladora A">Selladora A</option>
                            <option value="Selladora B">Selladora B</option>
                            <option value="Selladora C">Selladora C</option>
                            <option value="Selladora D">Selladora D</option>
                        </select>
                    </div>

                    <div class="two-columns">
                        <div class="form-group">
                            <label for="requestDate">Fecha de solicitud:</label>
                            <input type="date" id="requestDate" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="priority"><input type="checkbox" id="priority"> Prioritario</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="client" class="required">CLIENTE:</label>
                        <select id="client" class="cliente" required>
                            <option value="">Seleccionar cliente...</option>
                            <option value="Cliente A">Cliente A</option>
                            <option value="Cliente B">Cliente B</option>
                            <option value="Cliente C">Cliente C</option>
                            <option value="Ang">angopac</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="notes">Notas:</label>
                        <textarea id="notes" placeholder="Notas de seguridad o especificaciones especiales"></textarea>
                    </div>
                    
                    <div class="section-title">DATOS DE PRODUCCIÓN</div>
                    
                    <div class="three-columns">
                        <div class="form-group">
                            <label for="code" class="required">Código:</label>
                            <input type="text" id="code" placeholder="Código del producto" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="productionDate">Fecha de Producción:</label>
                            <input type="date" id="productionDate">
                        </div>
                        
                        <div class="form-group">
                            <label for="productionStartTime">Hora de Inicio:</label>
                            <input type="time" id="productionStartTime">
                        </div>
                        
                        <div class="form-group">
                            <label for="deliveryDate">Fecha de Entrega:</label>
                            <input type="date" id="deliveryDate">
                        </div>
                    </div>
                    
                    <div class="section-title">ESPECIFICACIONES</div>
                    
                    <div class="specifications-container">
                        <div class="spec-group">
                            <h3><i class="fas fa-shopping-bag"></i> Bolsa</h3>
                            <div class="form-group">
                                <label for="bagType">Tipo de bolsa:</label>
                                <select id="bagType">
                                    <option value="">Seleccionar...</option>
                                    <option value="Sencilla">Sencilla</option>
                                    <option value="Fuente">Fuente</option>
                                    <option value="Rollo punteado">Rollo punteado</option>
                                    <option value="Tubular (Bobina)">Tubular (Bobina)</option>
                                    <option value="Lamina (Hoja)">Lamina (Hoja)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="materialType">Tipo de material:</label>
                                <input type="text" id="materialType" placeholder="Ej: Polietileno">
                            </div>
                        </div>
                        
                        <div class="spec-group">
                            <h3><i class="fas fa-ruler-combined"></i> Medidas</h3>
                            <div class="form-group">
                                <label for="width">Ancho (cm):</label>
                                <input type="number" id="width" placeholder="0" min="0" step="0.1">
                            </div>
                            
                            <div class="form-group">
                                <label for="length">Largo (cm):</label>
                                <input type="number" id="length" placeholder="0" min="0" step="0.1">
                            </div>
                            
                            <div class="form-group">
                                <label for="gauge">Calibre:</label>
                                <input type="text" id="gauge" placeholder="Ej: 100 micras">
                            </div>
                        </div>
                        
                        <div class="spec-group">
                            <h3><i class="fas fa-industry"></i> Uso y Cantidad</h3>
                            <div class="form-group">
                                <label for="useType">Tipo de uso:</label>
                                <select id="useType">
                                    <option value="">Seleccionar...</option>
                                    <option value="Comercial">Comercial</option>
                                    <option value="Especial">Especial</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="quantityKg">Cantidad (Kg):</label>
                                <input type="number" id="quantityKg" placeholder="0" min="0" step="0.1">
                            </div>
                            
                            <div class="form-group">
                                <label for="quantityPieces">Cantidad (Piezas):</label>
                                <input type="number" id="quantityPieces" placeholder="0" min="0">
                            </div>
                            
                            <div class="form-group">
                                <label for="bagWeight">Peso bolsa (g):</label>
                                <input type="number" id="bagWeight" placeholder="0" min="0" step="0.1">
                            </div>
                        </div>
                        
                        <div class="spec-group">
                            <h3><i class="fas fa-flask"></i> Aditivo</h3>
                            <div class="form-group">
                                <label for="additiveType">Tipo de aditivo:</label>
                                <input type="text" id="additiveType" placeholder="Ej: Antioxidante">
                            </div>
                            
                            <div class="form-group">
                                <label for="additivePercentage">Porcentaje (%):</label>
                                <input type="number" id="additivePercentage" placeholder="0" step="0.1" min="0" max="100">
                            </div>
                            
                            <div class="form-group">
                                <label for="color">Color:</label>
                                <input type="text" id="color" placeholder="Ej: Transparente, Azul, etc.">
                            </div>
                            
                            <div class="form-group">
                                <label for="colorPercentage">Porcentaje color (%):</label>
                                <input type="number" id="colorPercentage" placeholder="0" step="0.1" min="0" max="100">
                            </div>
                        </div>
                    </div>
                    
                    <div class="actions">
                        <button id="resetBtn"><i class="fas fa-broom"></i> Limpiar</button>
                        <button id="saveBtn"><i class="fas fa-save"></i> Guardar</button>
                    </div>

                    <div class="orders-section" style="margin-top: 30px;">
                        <div class="section-title">ÓRDENES GUARDADAS</div>
                        <div style="overflow:auto; max-height:300px; padding:10px;">
                            <table id="ordersTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Número</th>
                                        <th>Cliente</th>
                                        <th>Tipo</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
       <?php include __DIR__ . '/../layout/footer.php'; ?>
    </footer>

    <script>
// ================= BASE DE DATOS DE PRODUCTOS =================
const productosDB = {
    "BOL-001": {
        bagType: "Sencilla",
        materialType: "Polietileno",
        width: 30,
        length: 40,
        gauge: "100 micras",
        useType: "Comercial",
        quantityKg: 50,
        quantityPieces: 1000,
        bagWeight: 12,
        additiveType: "Antioxidante",
        additivePercentage: 2,
        color: "Transparente",
        colorPercentage: 0
    },
    "BOL-002": {
        bagType: "Rollo punteado",
        materialType: "Polipropileno",
        width: 25,
        length: 35,
        gauge: "80 micras",
        useType: "Especial",
        quantityKg: 30,
        quantityPieces: 800,
        bagWeight: 10,
        additiveType: "UV",
        additivePercentage: 1.5,
        color: "Azul",
        colorPercentage: 3
    },
    "BOL-003": {
        bagType: "Tubular (Bobina)",
        materialType: "Polietileno Alta Densidad",
        width: 50,
        length: 60,
        gauge: "120 micras",
        useType: "Comercial",
        quantityKg: 70,
        quantityPieces: 1500,
        bagWeight: 18,
        additiveType: "Antibacterial",
        additivePercentage: 2.5,
        color: "Blanco",
        colorPercentage: 4
    }
};

// Obtener elementos del formulario
const formInputs = {
    orderNumber: document.getElementById('orderNumber'),
    sealer: document.getElementById('sealer'),
    extruder: document.getElementById('extruder'),
    client: document.getElementById('client'),
    notes: document.getElementById('notes'),
    code: document.getElementById('code'),
    requestDate: document.getElementById('requestDate'),
    productionDate: document.getElementById('productionDate'),
    bagType: document.getElementById('bagType'),
    materialType: document.getElementById('materialType'),
    width: document.getElementById('width'),
    length: document.getElementById('length'),
    gauge: document.getElementById('gauge'),
    useType: document.getElementById('useType'),
    quantityKg: document.getElementById('quantityKg'),
    quantityPieces: document.getElementById('quantityPieces'),
    bagWeight: document.getElementById('bagWeight'),
    additiveType: document.getElementById('additiveType'),
    additivePercentage: document.getElementById('additivePercentage'),
    color: document.getElementById('color'),
    colorPercentage: document.getElementById('colorPercentage')
};

// ================= AUTOCOMPLETADO POR CÓDIGO =================
formInputs.code.addEventListener("input", function () {
    const codigo = this.value.trim().toUpperCase();

    if (productosDB[codigo]) {
        const data = productosDB[codigo];

        formInputs.bagType.value = data.bagType;
        formInputs.materialType.value = data.materialType;
        formInputs.width.value = data.width;
        formInputs.length.value = data.length;
        formInputs.gauge.value = data.gauge;
        formInputs.useType.value = data.useType;
        formInputs.quantityKg.value = data.quantityKg;
        formInputs.quantityPieces.value = data.quantityPieces;
        formInputs.bagWeight.value = data.bagWeight;
        formInputs.additiveType.value = data.additiveType;
        formInputs.additivePercentage.value = data.additivePercentage;
        formInputs.color.value = data.color;
        formInputs.colorPercentage.value = data.colorPercentage;
    }
});

// Configurar fechas por defecto
const today = new Date().toISOString().split('T')[0];
const tomorrow = new Date();
tomorrow.setDate(tomorrow.getDate() + 1);
const tomorrowStr = tomorrow.toISOString().split('T')[0];

formInputs.requestDate.value = today;
formInputs.productionDate.value = tomorrowStr;

// Generar número de orden consecutivo al cargar
function generateNextOrderNumber() {
    const sell = JSON.parse(localStorage.getItem('ordenes') || '[]');
    const extr = JSON.parse(localStorage.getItem('ordenesExtrusion') || '[]');
    const all = sell.concat(extr);

    let maxNum = 0;
    const regex = /(\d+)$/;

    all.forEach(o => {
        if (!o || !o.orderNumber) return;
        const m = String(o.orderNumber).match(regex);
        if (m) {
            const n = parseInt(m[1], 10);
            if (!isNaN(n) && n > maxNum) maxNum = n;
        }
    });

    const next = maxNum + 1;
    formInputs.orderNumber.value = String(next);
}

generateNextOrderNumber();

// ==== EDICIÓN Y LISTADO DE ÓRDENES ====
let editing = null;

function generateId() {
    return Date.now().toString(36) + '-' + Math.random().toString(36).slice(2,6);
}

function renderOrdersList(){
    const tbody = document.querySelector('#ordersTable tbody');
    tbody.innerHTML = '';

    const sell = JSON.parse(localStorage.getItem('ordenes') || '[]');
    const extr = JSON.parse(localStorage.getItem('ordenesExtrusion') || '[]');

    const all = [];
    sell.forEach(o=> all.push(Object.assign({type:'sell'}, o)));
    extr.forEach(o=> all.push(Object.assign({type:'extr'}, o)));

    all.forEach(o=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td style="padding:6px; border-bottom:1px solid #eee;">${o.id || ''}</td>
            <td style="padding:6px; border-bottom:1px solid #eee;">${(o.orderNumber||'')}</td>
            <td style="padding:6px; border-bottom:1px solid #eee;">${(o.client||'')}</td>
            <td style="padding:6px; border-bottom:1px solid #eee;">${o.type==='sell'?'Sellado':'Extrusión'}</td>
            <td style="padding:6px; border-bottom:1px solid #eee;">
                <button class="btn-edit" data-id="${o.id||''}" data-type="${o.type}">Editar</button>
                <button class="btn-del" data-id="${o.id||''}" data-type="${o.type}">Eliminar</button>
            </td>`;
        tbody.appendChild(tr);
    });

    tbody.querySelectorAll('.btn-edit').forEach(b=> b.addEventListener('click', function(){
        const id = this.dataset.id; const type = this.dataset.type;
        editOrder(id, type);
    }));
    tbody.querySelectorAll('.btn-del').forEach(b=> b.addEventListener('click', function(){
        const id = this.dataset.id; const type = this.dataset.type;
        if (confirm('Eliminar orden?')) deleteOrder(id, type);
    }));
}

function editOrder(id, type){
    const key = type === 'sell' ? 'ordenes' : 'ordenesExtrusion';
    const arr = JSON.parse(localStorage.getItem(key) || '[]');
    const item = arr.find(o=> o.id == id);
    if(!item){ alert('Orden no encontrada'); return; }
    editing = {id: item.id, type};

    for (const k in formInputs) {
        if (item[k] !== undefined && formInputs[k]) formInputs[k].value = item[k];
    }
    document.getElementById('priority').checked = !!item.priority;
    document.getElementById('extrusionCheck').checked = !!item.extrusion;
    document.getElementById('selladoCheck').checked = !!item.sellado;
    document.getElementById('sealer').disabled = !item.sellado;
    document.getElementById('extruder').disabled = !item.extrusion;

    document.getElementById('saveBtn').innerHTML = '<i class="fas fa-save"></i> Actualizar';
}

function deleteOrder(id, type){
    const key = type === 'sell' ? 'ordenes' : 'ordenesExtrusion';
    let arr = JSON.parse(localStorage.getItem(key) || '[]');
    arr = arr.filter(o=> o.id != id);
    localStorage.setItem(key, JSON.stringify(arr));
    renderOrdersList();
}

renderOrdersList();

// Botón limpiar
document.getElementById('resetBtn').addEventListener('click', function() {
    for (const key in formInputs) {
        formInputs[key].value = '';
    }
    formInputs.requestDate.value = today;
    formInputs.productionDate.value = tomorrowStr;
    generateNextOrderNumber();
    editing = null;
    document.getElementById('saveBtn').innerHTML = '<i class="fas fa-save"></i> Guardar';
    renderOrdersList();
});

// ===== CONTROL DE EXTRUSIÓN Y SELLADO =====
const extrusionCheck = document.getElementById('extrusionCheck');
const selladoCheck = document.getElementById('selladoCheck');
const sealerInput = document.getElementById('sealer');
const extruderInput = document.getElementById('extruder');

selladoCheck.addEventListener('change', function(){
    if(this.checked){
        sealerInput.disabled = false;
        sealerInput.focus();
    }else{
        sealerInput.disabled = true;
        sealerInput.value = '';
    }
});

extrusionCheck.addEventListener('change', function(){
    if(this.checked){
        extruderInput.disabled = false;
        extruderInput.focus();
    }else{
        extruderInput.disabled = true;
        extruderInput.value = '';
    }
});

// Botón guardar
document.getElementById('saveBtn').addEventListener('click', function () {

    if(!extrusionCheck.checked && !selladoCheck.checked){
        alert("Debes seleccionar Extrusión o Sellado.");
        return;
    }

    const requiredFields = ['orderNumber', 'client', 'code'];

    if (selladoCheck.checked) {
        requiredFields.push('sealer');
    }
    if (extrusionCheck.checked) {
        requiredFields.push('extruder');
    }

    let isValid = true;
    let errorMessage = "Por favor complete los siguientes campos obligatorios:\n";

    for (const field of requiredFields) {
        if (!formInputs[field].value.trim()) {
            isValid = false;
            errorMessage += `• ${getFieldName(field)}\n`;
        }
    }

    if (!isValid) {
        alert(errorMessage);
        return;
    }

    const orderData = getOrderData();
    orderData.id = editing ? editing.id : generateId();

    if (editing) {
        const key = editing.type === 'sell' ? 'ordenes' : 'ordenesExtrusion';
        const arr = JSON.parse(localStorage.getItem(key) || '[]');
        const idx = arr.findIndex(o=> o.id == editing.id);
        if (idx !== -1) {
            arr[idx] = orderData;
            localStorage.setItem(key, JSON.stringify(arr));
            alert('Orden actualizada ✔');
        } else {
            alert('No se encontró la orden para actualizar');
        }
        editing = null;
        document.getElementById('saveBtn').innerHTML = '<i class="fas fa-save"></i> Guardar';
    } else {
        if (extrusionCheck.checked && !selladoCheck.checked) {
            const extr = JSON.parse(localStorage.getItem('ordenesExtrusion') || '[]');
            extr.unshift(orderData);
            localStorage.setItem('ordenesExtrusion', JSON.stringify(extr));
            alert("Orden enviada a Seguimiento de EXTRUSIÓN ✔");
        } else {
            const sell = JSON.parse(localStorage.getItem('ordenes') || '[]');
            sell.unshift(orderData);
            localStorage.setItem('ordenes', JSON.stringify(sell));
            alert("Orden enviada a Seguimiento de SELLADO ✔");
        }
    }

    document.getElementById('resetBtn').click();
    renderOrdersList();
});

function getFieldName(fieldId) {
    const fieldNames = {
        orderNumber: "Número de Orden",
        sealer: "Selladora",
        extruder: "Extrusora",
        client: "Cliente",
        code: "Código"
    };
    return fieldNames[fieldId] || fieldId;
}

function getOrderData() {
    const data = {};
    for (const key in formInputs) {
        data[key] = formInputs[key].value;
    }
    const priorityCheckbox = document.getElementById('priority');
    if (priorityCheckbox) {
        data.priority = priorityCheckbox.checked;
    }
    data.timestamp = new Date().toISOString();
    data.extrusion = extrusionCheck.checked;
    data.sellado = selladoCheck.checked;
    return data;
}
    </script>
</body>
</html>
