<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<a href="index.php?action=seleccionarCentro" class="btn btn-secondary" style="margin-bottom: 20px; display: inline-block;">← Atrás</a>

<style>
    .pendientes-header {
        background: #2c5f8d;
        color: white;
        padding: 40px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
    }

    .pendientes-header h2 {
        color: white;
        margin: 0 0 10px 0;
    }

    .pendiente-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-left: 5px solid #2c5f8d;
        transition: all 0.3s;
    }

    .pendiente-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .pendiente-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .pendiente-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .meta-item {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        border-left: 3px solid #2c5f8d;
    }

    .meta-label {
        font-weight: bold;
        color: #555;
        font-size: 0.85rem;
    }

    .meta-value {
        color: #2c5f8d;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: bold;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-group input,
    .form-group select {
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: border-color 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #2c5f8d;
        box-shadow: 0 0 8px rgba(102, 126, 234, 0.3);
    }

    .form-group input[readonly] {
        background: #f0f0f0;
        cursor: not-allowed;
    }

    .machine-notice {
        background: #d4edda;
        color: #155724;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        margin-top: 5px;
        border-left: 3px solid #28a745;
    }

    .submit-btn {
        background: #2c5f8d;
        color: white;
        padding: 14px 32px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        font-size: 1rem;
        transition: all 0.3s;
        width: 100%;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .empty-state {
        background: white;
        border-radius: 12px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .empty-state p {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 20px;
    }
</style>

<?php if (empty($pendientes)): ?>
    <div class="pendientes-header">
        <h2>🏭 Pendientes de Producción</h2>
    </div>
    <div class="empty-state">
        <p>✅ No hay tareas pendientes en este centro de trabajo</p>
        <a href="index.php?action=seleccionarCentro" class="btn" style="display: inline-block;">← Cambiar centro</a>
    </div>
<?php else: ?>
    <div class="pendientes-header">
        <h2>🏭 Pendientes de Producción</h2>
        <p>Registra la producción completada en las tareas</p>
    </div>

    <!-- SELECTOR DE MÁQUINA Y CONTROL DE STATUS -->
    <div style="background: white; padding: 25px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: grid; grid-template-columns: 1fr 1fr; gap: 25px; align-items: flex-end;">
        <div>
            <label for="filtro-maquina" style="display: block; font-weight: bold; color: #333; margin-bottom: 10px;">🖥️ Filtrar por máquina:</label>
            <select id="filtro-maquina" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 0.95rem;">
                <option value="">-- Todas las máquinas --</option>
                <?php foreach ($machines ?? [] as $m): ?>
                    <option value="<?= (int)($m['machine_id'] ?? 0) ?>"><?= htmlspecialchars($m['nombre'] ?? 'Máquina') ?></option>
                <?php endforeach; ?>
            </select>
            <small style="color: #666; display: block; margin-top: 6px;">Al elegir una máquina se muestra su siguiente orden pendiente.</small>
        </div>

        <div id="status-control" style="display: none;">
            <label style="display: block; font-weight: bold; color: #333; margin-bottom: 10px;">⚙️ Status de la Máquina:</label>
            <div style="display: flex; gap: 10px;">
                <button type="button" class="btn-status" data-status="PRODUCCION" style="flex: 1; padding: 12px; border-radius: 8px; border: 2px solid #4CAF50; background: #e8f5e9; color: #2e7d32; font-weight: bold; cursor: pointer; transition: all 0.3s;">
                    ✅ Producción
                </button>
                <button type="button" class="btn-status" data-status="MANTENIMIENTO" style="flex: 1; padding: 12px; border-radius: 8px; border: 2px solid #ff9800; background: #fff3e0; color: #e65100; font-weight: bold; cursor: pointer; transition: all 0.3s;">
                    🔧 Mantenimiento
                </button>
            </div>
            <div id="status-actual" style="margin-top: 10px; padding: 10px; background: #f0f0f0; border-radius: 8px; font-weight: bold; color: #555; text-align: center;"></div>
        </div>
    </div>

    <div>
        <?php foreach ($pendientes as $p): ?>
            <?php
            // Detectar tipo de proceso para ajustar unidades y factores desde el inicio
            $es_extrusion = (stripos($p['nombre_operacion'], 'extru') !== false || stripos($p['nombre_operacion'], 'bobina') !== false);
            $es_sellado = (stripos($p['nombre_operacion'], 'sell') !== false || stripos($p['nombre_operacion'], 'bolsa') !== false);
            
            $unidad_produccion = $es_extrusion ? 'kg' : 'piezas';
            $factor_default = $es_extrusion ? 1.0 : 0.05;
            $explicacion_factor = $es_extrusion 
                ? 'En extrusión: 1.0 = consumo directo (1 kg costal → 1 kg bobina)' 
                : 'En sellado: 0.05 = 50 gramos por pieza (ejemplo: 100 piezas = 5 kg)';
            ?>
            <div class="pendiente-card" data-machine-id="<?= $p['machine_id'] ?? 0 ?>">
                <div class="pendiente-title">
                    <?= htmlspecialchars($p['nombre_operacion']) ?>
                    <small style="color: #999; font-size: 0.8rem; font-weight: normal;">(<?= htmlspecialchars($p['orden']) ?>)</small>
                    <?php if ($p['tipo_proceso'] === 'AMBOS'): ?>
                        <span style="background: #ff6b6b; color: white; padding: 4px 10px; border-radius: 4px; font-size: 0.7rem; margin-left: 10px;">MÚLTIPLES PROCESOS</span>
                    <?php endif; ?>
                </div>

                <div class="pendiente-meta">
                    <div class="meta-item">
                        <div class="meta-label">Producto</div>
                        <div class="meta-value" style="font-size: 1rem; color: #333;"><?= htmlspecialchars($p['producto']) ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Planeado</div>
                        <div class="meta-value"><?= htmlspecialchars($p['cantidad_planeada']) ?> <?= $unidad_produccion ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Producido</div>
                        <div class="meta-value"><?= htmlspecialchars($p['producido']) ?> <?= $unidad_produccion ?></div>
                    </div>
                    <div class="meta-item" style="border-left-color: #ff6b6b;">
                        <div class="meta-label">Pendiente</div>
                        <div class="meta-value" style="color: #ff6b6b;"><?= htmlspecialchars($p['pendiente']) ?> <?= $unidad_produccion ?></div>
                    </div>
                </div>

                <?php if (!empty($costalesPorOrden[$p['work_order_id']])): ?>
                    <div style="background: #e8f0ff; border-left: 4px solid #2c5f8d; padding: 15px; margin: 15px 0; border-radius: 8px;">
                        <div style="font-weight: bold; color: #333; margin-bottom: 10px; font-size: 0.95rem;">📦 Costales en uso:</div>
                        <?php foreach ($costalesPorOrden[$p['work_order_id']] as $costal): ?>
                            <div style="background: white; padding: 10px; margin-bottom: 8px; border-radius: 6px; font-size: 0.85rem;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <code style="background: #f0f0f0; padding: 3px 8px; border-radius: 4px; font-weight: bold;"><?= htmlspecialchars($costal['serial']) ?></code>
                                        <span style="color: #666; margin-left: 10px;"><?= htmlspecialchars($costal['tipo_material']) ?></span>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-weight: bold; color: #2c5f8d;"><?= number_format($costal['cantidad_usada_en_orden'] ?? 0, 2) ?> kg</div>
                                        <div style="font-size: 0.75rem; color: #999;">Disponible: <?= number_format($costal['peso_disponible'], 2) ?> kg</div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px; margin: 15px 0; border-radius: 8px; font-size: 0.85rem; color: #856404;">
                        ℹ️ A&uacute;n no se han registrado costales para esta orden
                    </div>
                <?php endif; ?>

                <form method="POST" action="index.php?action=guardarProduccion" style="background: transparent; padding: 0; margin: 0;">
                    <input type="hidden" name="operation_id" value="<?= $p['operation_id'] ?>">
                    <input type="hidden" name="lot_id" value="">
                    <input type="hidden" name="usuario_simulado" value="OPERADOR_SISTEMA">

                    <div class="form-row">
                        <div class="form-group">
                            <label>📦 Cantidad a Registrar <span style="color: #2c5f8d; font-size: 0.9rem;">(pendientes: <?= $p['pendiente'] ?> <?= $unidad_produccion ?>)</span></label>
                            <input type="number" name="cantidad" min="1" value="<?= $p['pendiente'] ?>" required 
                                   title="Puedes ingresar más del planeado">
                            <small style="color: #666;">Cantidad en <strong><?= $unidad_produccion ?></strong></small>
                        </div>

                        <div class="form-group">
                            <label>🗑️ Merma / Desecho</label>
                            <input type="number" name="merma" min="0" value="0" title="Kilos o unidades de rechazo">
                        </div>

                        <div class="form-group">
                            <label>⚙️ Máquina <?= $p['machine_id'] ? '✓' : ($p['tipo_proceso'] === 'AMBOS' ? '⚠️' : '') ?></label>
                            <?php if ($p['machine_id']): ?>
                                <input type="text" value="<?= htmlspecialchars($p['machine_nombre']) ?>" readonly>
                                <input type="hidden" name="machine_id" value="<?= $p['machine_id'] ?>">
                                <div class="machine-notice">✓ Máquina asignada en planeación</div>
                            <?php else: ?>
                                <select name="machine_id" <?= $p['tipo_proceso'] === 'AMBOS' ? 'required' : '' ?>>
                                    <option value="">-- Auto-asignar --</option>
                                    <?php if (!empty($machines)): ?>
                                        <?php foreach ($machines as $m): ?>
                                            <option value="<?= $m['machine_id'] ?>">
                                                <?= htmlspecialchars($m['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <?php if ($p['tipo_proceso'] === 'AMBOS'): ?>
                                    <small style="color: #ff6b6b; font-weight: bold;">⚠️ Esta orden tiene múltiples procesos. Selecciona la máquina correcta para este paso.</small>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>📝 Observaciones / Incidencias</label>
                        <input type="text" name="observaciones" placeholder="Notas sobre la producción...">
                    </div>

                    <!-- Registro de consumo de materia prima -->
                    <!-- Selector simple: un solo costal por operación -->
                    <div style="background: <?= $es_extrusion ? '#f0f8ff' : '#fff8e1' ?>; border: 2px solid <?= $es_extrusion ? '#2c5f8d' : '#ffa726' ?>; border-radius: 8px; padding: 20px; margin: 20px 0;">
                        <h3 style="color: <?= $es_extrusion ? '#2c5f8d' : '#f57c00' ?>; margin: 0 0 15px 0; font-size: 1.1rem;">
                            <?php if ($es_extrusion): ?>
                                🔄 Costal de Resina
                            <?php else: ?>
                                📦 Material a Consumir
                            <?php endif; ?>
                        </h3>
                        
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 12px;">
                            <?php if ($es_extrusion): ?>
                                Selecciona el costal de resina. Se consumirá automáticamente 1 kg costal = 1 kg bobina.
                            <?php else: ?>
                                Selecciona el costal. Se consumirán automáticamente 50g por pieza producida.
                            <?php endif; ?>
                        </p>

                        <?php if (!empty($costalesDisponibles)): ?>
                            <select name="bag_id" id="bag_select_<?= $p['operation_id'] ?>" 
                                    style="width: 100%; padding: 10px; border: 2px solid <?= $es_extrusion ? '#2c5f8d' : '#ffa726' ?>; 
                                           border-radius: 4px; font-size: 14px; background-color: white;">
                                <option value="">-- Seleccionar costal --</option>
                                <?php foreach ($costalesDisponibles as $costal): ?>
                                    <option value="<?= $costal['bag_id'] ?>">
                                        📌 <?= htmlspecialchars($costal['serial']) ?> 
                                        (<?= htmlspecialchars($costal['tipo_material']) ?>, 
                                        <?= number_format($costal['peso_disponible'], 1) ?> kg disponible)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="factor_conversion" value="<?= $factor_default ?>">
                        <?php else: ?>
                            <div style="padding: 12px; background-color: #ffebee; border: 1px solid #ef5350; 
                                       border-radius: 4px; color: #c62828; font-size: 13px;">
                                ⚠️ No hay costales disponibles en stock. Registra uno en Materia Prima.
                            </div>
                        <?php endif; ?>
                    </div>

                    <input type="hidden" name="work_order_id" value="<?= $p['work_order_id'] ?>">

                    <button type="submit" class="submit-btn">✅ Registrar Producción</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
    // Datos de máquinas
    const machines = <?= json_encode($machines ?? []) ?>;
    const workCenterId = <?= (int)$work_center_id ?>;
    const filtroMaquina = document.getElementById('filtro-maquina');
    const statusControl = document.getElementById('status-control');

    // Evento al cambiar máquina
    if (filtroMaquina) filtroMaquina.addEventListener('change', function() {
        const machineId = this.value;
        const tarjetas = document.querySelectorAll('.pendiente-card');

        if (machineId === '') {
            // Mostrar todas
            tarjetas.forEach(t => t.style.display = 'block');
            if (statusControl) statusControl.style.display = 'none';
        } else {
            // Mostrar solo la PRIMERA orden (siguiente disponible)
            let primeraMostrada = false;
            tarjetas.forEach(t => {
                const tMachineId = t.getAttribute('data-machine-id');
                if (tMachineId === machineId && !primeraMostrada) {
                    t.style.display = 'block';
                    primeraMostrada = true;
                } else {
                    t.style.display = 'none';
                }
            });
            if (statusControl) statusControl.style.display = 'grid';
            actualizarStatusMaquina(parseInt(machineId));
        }
    });

    function actualizarStatusMaquina(machineId) {
        const machine = machines.find(m => m.machine_id === machineId);
        if (machine) {
            const statusDiv = document.getElementById('status-actual');
            const estado = machine.estado_actual || machine.estado_maquina || 'PRODUCCION';
            const color = estado === 'PRODUCCION' ? '#4CAF50' : '#ff9800';
            const icono = estado === 'PRODUCCION' ? '✅' : '🔧';
            statusDiv.textContent = icono + ' Estado actual: ' + estado;
            statusDiv.style.borderLeft = '4px solid ' + color;
            
            // Actualizar botones
            document.querySelectorAll('.btn-status').forEach(btn => {
                const btnEstado = btn.getAttribute('data-status');
                if (btnEstado === estado) {
                    btn.style.background = btnEstado === 'PRODUCCION' ? '#4CAF50' : '#ff9800';
                    btn.style.color = 'white';
                    btn.style.transform = 'scale(1.05)';
                } else {
                    btn.style.background = btnEstado === 'PRODUCCION' ? '#e8f5e9' : '#fff3e0';
                    btn.style.color = btnEstado === 'PRODUCCION' ? '#2e7d32' : '#e65100';
                    btn.style.transform = 'scale(1)';
                }
            });
        }
    }

    // Botones para cambiar status
    document.querySelectorAll('.btn-status').forEach(btn => {
        btn.addEventListener('click', function() {
            const machineId = filtroMaquina ? filtroMaquina.value : '';
            if (!machineId) {
                alert('Selecciona una máquina primero');
                return;
            }

            const nuevoStatus = this.getAttribute('data-status');
            cambiarStatusMaquina(parseInt(machineId), nuevoStatus);
        });
    });

    function cambiarStatusMaquina(machineId, nuevoStatus) {
        // Crear formulario y enviar solicitud
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'index.php?action=cambiarStatusMaquina';
        
        const inputMachine = document.createElement('input');
        inputMachine.type = 'hidden';
        inputMachine.name = 'machine_id';
        inputMachine.value = machineId;
        
        const inputStatus = document.createElement('input');
        inputStatus.type = 'hidden';
        inputStatus.name = 'nuevo_status';
        inputStatus.value = nuevoStatus;
        
        form.appendChild(inputMachine);
        form.appendChild(inputStatus);
        document.body.appendChild(form);
        form.submit();
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
