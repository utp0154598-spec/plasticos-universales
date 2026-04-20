<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoja de Vida: <?php echo htmlspecialchars($equipo, ENT_QUOTES, 'UTF-8'); ?> | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Outfit:wght@700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">

    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --coral: #FF6B6B;
            --coral-soft: #FFF5F5;
            --text-dark: #1A202C;
            --text-muted: #718096;
            --radius-premium: 24px;
        }

        body { background-color: #F8FAFB; font-family: 'Inter', sans-serif; color: var(--text-dark); margin:0; }

        main { max-width: 1000px; margin: 0 auto; padding: 3rem 1.5rem; animation: fadeInPage 0.6s ease-out; }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* CABECERA PILL */
        .page-header { text-align: center; margin-bottom: 4rem; display: flex; flex-direction: column; align-items: center; }
        
        .btn-pill {
            display: inline-flex; align-items: center; gap: 10px; background: white; padding: 0.7rem 1.4rem;
            border-radius: 50px; color: var(--text-muted); text-decoration: none; font-weight: 700;
            font-size: 0.85rem; box-shadow: 0 10px 25px rgba(0,0,0,0.03); transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.02); align-self: flex-start; margin-bottom: 2.5rem;
        }
        .btn-pill:hover { color: var(--mint); transform: translateX(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }

        .header-tag { background: var(--mint-soft); color: var(--mint); padding: 0.4rem 1.2rem; border-radius: 50px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 1rem; }
        .header-title { font-family: 'Outfit', sans-serif; font-size: clamp(1.8rem, 5vw, 2.8rem); font-weight: 800; margin: 0; letter-spacing: -1.5px; line-height: 1.1; }

        /* STATS GRID PREMIUM */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 4rem; }
        
        .stat-card {
            background: white; padding: 2rem; border-radius: var(--radius-premium); text-align: center;
            border: 1px solid rgba(0,0,0,0.02); box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-val { font-family: 'Outfit', sans-serif; font-size: 2.5rem; font-weight: 800; color: var(--mint); line-height: 1; }
        .stat-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-top: 0.8rem; }

        /* LINEA DE TIEMPO MODERNA */
        .timeline-container { position: relative; padding: 1rem 0; }
        .timeline-line { position: absolute; left: 30px; top: 0; bottom: 0; width: 4px; background: #EDF2F7; border-radius: 10px; }

        .timeline-item { position: relative; margin-bottom: 3rem; padding-left: 80px; }
        
        .timeline-icon-box {
            position: absolute; left: 10px; top: 0; width: 44px; height: 44px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            z-index: 2; box-shadow: 0 0 0 6px #F8FAFB;
        }

        .icon-prev { background: var(--mint); color: white; }
        .icon-corr { background: var(--coral); color: white; }

        .timeline-content {
            background: white; border-radius: 20px; padding: 2rem;
            border: 1px solid rgba(0,0,0,0.02); box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .timeline-content:hover { transform: scale(1.02); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }

        .timeline-date { font-size: 0.8rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.8rem; display: block; }
        .timeline-title { font-size: 1.3rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.5px; }
        
        .badge { padding: 0.4rem 0.8rem; border-radius: 50px; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; margin-left: 0.8rem; vertical-align: middle; }
        .bg-mint { background: var(--mint-soft); color: var(--mint); }
        .bg-coral { background: var(--coral-soft); color: var(--coral); }
        
        .desc-text { color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-top: 1rem; }
    </style>
</head>
<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <div class="page-header">
        <a href="/index.php?controller=Mantenimiento&action=equipos" class="btn-pill">
            <i data-lucide="chevron-left"></i> Regresar al Catálogo
        </a>
        
        <div class="header-tag">Hoja de Vida</div>
        <h1 class="header-title"><?php echo htmlspecialchars($equipo, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p style="color: var(--text-muted); margin-top: 0.5rem; font-weight: 500;">Historial detallado de mantenimiento y fallas</p>
    </div>

    <!-- ESTADÍSTICAS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-val"><?php echo count($historialPrev); ?></div>
            <div class="stat-label">Preventivos</div>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid var(--coral-soft);">
            <div class="stat-val" style="color: var(--coral);"><?php echo count($historialMant); ?></div>
            <div class="stat-label">Correctivos</div>
        </div>
        <div class="stat-card">
            <div class="stat-val" style="color: var(--text-dark);"><?php echo count($historialPrev) + count($historialMant); ?></div>
            <div class="stat-label">Total Gral.</div>
        </div>
    </div>

    <!-- LINEA DE TIEMPO -->
    <div class="timeline-container">
        <div class="timeline-line"></div>

        <?php
        $eventos = [];
        foreach ($historialPrev as $p) { $eventos[] = ['tipo' => 'prev', 'fecha' => $p['fecha_ejecucion'] ?? '', 'data' => $p]; }
        foreach ($historialMant as $m) { $eventos[] = ['tipo' => 'corr', 'fecha' => $m['fecha'] ?? '', 'data' => $m]; }

        usort($eventos, function($a, $b) { return strtotime((string)$b['fecha']) - strtotime((string)$a['fecha']); });

        foreach ($eventos as $ev):
            $d = $ev['data'];
            $fecha = !empty($ev['fecha']) ? date('d/m/Y', strtotime($ev['fecha'])) : 'Pendiente';
            $hora = isset($d['hora']) && !empty($d['hora']) ? date('H:i', strtotime($d['hora'])) : '';
            $isPrev = ($ev['tipo'] === 'prev');
        ?>
            <div class="timeline-item">
                <div class="timeline-icon-box <?php echo $isPrev ? 'icon-prev' : 'icon-corr'; ?>">
                    <i data-lucide="<?php echo $isPrev ? 'check-circle' : 'wrench'; ?>" style="width: 22px;"></i>
                </div>
                
                <div class="timeline-content">
                    <span class="timeline-date"><?php echo htmlspecialchars(trim($fecha . ' ' . $hora), ENT_QUOTES, 'UTF-8'); ?></span>

                    <?php if ($isPrev): ?>
                        <div class="timeline-title" style="color: var(--mint);">
                            Mantenimiento Preventivo
                            <span class="badge bg-mint">Ejecutado</span>
                        </div>
                        <p class="desc-text">Se completaron las tareas de revisión y limpieza programadas según el checklist técnico de este equipo.</p>
                    <?php else: ?>
                        <div class="timeline-title" style="color: var(--coral);">
                            Orden de Trabajo #<?php echo htmlspecialchars($d['folio'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?>
                            <span class="badge bg-coral">Falla Crítica</span>
                        </div>
                        <p class="desc-text" style="font-weight: 700; color: var(--text-dark); margin-bottom: 5px;">
                            Problema: <?php echo htmlspecialchars($d['descripcion'] ?? 'Sin descripción', ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                        <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">
                            Reportado por: <?php echo htmlspecialchars($d['solicitante_nombre'] ?? ($d['solicitante'] ?? 'Anónimo'), ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($eventos)): ?>
            <div style="text-align: center; padding: 4rem; background: white; border-radius: var(--radius-premium); border: 2px dashed #edf2f7; color: var(--text-muted);">
                <i data-lucide="calendar-off" style="width: 40px; height: 40px; margin-bottom: 1rem; opacity: 0.5;"></i>
                <p style="font-weight: 700;">Este equipo aún no registra intervenciones técnicas.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <?php include __DIR__ . '/../layout/footer.php'; ?>
</footer>

<script>
    // Inicializar iconos de Lucide
    lucide.createIcons();
</script>

</body>
</html>