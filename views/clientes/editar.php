<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/headerProduccion.php'; ?>

<?php
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}

$contactoCliente = '';
if (!empty($cliente)) {
    $contactoCliente = $cliente['nombre_contacto'] ?? ($cliente['contact_name'] ?? ($cliente['contacto'] ?? ''));
}

$shippingAddresses = [];
if (!empty($cliente['shipping_addresses_json'])) {
    $decodedShipping = json_decode((string)$cliente['shipping_addresses_json'], true);
    if (is_array($decodedShipping)) {
        $shippingAddresses = $decodedShipping;
    }
}
?>

<link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/main.css?v=<?= @filemtime(__DIR__ . '/../../assets/css/main.css') ?: time(); ?>">

<style>
    :root {
        --mint: #00D094;
        --mint-light: #E6FFFA;
        --bg: #F8FAFB;
        --text-dark: #2D3748;
        --text-gray: #718096;
        --white: #FFFFFF;
        --border: #EDF2F7;
        --radius: 20px;
    }

    .cliente-form-main {
        max-width: 1250px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        background-color: var(--bg);
    }

    .cliente-form-header {
        margin-bottom: 1.25rem;
    }

    .cliente-return-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: 1px solid var(--border);
        border-radius: 50px;
        background: var(--white);
        color: var(--text-gray);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }

    .cliente-return-btn:hover {
        background: #FCFDFF;
        border-color: var(--mint);
        transform: translateY(-1px);
    }

    .cliente-title-card {
        margin-top: 0.9rem;
        background: var(--white);
        border-radius: var(--radius);
        padding: 1.3rem 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        border: 1px solid var(--border);
    }

    .cliente-title-card h1 {
        margin: 0;
        font-size: 2rem;
        font-weight: 800;
		color: var(--text-dark);
        letter-spacing: -0.8px;
    }

    .cliente-title-card p {
        margin: 0.35rem 0 0;
        font-size: 1rem;
        color: var(--text-gray);
        opacity: 1;
    }

    .cliente-form-card {
        padding: 1.5rem;
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        background: var(--white);
    }

    .cliente-form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.8rem 1rem;
    }

    .cliente-form-group {
        display: flex;
        flex-direction: column;
        gap: 0.42rem;
    }

    .cliente-form-group.full {
        grid-column: 1 / -1;
    }

    .cliente-form-group label {
        margin: 0;
        font-weight: 800;
        color: var(--text-gray);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .cliente-form-group input,
    .cliente-form-group textarea {
        padding: 0.5rem 0.7rem;
        border: 1px solid var(--border);
        border-radius: 12px;
        font-size: 0.9rem;
        font-family: inherit;
        background: #F8FAFB;
        color: var(--text-dark);
        transition: all 0.2s ease;
    }

    .cliente-form-group textarea {
        min-height: 78px;
        resize: vertical;
    }

    .shipping-section {
        margin-top: 1rem;
        border-top: 1px solid var(--border);
        padding-top: 0.9rem;
    }

    .shipping-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.7rem;
    }

    .shipping-title {
        margin: 0;
        color: var(--text-dark);
        font-size: 0.95rem;
        font-weight: 800;
    }

    .shipping-list {
        display: grid;
        gap: 0.75rem;
    }

    .shipping-row {
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 0.7rem;
        background: #FCFDFF;
    }

    .shipping-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 0.65rem 0.8rem;
    }

    .shipping-grid .full {
        grid-column: 1 / -1;
    }

    .shipping-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 0.55rem;
    }

    .btn-mini {
        border: 1px solid #BDEFE1;
        background: var(--mint-light);
        color: #0F766E;
        padding: 0.38rem 0.7rem;
        border-radius: 50px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-mini.danger {
        border-color: rgba(220, 38, 38, 0.28);
        color: #b91c1c;
    }

    .cliente-form-group input:focus,
    .cliente-form-group textarea:focus {
        outline: none;
        border-color: var(--mint);
        box-shadow: 0 0 0 3px var(--mint-light);
        background: #ffffff;
    }

    .cliente-form-actions {
        margin-top: 1.1rem;
        display: flex;
        gap: 0.7rem;
        flex-wrap: wrap;
    }

    .btn-outline {
        background: #EBF4FF;
        color: #3182CE;
        border: 1px solid #D6E8FF;
        box-shadow: none;
        border-radius: 50px;
        font-weight: 700;
    }

    .btn-outline:hover {
        background: #DDEEFF;
        color: #2563EB;
        border-color: #C8E2FF;
        box-shadow: none;
    }

    .btn.btn-success {
        background: var(--mint);
        color: #ffffff;
        border-radius: 50px;
        font-weight: 800;
        border: none;
        box-shadow: 0 10px 20px rgba(0, 208, 148, 0.15);
    }

    .btn.btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 15px 25px rgba(0, 208, 148, 0.25);
    }

    .cliente-alert {
        padding: 1rem 1.1rem;
        border-radius: var(--radius);
        border: 1px solid #FED7D7;
        background: #FFF5F5;
        color: #842029;
    }

    .cliente-alert h3 {
        margin: 0 0 0.35rem;
    }

    @media (max-width: 900px) {
        .cliente-form-main {
            padding: 0 1rem;
        }

        .cliente-form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .cliente-form-main {
            padding: 0 0.75rem;
        }

        .cliente-title-card {
            padding: 1rem;
        }

        .cliente-title-card h1 {
            font-size: 1.4rem;
        }

        .cliente-form-card {
            padding: 1rem;
        }

        .cliente-form-actions {
            gap: 0.55rem;
        }

        .cliente-form-actions .btn {
            width: 100%;
        }
    }
