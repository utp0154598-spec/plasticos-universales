<?php
require_once __DIR__ . '/../../app/middlewares/auth.php';

// Asegurar que los datos de cotizaciones y clientes están disponibles
$clientsJson = $clientsJson ?? '[]';
$quotationsJson = $quotationsJson ?? '[]';
$nextQuoteNumber = $nextQuoteNumber ?? 'COT-001';

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}

$isEditingMode = isset($_GET['edit']) && is_numeric($_GET['edit']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cotización de Bolsas | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= @filemtime(__DIR__ . '/../../assets/css/main.css') ?: time(); ?>">
	<link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/cotizaciones.css?v=<?= @filemtime(__DIR__ . '/../../assets/css/cotizaciones.css') ?: time(); ?>">

    <!-- Librerías para PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --mint-dark: #00B386;
            --bg-body: #F8FAFB;
            --text-main: #1A202C;
            --text-muted: #718096;
            --radius-pill: 50px;
            --radius-lg: 24px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        body { 
            background-color: var(--bg-body) !important; 
            font-family: 'Inter', sans-serif; 
            color: var(--text-main); 
            margin: 0; 
            padding-bottom: 50px; 
            -webkit-font-smoothing: antialiased;
        }

        .cotizacion-main {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .cotizacion-form-header {
            margin-bottom: 1.25rem;
        }

        .cotizacion-return-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid #d5dce3;
            border-radius: 10px;
            background: #ffffff;
            color: #1f2937;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .cotizacion-return-btn:hover {
            background: #f8fbff;
            border-color: #9fb3c7;
            transform: translateY(-1px);
        }

        .cotizacion-title-card {
            margin-top: 0.9rem;
            background: linear-gradient(130deg, rgba(24, 102, 162, 0.95) 0%, rgba(45, 156, 219, 0.92) 60%, rgba(127, 188, 65, 0.9) 100%);
            border-radius: 16px;
            color: #fff;
            padding: 1.3rem 1.5rem;
            box-shadow: 0 8px 22px rgba(24, 102, 162, 0.22);
        }

        .cotizacion-title-card h1 {
            margin: 0;
            font-size: 1.65rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0;
        }

        .cotizacion-title-card p {
            margin: 0.35rem 0 0;
            font-size: 0.98rem;
            opacity: 0.96;
        }

        /* GRID PRINCIPAL */
        .app-container { display: grid; grid-template-columns: 410px 1fr; gap: 2rem; align-items: start; }

        /* PANELES */
        .panel { background: white; padding: 1.5rem; border-radius: 16px; box-shadow: var(--shadow); border: 1px solid rgba(0,0,0,0.02); margin-bottom: 2rem; }
        .panel h2 { font-size: 1.25rem; font-weight: 800; margin-bottom: 2rem; color: var(--text-main); border-left: 5px solid var(--mint); padding-left: 15px; }
        .panel h3 { font-size: 0.8rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin: 2rem 0 1rem; letter-spacing: 0.5px; }

        /* INPUTS Y CAJAS */
        .input-group { 
			margin-bottom: 1.5rem; 
		}
        .input-group label { 
			display: block; 
			margin-bottom: 8px; 
			font-size: 0.75rem; 
			font-weight: 800; 
			color: var(--text-muted); 
			text-transform: uppercase; 
		}
        .input-group input, .input-group select, .input-group textarea {
            width: 100%;
			padding: 0.85rem 1.2rem; 
            border: 1px solid #d5dce3;
			border-radius: 14px;
            background: #F8FAFB; 
			font-family: inherit; 
			font-size: 0.95rem; 
			outline: none; 
			transition: all 0.3s;
        }
        .input-group input:focus, .input-group select:focus, .input-group textarea:focus {
            border-color: #1866A2;
			background: white; 
            box-shadow: 0 0 0 3px rgba(24, 102, 162, 0.1);
		}
        .dimensions-row { 
			display: grid; 
			grid-template-columns: 1fr 1fr; 
			gap: 15px;
			max-width: 350px;
		}

        /* BOTONES MINT */
        .btn { 
            padding: 0.9rem 1.8rem; 
			border-radius: 50px; 
			border: none; 
			font-weight: 800;
            font-size: 0.85rem; 
			cursor: pointer; 
			transition: all 0.3s; 
			display: inline-flex; 
			align-items: center; 
			justify-content: center; 
			gap: 10px;
        }
        .btn-primary { background: var(--mint); color: white; box-shadow: 0 8px 18px rgba(0, 208, 148, 0.2); }
        .btn-primary:hover { background: var(--mint-dark); transform: translateY(-2px); }
        .btn-secondary { background: #EDF2F7; color: var(--text-muted); }
        .btn-secondary:hover { background: #E2E8F0; color: var(--text-main); }
        .btn-success { background: #10B981; color: white; box-shadow: 0 8px 18px rgba(16, 185, 129, 0.2); }
        .btn-success:hover { background: #059669; transform: translateY(-2px); }
        .btn-danger { background: #FFF1F2; color: #E11D48; }

        .add-client-btn { 
            background: var(--mint-soft); color: var(--mint-dark); border: none; border-radius: 50px; 
            padding: 0.75rem 1.25rem; font-weight: 800; font-size: 0.8rem; cursor: pointer; width: 100%; margin-top: 10px; 
        }

        /* BUSCADOR */
        .client-search-container { position: relative; margin-bottom: 2rem; }
        .client-results {
            position: absolute; top: 100%; left: 0; right: 0; background: white; border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1); z-index: 100; margin-top: 8px; border: 1px solid #F1F5F9;
            max-height: 250px; overflow-y: auto; display: none;
        }
        .client-results.active { display: block; }
        .client-info-display { background: var(--mint-soft); padding: 1.5rem; border-radius: 20px; margin-bottom: 1.5rem; border: 1.5px dashed var(--mint); display: none; }
        .client-info-display.active { display: block; }

        /* DASHBOARD CÁLCULOS */
        .calculation-results > div {
            background: #0F172A !important; color: white !important; padding: 2rem !important; 
            border-radius: 24px !important; border-left: none !important; box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
        }
        .calculation-results p { display: flex; justify-content: space-between; margin-bottom: 12px; font-weight: 500; font-size: 0.85rem !important; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 8px; }
        .calculation-results strong { color: var(--mint) !important; font-family: 'Courier New', monospace; font-weight: 800; }
        #resultEquivalencias { color: rgba(255,255,255,0.4) !important; border: none !important; font-size: 11px !important; }

        /* MODALES (ESTRUCTURA ORIGINAL) */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(8px);
            z-index: 9999; display: none; align-items: center; justify-content: center;
        }
        .modal-overlay.active { display: flex !important; }
        .modal {
            background: white; border-radius: var(--radius-lg); width: 92%; 
            max-width: 600px; padding: 2.5rem; box-shadow: 0 25px 50px rgba(0,0,0,0.2); position: relative;
        }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid #F1F5F9; padding-bottom: 1rem; }
        .modal-close { background: #F8FAFB; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .modal-close:hover { background: #FFF1F2; color: #E11D48; }

        .modal-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 2rem; }
		.modal .input-group input {
    	max-width: 100%; /* Aquí sí pueden ocupar el 100% de su columna */
		}
		.modal .form-row {
   		 max-width: 500px; /* <--- Limita el ancho de la fila completa en el modal */
		}

        @media (max-width: 1100px) { .app-container { grid-template-columns: 1fr; } }

        @media (max-width: 900px) {
            .cotizacion-main {
                padding: 0 1rem;
            }
        }

        @media (max-width: 640px) {
            .cotizacion-main {
                padding: 0 0.75rem;
            }

            .cotizacion-title-card {
                padding: 1rem;
            }

            .cotizacion-title-card h1 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../layout/header.php'; ?>

    <main class="cotizacion-main">
        <div class="sheet" id="contenido">
            <!-- ENCABEZADO -->
            <div class="cotizacion-form-header">
                <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/ventas" class="cotizacion-return-btn" aria-label="Volver al módulo de ventas">
                    <span aria-hidden="true">←</span>
                    <span>Regresar</span>
                </a>
                <div class="cotizacion-title-card">
                    <h1><?= $isEditingMode ? 'Editar Cotización' : 'Crear Cotización' ?></h1>
                    <p><?= $isEditingMode ? 'Actualiza productos, condiciones y datos del cliente manteniendo el formato comercial.' : 'Genera una nueva cotización con el mismo diseño y flujo de la intranet de clientes.' ?></p>
                </div>
            </div>

            <div class="app-container">
                <!-- PANEL IZQUIERDO: NUEVA COTIZACIÓN -->
                <div class="panel">
                    <h2><?= $isEditingMode ? 'Editar Cotización' : 'Nueva Cotización' ?></h2>
                    <div class="panel-body">
                        
                        <!-- BUSCADOR DE CLIENTES -->
                        <div class="client-search-container">
                            <div class="client-search-box">
                                <input type="text" id="clientSearch" class="client-search-input" placeholder="Buscar cliente por nombre, email o teléfono" autocomplete="off">
                            </div>
                            <div class="client-results" id="clientResults"></div>
                            <button class="add-client-btn" id="addNewClientBtn"><span>➕</span> Agregar Nuevo Cliente</button>
                            
                            <!-- INFORMACIÓN DEL CLIENTE SELECCIONADO -->
                            <div class="client-info-display" id="selectedClientDisplay">
                                <div class="client-info-display-header" style="display:flex; justify-content:space-between; margin-bottom:12px;">
                                    <div class="client-info-display-title" id="selectedClientName" style="font-weight:800; color:var(--mint-dark);"></div>
                                    <button class="btn btn-secondary" id="changeClientBtn" style="padding:4px 12px; font-size:0.7rem;">Cambiar</button>
                                </div>
                                <div class="client-details" id="selectedClientDetails" style="font-size:0.85rem; color:var(--text-muted);"></div>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label for="quoteNumber">N° de Cotización (Automático)</label>
                            <input type="text" id="quoteNumber" placeholder="Ej: COT-001" value="<?php echo htmlspecialchars($nextQuoteNumber); ?>" readonly style="background-color: #F8FAFB; cursor: not-allowed; opacity:0.7;">
                        </div>
                        
                        <div class="input-group">
                            <label for="quoteNotes">Observaciones</label>
                            <textarea id="quoteNotes" rows="2" placeholder="Detalles adicionales..."></textarea>
                        </div>

                        <div class="input-group">
                            <label for="bagType">Tipo de Bolsa <span style="color: red;">*</span></label>
                            <input type="text" id="bagType" value="" placeholder="Ej: BOLSA DE POLIETILENO BD" required>
                        </div>

                        <div class="input-group">
                            <label for="measureMode">Modo de Medida</label>
                            <select id="measureMode">
                                <option value="standard">Dos medidas (ancho y largo)</option>
                                <option value="tubular_single">Tubular (una sola medida)</option>
                            </select>
                            <small id="measureModeHelp" style="display:block; margin-top:6px; color:#64748b; font-size:12px;">
                                En tubular se captura solo ancho. El largo se toma como referencia para estimar peso.
                            </small>
                        </div>
                        
                        <h3>Especificaciones Técnicas</h3>
                        
                        <div class="input-group">
                            <label for="unitType">Unidad de Medida</label>
                            <select id="unitType">
                                <option value="cm">Centímetros (cm)</option>
                                <option value="mm">Milímetros (mm)</option>
                                <option value="in">Pulgadas (in)</option>
                                <option value="ft">Pies (ft)</option>
                            </select>
                        </div>
                        
                        <div class="dimensions-row">
                            <div class="input-group">
                                <label for="width">Ancho</label>
                                <input type="number" id="width" min="0" value="0" step="0.1">
                            </div>
                            <div class="input-group">
                                <label for="length">Largo</label>
                                <input type="number" id="length" min="0" value="0" step="0.1">
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label for="gauge">Calibre (unidades de 0.00001 in)</label>
                            <input type="number" id="gauge" min="0" value="0" step="1" placeholder="Ej: 150">
                        </div>

                        <div class="input-group">
                            <label for="fuelle" style="display: flex; align-items: center; gap: 8px;">
                                Fuelle (opcional)
                                <input type="checkbox" id="useFuelleCheckbox">
                            </label>
                            <input type="number" id="fuelle" min="0" value="0" step="0.1" style="display: none; margin-top:10px;">
                        </div>
                        
                        <div class="input-group">
                            <label for="price">Precio</label>
                            <div style="display:flex;gap:10px;align-items:center;">
                                <input type="number" id="price" min="0.0" value="0" step="0.01" style="flex:1">
                                <select id="priceMode" style="width:140px">
                                    <option value="kg">Por kilo (kg)</option>
                                    <option value="unit">Por pieza (unidad)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label for="quantity">Cantidad</label>
                            <input type="number" id="quantity" min="1" value="1" step="1" placeholder="Cantidad de bolsas">
                        </div>
                        
                        <!-- SECCIÓN DE RESULTADOS DE CÁLCULO -->
                        <div class="calculation-results" id="calculationResults">
                            <h3>📊 Resultados de Cálculo</h3>
                            <div>
                                <p>Espesor: <strong id="resultEspesor">-- cm</strong></p>
                                <p>Volumen: <strong id="resultVolumen">-- cm³</strong></p>
                                <p>Peso por bolsa: <strong id="resultPeso">-- g</strong></p>
                                <p>Bolsas por kg: <strong id="resultBolsasKg">--</strong></p>
                                <p>Precio por bolsa: <strong id="resultPrecioBolsa">-- $</strong></p>
                                <p>Precio por kilo: <strong id="resultPrecioKg">-- $/kg</strong></p>
                                <div id="resultEquivalencias"></div>
                            </div>
                        </div>
                        
                        <div class="btn-group" style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-top:2rem;">
                            <button class="btn btn-primary" id="addQuotationBtn">
                                <span><span id="addBtnText">Agregar a Lista</span></span>
                            </button>
                            <button class="btn btn-secondary" id="clearFormBtn">
                                <span>🗑️ Limpiar</span>
                            </button>
                        </div>
                    </div> <!-- .panel-body -->
                </div> <!-- panel izquierdo -->

                <!-- SECCIÓN DERECHA: LISTA -->
                <div class="right-section">
                    <div class="panel">
                        <div class="list-toolbar" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:15px;">
                            <h2 style="margin:0;"> Lista de Cotizaciones</h2>
                            <div class="list-toolbar-actions" style="display:flex; gap:10px;">
                                <button class="btn btn-config" id="configFormatBtn"><span>Formato</span></button>
                                <button class="btn btn-success" id="saveAndGeneratePdfBtn"><span>GuardarPDF</span></button>
                                <button class="btn btn-danger" id="clearAllBtn"><span>🗑️</span></button>
                            </div>
                        </div>
                        
                        <div class="quotations-container" id="quotationsList">
                            <div class="empty-state" id="emptyState" style="text-align:center; padding:50px; color:var(--text-muted);">
                                <i data-lucide="inbox" style="width:48px; height:48px; opacity:0.2; margin-bottom:15px; display:block; margin: 0 auto;"></i>
                                <h3 style="margin:0;">No hay cotizaciones en lista</h3>
                                <p>Agrega cotizaciones usando el formulario</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL CONFIGURACIÓN -->
    <div class="modal-overlay" id="formatConfigModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Configurar Formato</h3>
                <button class="modal-close" id="formatConfigCloseBtn">&times;</button>
            </div>
            <form class="modal-form" id="formatConfigForm" style="max-height: 70vh; overflow-y: auto;">
                <div class="input-group">
                    <label for="configLogoFile">Logo Empresa</label>
                    <input type="file" id="configLogoFile" accept="image/*">
                    <div id="logoPreviewContainer" style="margin-top: 15px; text-align: center; display: none;">
                        <img id="logoPreview" src="" style="max-width: 150px; border-radius: 8px;">
                        <br><button type="button" id="clearLogoBtn" class="btn btn-danger" style="margin-top:8px; padding:4px 12px; font-size:12px; border-radius:10px;">🗑️ Eliminar</button>
                    </div>
                </div>
                <div class="input-group"><label>Nombre Empresa</label><input type="text" id="configCompanyName" value="PLÁSTICOS UNIVERSALES"></div>
                <div class="input-group"><label>Dirección</label><textarea id="configCompanyAddress" rows="2"></textarea></div>
                <div class="input-group"><label>Teléfono</label><input type="text" id="configCompanyPhone"></div>
                <div class="input-group"><label>IVA (%)</label><input type="number" id="configIvaRate" value="16"></div>
                <div class="input-group"><label>Vigencia (días)</label><input type="number" id="configQuoteValidityDays" value="35"></div>
                <div class="input-group"><label>Términos</label><textarea id="configTermsText" rows="4"></textarea></div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="formatConfigResetBtn">Restaurar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL CLIENTE -->
    <div class="modal-overlay" id="clientModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Agregar Nuevo Cliente</h3>
                <button class="modal-close" id="modalCloseBtn">&times;</button>
            </div>
            <form class="modal-form" id="clientForm">
                <input type="hidden" id="clientId">
                <div class="form-row" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                    <div class="input-group"><label>Nombre *</label><input type="text" id="modalName" required></div>
                    <div class="input-group"><label>Email</label><input type="email" id="modalEmail"></div>
                </div>
                <div class="form-row" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-top:10px;">
                    <div class="input-group"><label>Teléfono</label><input type="tel" id="modalPhone"></div>
                    <div class="input-group"><label>Empresa</label><input type="text" id="modalCompany"></div>
                </div>
                <div class="input-group" style="margin-top:10px;"><label>Contacto</label><input type="text" id="modalContactName"></div>
                <div class="input-group"><label>Dirección</label><textarea id="modalAddress" rows="2"></textarea></div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="modalCancelBtn">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let clientsDatabase = <?php echo $clientsJson; ?> || [];
        let quotations = <?php echo $quotationsJson; ?> || [];
        lucide.createIcons();
    </script>
    <script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/js/cotizaciones.js?v=<?php echo time(); ?>"></script>
    <footer><?php include __DIR__ . '/../layout/footer.php'; ?></footer>
</body>
</html>