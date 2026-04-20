<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Mantenimiento | Plásticos Universales</title>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">
    <style>
        /* BTN VOLVER STANDARD */
        .back-container {
            padding: 0.5rem 0;
            margin-bottom: 1rem;
        }
        
        .btn-back-custom {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #546e7a;
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            background-color: #f5f5f5;
            border: 1px solid #cfd8dc;
            transition: all 0.2s ease;
        }
        
        .btn-back-custom:hover {
            background-color: #eceff1;
            color: #37474f;
            transform: translateX(-3px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* PAPER SHEET STYLES */
        .paper-sheet {
            background: #fffbe6;
            background-image: linear-gradient(#e1e1e1 1px, transparent 1px);
            background-size: 100% 1.5rem;
            border: 1px solid #dcdcdc;
            box-shadow: 5px 5px 15px rgba(0,0,0,0.1);
            padding: 3rem;
            position: relative;
            max-width: 900px;
            margin: 0 auto;
            border-radius: 4px;
            font-family: 'Segoe UI', cursive, sans-serif;
        }

        .paper-sheet::before {
            content: "";
            position: absolute;
            top: 0;
            left: 20px;
            bottom: 0;
            width: 2px;
            border-left: 2px dashed #ccc;
        }

        

        .machine-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* Layout for header area: machine info + photo */
        .header-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 1.5rem;
            align-items: start;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .info-label {
            font-weight: bold;
            font-size: 1.2rem;
            color: #444;
            min-width: 80px;
        }

        .info-value {
            font-size: 1.3rem;
            color: var(--color-primary);
            font-family: 'Segoe UI', sans-serif;
            border-bottom: 1px solid #999;
            flex: 1;
            padding-bottom: 2px;
        }

        .photo-box {
            border: 2px solid #555;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.5);
            color: #777;
            font-style: italic;
            position: relative;
            border-radius: 4px;
        }
        
        .photo-placeholder { text-align: center; }
        .section-title { font-size: 1.4rem; color: #333; font-weight: bold; margin-top: 1.5rem; margin-bottom: 1rem; text-decoration: underline; }
        .info-list { list-style-type: disc; padding-left: 2rem; font-size: 1.1rem; color: #555; }
        .info-list li { margin-bottom: 0.5rem; }
        .checklist-container { margin-top: 2rem; border: 2px solid #555; padding: 1.5rem; background: rgba(255,255,255,0.6); border-radius: 8px; }
        .task-row { display: flex; justify-content: space-between; align-items: center; padding: 0.8rem 0; border-bottom: 1px dashed #aaa; }
        .task-row:last-child { border-bottom: none; }
        .task-desc { font-size: 1.1rem; font-weight: 500; }
        .task-options { display: flex; gap: 1.5rem; }
        .option-label { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: bold; }
        .action-buttons { margin-top: 2rem; text-align: right; }
        
        /* Edit specific styling */
        .edit-badge {
            background-color: #ff9800;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            position: absolute;
            top: -15px;
            right: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .paper-sheet { padding: 1.5rem; }
            .header-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .info-row { flex-direction: column; align-items: flex-start; gap: 0.2rem; }
            .info-label { font-size: 1rem; }
            .info-value { width: 100%; font-size: 1.1rem; }
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <!-- BOTÓN VOLVER -->
    <div class="back-container" style="max-width: 900px; margin: 0 auto;">
        <a href="javascript:history.back()" class="btn-back-custom">
            ⬅ Volver
        </a>
    </div>

    <!-- MESSAGE CONTAINER -->
    <div id="message-container" style="max-width: 900px; margin: 0 auto 1rem auto;"></div>

    <div class="paper-sheet">
        <div class="edit-badge">✏️ MODO EDICIÓN #<?php echo $registro['id']; ?></div>
        
        <!-- HEADER MAQUINA & FOTO -->
        <form id="edit-preventivo-form">
            <input type="hidden" name="id" value="<?php echo $registro['id']; ?>">
            
            <div class="header-grid">
                <div class="machine-info">
                    <div class="info-row">
                        <span class="info-label">Equipo:</span>
                        <select id="equipo" name="equipo" class="custom-select info-value" style="background: transparent; border: none; border-bottom: 1px solid #555; width: 100%;" required>
                            <option value="">-- Seleccionar --</option>
                            <?php if (!empty($maquinas) && is_array($maquinas)): ?>
                                <?php foreach ($maquinas as $m): ?>
                                    <?php $nombreMaquina = trim((string)($m['nombre'] ?? '')); ?>
                                    <?php if ($nombreMaquina === '') continue; ?>
                                    <option value="<?php echo htmlspecialchars($nombreMaquina, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (($registro['equipo'] ?? '') === $nombreMaquina) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($nombreMaquina, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Año:</span>
                        <span class="info-value">2019</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Modelo:</span>
                        <span class="info-value">XJ-500 Pro</span>
                    </div>
                </div>

                <div class="photo-box">
                    <div class="photo-placeholder">
                        <div style="font-size: 2rem;">📷</div>
                        <div>Foto referencial</div>
                    </div>
                </div>
            </div>

            <div class="section-title">Información Técnica:</div>
            <ul class="info-list">
                <li>📘 Manuales de operación (PDF)</li>
                <li>📋 Fichas técnicas</li>
                <li>📐 Diagrama eléctrico y mecánico</li>
            </ul>

            <div class="section-title">Tareas de Mantenimiento:</div>
            
            <div class="checklist-container">
                <div class="task-row">
                    <div class="task-desc">1. Lubricar puntos de rotación</div>
                    <div class="task-options">
                        <label class="option-label"><input type="radio" name="tarea1" value="si" <?php echo (isset($tareas['tarea1']) && $tareas['tarea1'] == 'si') ? 'checked' : ''; ?>> Si</label>
                        <label class="option-label"><input type="radio" name="tarea1" value="no" <?php echo (!isset($tareas['tarea1']) || $tareas['tarea1'] == 'no') ? 'checked' : ''; ?>> No</label>
                    </div>
                </div>

                <div class="task-row">
                    <div class="task-desc">2. Verificar tensión de correas</div>
                    <div class="task-options">
                        <label class="option-label"><input type="radio" name="tarea2" value="si" <?php echo (isset($tareas['tarea2']) && $tareas['tarea2'] == 'si') ? 'checked' : ''; ?>> Si</label>
                        <label class="option-label"><input type="radio" name="tarea2" value="no" <?php echo (!isset($tareas['tarea2']) || $tareas['tarea2'] == 'no') ? 'checked' : ''; ?>> No</label>
                    </div>
                </div>

                <div class="task-row">
                    <div class="task-desc">3. Limpieza de filtros de aire</div>
                    <div class="task-options">
                        <label class="option-label"><input type="radio" name="tarea3" value="si" <?php echo (isset($tareas['tarea3']) && $tareas['tarea3'] == 'si') ? 'checked' : ''; ?>> Si</label>
                        <label class="option-label"><input type="radio" name="tarea3" value="no" <?php echo (!isset($tareas['tarea3']) || $tareas['tarea3'] == 'no') ? 'checked' : ''; ?>> No</label>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <button type="submit" class="btn">💾 Guardar Cambios</button>
                <a href="/index.php?controller=Mantenimiento&action=preventivo" class="btn" style="background-color: #666; margin-left: 1rem;">❌ Cancelar</a>
            </div>
        </form>
    </div>
</main>

<script>
    const form = document.getElementById('edit-preventivo-form');
    const messageContainer = document.getElementById('message-container');

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerText = 'Guardando...';

        fetch('/index.php?controller=Mantenimiento&action=apiActualizarPreventivo', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerText = '💾 Guardar Cambios';
            
            if(data.success) {
                showMessage('✅ Registro actualizado correctamente', 'success');
                setTimeout(() => window.location.href = '/index.php?controller=Mantenimiento&action=preventivo', 1500);
            } else {
                showMessage('❌ Error: ' + data.error, 'error');
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.innerText = '💾 Guardar Cambios';
            showMessage('❌ Error de conexión', 'error');
        });
    });

    function showMessage(msg, type) {
        const color = type === 'success' ? '#d4edda' : '#f8d7da';
        const txtColor = type === 'success' ? '#155724' : '#721c24';
        
        messageContainer.innerHTML = `
            <div style="background: ${color}; color: ${txtColor}; padding: 1rem; border-radius: 4px; border: 1px solid ${txtColor}; text-align: center; font-weight: bold;">
                ${msg}
            </div>
        `;
    }
</script>

<footer>
       <?php include __DIR__ . '/../layout/footer.php'; ?>
    </footer>

</body>
</html>