</style>

<main class="cliente-form-main">

<div class="cliente-form-header">
    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=listarClientes" class="cliente-return-btn" aria-label="Volver al listado de clientes">
        <span aria-hidden="true">←</span>
        <span>Regresar</span>
    </a>
    <div class="cliente-title-card">
        <h1>Editar Cliente</h1>
        <p>Actualiza los datos de contacto para mantener una gestión comercial confiable.</p>
    </div>
</div>

<?php if (!$cliente): ?>
    <div class="cliente-alert">
        <h3>Cliente no encontrado</h3>
        <p>No fue posible cargar el registro solicitado.</p>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=listarClientes" class="btn btn-outline">Volver al listado</a>
    </div>
<?php else: ?>
    <div class="card cliente-form-card">
    <form method="POST" action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=actualizarCliente">
        <input type="hidden" name="customer_id" value="<?= $cliente['customer_id'] ?>">

        <div class="cliente-form-grid">
            <div class="cliente-form-group full">
                <label for="nombre">Nombre de empresa o cliente *</label>
                <input id="nombre" type="text" name="nombre" value="<?= htmlspecialchars($cliente['nombre']) ?>" minlength="3" maxlength="150" required>
                <small style="color: #94a3b8; font-size: 0.75rem;">Mínimo 3 caracteres</small>
            </div>

            <div class="cliente-form-group">
                <label for="contacto">Persona de contacto</label>
                <input id="contacto" type="text" name="contacto" value="<?= htmlspecialchars($contactoCliente) ?>" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-']+" maxlength="100">
                <small style="color: #94a3b8; font-size: 0.75rem;">Solo letras</small>
            </div>

            <div class="cliente-form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?= htmlspecialchars($cliente['email'] ?? '') ?>" maxlength="120">
                <small style="color: #94a3b8; font-size: 0.75rem;">Formato válido de email</small>
            </div>

            <div class="cliente-form-group">
                <label for="telefono">Teléfono</label>
                <input id="telefono" type="text" name="telefono" value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>" pattern="[0-9]+" inputmode="numeric" maxlength="15" minlength="10">
                <small style="color: #94a3b8; font-size: 0.75rem;">Mínimo 10 dígitos</small>
            </div>

            <div class="cliente-form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" rows="3" minlength="5" maxlength="500"><?= htmlspecialchars($cliente['direccion'] ?? '') ?></textarea>
                <small style="color: #94a3b8; font-size: 0.75rem;">Mínimo 5 caracteres</small>
            </div>

            <div class="cliente-form-group full">
                <label for="notes">Notas</label>
                <textarea id="notes" name="notes" rows="3" maxlength="1000"><?= htmlspecialchars($cliente['notes'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="shipping-section">
            <div class="shipping-header">
                <h3 class="shipping-title">Direcciones de envío (otra empresa/sucursal)</h3>
                <button type="button" class="btn-mini" id="addShippingBtn">+ Agregar dirección</button>
            </div>

            <div id="shippingList" class="shipping-list">
                <?php if (!empty($shippingAddresses)): ?>
                    <?php foreach ($shippingAddresses as $index => $shipping): ?>
                        <div class="shipping-row">
                            <div class="shipping-grid">
                                <div class="cliente-form-group">
                                    <label>Persona de contacto</label>
                                    <input type="text" name="shipping_contacto[]" value="<?= htmlspecialchars($shipping['contacto'] ?? '') ?>" maxlength="100">
                                </div>
                                <div class="cliente-form-group">
                                    <label>Teléfono</label>
                                    <input type="text" name="shipping_telefono[]" value="<?= htmlspecialchars($shipping['telefono'] ?? '') ?>" maxlength="15" inputmode="numeric">
                                </div>
                                <div class="cliente-form-group">
                                    <label>Email</label>
                                    <input type="email" name="shipping_email[]" value="<?= htmlspecialchars($shipping['email'] ?? '') ?>" maxlength="120">
                                </div>
                                <div class="cliente-form-group full">
                                    <label>Dirección de envío</label>
                                    <textarea name="shipping_direccion[]" rows="2"><?= htmlspecialchars($shipping['direccion'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <?php if ($index > 0): ?>
                                <div class="shipping-actions">
                                    <button type="button" class="btn-mini danger remove-shipping-btn">Eliminar</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="shipping-row">
                        <div class="shipping-grid">
                            <div class="cliente-form-group">
                                <label>Persona de contacto</label>
                                <input type="text" name="shipping_contacto[]" maxlength="100">
                            </div>
                            <div class="cliente-form-group">
                                <label>Teléfono</label>
                                <input type="text" name="shipping_telefono[]" maxlength="15" inputmode="numeric">
                            </div>
                            <div class="cliente-form-group">
                                <label>Email</label>
                                <input type="email" name="shipping_email[]" maxlength="120">
                            </div>
                            <div class="cliente-form-group full">
                                <label>Dirección de envío</label>
                                <textarea name="shipping_direccion[]" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="cliente-form-actions">
            <button type="submit" class="btn btn-success">Guardar cambios</button>
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/index.php?action=listarClientes" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
    </div>
<?php endif; ?>

<script>
    document.querySelector('form')?.addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        const contacto = document.getElementById('contacto').value.trim();
        const email = document.getElementById('email').value.trim();
        const telefono = document.getElementById('telefono').value.trim();
        const direccion = document.getElementById('direccion').value.trim();
        const shippingRows = Array.from(document.querySelectorAll('.shipping-row'));

        let errores = [];

        // Validar nombre
        if (!nombre) {
            errores.push('El nombre es requerido');
        } else if (nombre.length < 3) {
            errores.push('El nombre debe tener al menos 3 caracteres');
        }

        // Validar contacto (solo si se completa)
        if (contacto && !/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-']+$/.test(contacto)) {
            errores.push('La persona de contacto solo puede contener letras');
        }

        // Validar email (solo si se completa)
        if (email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                errores.push('El email no es válido');
            }
        }

        // Validar teléfono (solo si se completa)
        if (telefono) {
            if (!/^[0-9]+$/.test(telefono)) {
                errores.push('El teléfono solo puede contener números');
            } else if (telefono.length < 10) {
                errores.push('El teléfono debe tener al menos 10 dígitos');
            }
        }

        // Validar dirección (solo si se completa)
        if (direccion && direccion.length < 5) {
            errores.push('La dirección debe tener al menos 5 caracteres');
        }

        shippingRows.forEach((row, index) => {
            const contactoEnvio = (row.querySelector('input[name="shipping_contacto[]"]')?.value || '').trim();
            const telefonoEnvio = (row.querySelector('input[name="shipping_telefono[]"]')?.value || '').trim();
            const emailEnvio = (row.querySelector('input[name="shipping_email[]"]')?.value || '').trim();
            const direccionEnvio = (row.querySelector('textarea[name="shipping_direccion[]"]')?.value || '').trim();
            const rowNumber = index + 1;

            if (!contactoEnvio && !telefonoEnvio && !emailEnvio && !direccionEnvio) {
                return;
            }

            if (contactoEnvio && !/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-']+$/.test(contactoEnvio)) {
                errores.push(`Dirección de envío ${rowNumber}: contacto inválido`);
            }

            if (telefonoEnvio && !/^[0-9]+$/.test(telefonoEnvio)) {
                errores.push(`Dirección de envío ${rowNumber}: teléfono inválido`);
            }

            if (emailEnvio) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailEnvio)) {
                    errores.push(`Dirección de envío ${rowNumber}: email inválido`);
                }
            }
        });

        if (errores.length > 0) {
            e.preventDefault();
            alert('Por favor corrija los siguientes errores:\n\n• ' + errores.join('\n• '));
        }
    });

    // Validación en tiempo real para teléfono
    document.getElementById('telefono').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Validación en tiempo real para contacto (solo letras, espacios, guiones)
    document.getElementById('contacto').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-']/g, '');
    });

    const shippingList = document.getElementById('shippingList');
    const addShippingBtn = document.getElementById('addShippingBtn');

    function bindShippingRow(row) {
        const telInput = row.querySelector('input[name="shipping_telefono[]"]');
        const contactInput = row.querySelector('input[name="shipping_contacto[]"]');
        telInput?.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        contactInput?.addEventListener('input', function () {
            this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s\-']/g, '');
        });

        const removeBtn = row.querySelector('.remove-shipping-btn');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                row.remove();
            });
        }
    }

    addShippingBtn.addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'shipping-row';
        row.innerHTML = `
            <div class="shipping-grid">
                <div class="cliente-form-group">
                    <label>Persona de contacto</label>
                    <input type="text" name="shipping_contacto[]" placeholder="Ej: Laura Pérez" maxlength="100">
                </div>
                <div class="cliente-form-group">
                    <label>Teléfono</label>
                    <input type="text" name="shipping_telefono[]" placeholder="Ej: 5551234567" maxlength="15" inputmode="numeric">
                </div>
                <div class="cliente-form-group">
                    <label>Email</label>
                    <input type="email" name="shipping_email[]" placeholder="Ej: compras@empresa.com" maxlength="120">
                </div>
                <div class="cliente-form-group full">
                    <label>Dirección de envío</label>
                    <textarea name="shipping_direccion[]" rows="2" placeholder="Calle, número, colonia, ciudad, estado..."></textarea>
                </div>
            </div>
            <div class="shipping-actions">
                <button type="button" class="btn-mini danger remove-shipping-btn">Eliminar</button>
            </div>
        `;
        shippingList.appendChild(row);
        bindShippingRow(row);
    });

    document.querySelectorAll('.shipping-row').forEach(bindShippingRow);
</script>

</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>