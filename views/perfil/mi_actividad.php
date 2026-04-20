<?php 
require_once __DIR__ . '/../../app/middlewares/auth.php'; 
$ordenes = $ordenes ?? [];
$preventivos = $preventivos ?? [];
$movimientos = $movimientos ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Actividad | Plásticos Universales</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --dark: #1A202C;
            --bg: #F8FAFB;
            --radius-lg: 28px;
            --shadow: 0 10px 40px rgba(0,0,0,0.04);
        }

        body { background: var(--bg) !important; font-family: 'Inter', sans-serif; color: var(--dark); margin: 0; }
        .main-wrapper { max-width: 1300px; margin: 2rem auto; padding: 0 1.5rem; }

        .page-header { 
            background: white; padding: 3rem; border-radius: var(--radius-lg); 
            box-shadow: var(--shadow); margin-bottom: 2.5rem; text-align: center;
            border-bottom: 5px solid var(--mint); position: relative; overflow: hidden;
        }
        .page-header h1 { font-size: 2.2rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--dark); }
        .page-header p { color: #718096; font-size: 1.1rem; }
        .header-bg-icon { position: absolute; right: -20px; top: -20px; font-size: 8rem; color: var(--mint-soft); transform: rotate(-15deg); z-index: 0; }

        .activity-layout { display: grid; grid-template-columns: 1fr 350px; gap: 2.5rem; }
        .columns-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; }

        .activity-section { 
            background: white; border-radius: var(--radius-lg); 
            box-shadow: var(--shadow); overflow: hidden; display: flex; flex-direction: column;
            border: 1px solid rgba(0,0,0,0.02); transition: transform 0.3s ease;
        }

        .section-header { 
            padding: 1.8rem; color: white; display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 1.1rem;
        }
        .mantenimiento { background: linear-gradient(135deg, #2B6CB0, #4299E1); }
        .preventivo { background: linear-gradient(135deg, #38A169, #48BB78); }
        .almacen { background: linear-gradient(135deg, #DD6B20, #ED8936); }

        .section-body { padding: 1rem; max-height: 600px; overflow-y: auto; }

        .activity-item { 
            padding: 1.2rem; border-radius: 20px; margin-bottom: 0.8rem; 
            background: #F8FAFB; border: 1px solid transparent; transition: all 0.2s;
            display: flex; gap: 15px; align-items: flex-start;
        }
        .activity-item:hover { background: white; border-color: var(--mint); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

        .item-icon-circle { 
            width: 45px; height: 45px; border-radius: 14px; display: flex; 
            align-items: center; justify-content: center; font-size: 1.2rem; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.04); flex-shrink: 0;
        }

        .item-content { flex: 1; min-width: 0; }
        .item-title { font-weight: 800; font-size: 0.95rem; color: var(--dark); margin-bottom: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .item-meta { font-size: 0.8rem; color: #718096; display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 5px; }

        .status-pill { padding: 3px 10px; border-radius: 50px; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; }
        .p-asignado { background: #FEF3C7; color: #92400E; }
        .p-cerrado { background: #F3F4F6; color: #4B5563; }
        .p-ent { background: #D1FAE5; color: #065F46; }
        .p-sal { background: #FEE2E2; color: #991B1B; }

        .item-desc { font-size: 0.82rem; color: #718096; line-height: 1.4; font-style: italic; }

        .stats-sidebar { display: flex; flex-direction: column; gap: 1.5rem; }
        .stat-card { 
            background: white; padding: 2rem; border-radius: var(--radius-lg); 
            box-shadow: var(--shadow); position: relative; border: 1px solid rgba(0,0,0,0.02);
        }
        .stat-card.dark { background: var(--dark); color: white; }
        .stat-card.mint { background: var(--mint); color: white; }
        .stat-num { font-size: 3rem; font-weight: 900; line-height: 1; margin-bottom: 5px; }
        .stat-label { font-weight: 700; font-size: 0.85rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 1px; }

        .btn-back {
            display: inline-flex; align-items: center; gap: 10px; background: white; 
            padding: 1rem 2rem; border-radius: 50px; text-decoration: none; color: var(--dark);
            font-weight: 800; box-shadow: var(--shadow); transition: 0.3s; margin-top: 2rem;
        }
        .btn-back:hover { background: var(--dark); color: white; transform: scale(1.05); }

        @media (max-width: 1024px) { .activity-layout { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="main-wrapper">
    <header class="page-header">
        <i data-lucide="activity" class="header-bg-icon"></i>
        <h1>Mi Actividad Reciente</h1>
        <p>Historial interactivo de tus operaciones y registros</p>
    </header>

    <div class="activity-layout">
        <div class="columns-grid">
            
            <!-- CORRECTIVO -->
            <div class="activity-section">
                <div class="section-header mantenimiento">
                    <i data-lucide="wrench"></i> Mantenimiento Correctivo
                </div>
                <div class="section-body">
                    <?php if(empty($ordenes)): ?>
                        <div style="padding: 3rem; text-align: center; color: #A0AEC0;">Sin actividad registrada</div>
                    <?php else: ?>
                        <?php foreach($ordenes as $orden): ?>
                            <div class="activity-item">
                                <div class="item-icon-circle">📄</div>
                                <div class="item-content">
                                    <div class="item-title">Orden #<?= $orden['folio'] ?> - <?= $orden['equipo'] ?></div>
                                    <div class="item-meta">
                                        <span><?= $orden['fecha'] ?></span>
                                        <span class="status-pill <?= strtolower($orden['estado']) == 'cerrado' ? 'p-cerrado' : 'p-asignado' ?>">
                                            <?= $orden['estado'] ?>
                                        </span>
                                    </div>
                                    <div class="item-desc">
                                        <?= substr($orden['descripcion'], 0, 60) . '...' ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PREVENTIVO -->
            <div class="activity-section">
                <div class="section-header preventivo">
                    <i data-lucide="settings"></i> Mantenimiento Preventivo
                </div>
                <div class="section-body">
                    <?php if(empty($preventivos)): ?>
                        <div style="padding: 3rem; text-align: center; color: #A0AEC0;">Sin actividad registrada</div>
                    <?php else: ?>
                        <?php foreach($preventivos as $prev): ?>
                            <div class="activity-item">
                                <div class="item-icon-circle">📋</div>
                                <div class="item-content">
                                    <div class="item-title">Checklist: <?= $prev['equipo'] ?></div>
                                    <div class="item-meta">
                                        <span><?= !empty($prev['fecha_ejecucion']) ? date('d/m/Y H:i', strtotime($prev['fecha_ejecucion'])) : 'Sin fecha' ?></span>
                                    </div>
                                    <div style="font-size: 0.8rem; color: #718096; font-style: italic;">
                                        Registro completado
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ALMACÉN -->
            <div class="activity-section">
                <div class="section-header almacen">
                    <i data-lucide="package"></i> Movimientos de Almacén
                </div>
                <div class="section-body">
                    <?php if(empty($movimientos)): ?>
                        <div style="padding: 3rem; text-align: center; color: #A0AEC0;">Sin movimientos registrados</div>
                    <?php else: ?>
                        <?php foreach($movimientos as $mov): ?>
                            <div class="activity-item">
                                <div class="item-icon-circle"><?= $mov['tipo'] == 'entrada' ? '📥' : '📤' ?></div>
                                <div class="item-content">
                                    <div class="item-title"><?= htmlspecialchars($mov['producto_nombre']) ?></div>
                                    <div class="item-meta">
                                        <span class="status-pill <?= $mov['tipo'] == 'entrada' ? 'p-ent' : 'p-sal' ?>">
                                            <?= strtoupper($mov['tipo']) ?>
                                        </span>
                                        <span style="font-weight: 700;"><?= $mov['cantidad'] ?> unidades</span>
                                    </div>
                                    <div style="font-size: 0.75rem; color: #A0AEC0;">
                                        <?= !empty($mov['fecha']) ? date('d/m H:i', strtotime($mov['fecha'])) : 'S/F' ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- SIDEBAR -->
        <div class="stats-sidebar">
            <div class="stat-card mint">
                <div class="stat-num"><?= count($ordenes) ?></div>
                <div class="stat-label">Órdenes Activas</div>
                <i data-lucide="wrench" style="position:absolute; right:20px; bottom:20px; opacity:0.1; font-size:4rem;"></i>
            </div>
            
            <div class="stat-card dark">
                <div class="stat-num"><?= count($movimientos) ?></div>
                <div class="stat-label">Movimientos Totales</div>
                <i data-lucide="shuffle" style="position:absolute; right:20px; bottom:20px; opacity:0.1; font-size:4rem;"></i>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 2rem;">
        <a href="/dashboard" class="btn-back">
            <i data-lucide="arrow-left"></i> Volver al Inicio
        </a>
    </div>
</div>

<footer style="margin-top: 4rem;">
    <?php include __DIR__ . '/../layout/footer.php'; ?>
</footer>

<script>lucide.createIcons();</script>
</body>
</html>