<?php require_once __DIR__ . '/../../app/middlewares/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Equipos | Plásticos Universales</title>
    
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Outfit:wght@700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="/assets/css/main.css?v=<?php echo time(); ?>">

    <style>
        :root {
            --mint: #00D094;
            --mint-soft: #F0FFF9;
            --text-dark: #1A202C;
            --text-muted: #718096;
            --radius-premium: 28px;
            --shadow-soft: 0 10px 25px rgba(0, 0, 0, 0.03);
            --shadow-hover: 0 20px 40px rgba(0, 208, 148, 0.12);
        }

        body { 
            background-color: #F8FAFB; 
            font-family: 'Inter', sans-serif; 
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            animation: fadeInPage 0.6s ease-out;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* CABECERA ESTILO MINT */
        .page-header {
            text-align: center;
            margin-bottom: 4rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .btn-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 0.7rem 1.4rem;
            border-radius: 50px;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.02);
            align-self: flex-start;
            margin-bottom: 2rem;
        }

        .btn-pill:hover {
            color: var(--mint);
            transform: translateX(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .header-tag {
            background: var(--mint-soft);
            color: var(--mint);
            padding: 0.4rem 1.2rem;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 1rem;
        }

        .header-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            margin: 0;
            letter-spacing: -1.5px;
        }

        .header-desc {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-top: 0.8rem;
            max-width: 500px;
        }

        /* GRID DE EQUIPOS */
        .equipos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2.5rem;
            padding-bottom: 4rem;
        }

        /* TARJETA PREMIUM */
        .equipo-card {
            background: white;
            border-radius: var(--radius-premium);
            padding: 2.5rem;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        .equipo-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 6px;
            background: var(--mint-soft);
            transition: background 0.3s;
        }

        .equipo-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(0, 208, 148, 0.2);
        }

        .equipo-card:hover::before {
            background: var(--mint);
        }

        .icon-container {
            width: 100px;
            height: 100px;
            background: var(--mint-soft);
            color: var(--mint);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            transition: transform 0.5s ease;
        }

        .equipo-card:hover .icon-container {
            transform: scale(1.1) rotate(5deg);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0 0 0.8rem 0;
            letter-spacing: -0.5px;
        }

        .card-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-subtitle i {
            transition: transform 0.3s;
        }

        .equipo-card:hover .card-subtitle i {
            transform: translateX(5px);
            color: var(--mint);
        }

        /* EMPTY STATE */
        .empty-state {
            grid-column: 1/-1;
            text-align: center;
            background: white;
            padding: 5rem;
            border-radius: var(--radius-premium);
            border: 2px dashed #edf2f7;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<?php include __DIR__ . '/../layout/header.php'; ?>

<main>
    <div class="page-header">
        <a href="/index.php?controller=Mantenimiento" class="btn-pill">
            <i data-lucide="chevron-left"></i> Regresar al Panel
        </a>
        
        <div class="header-tag">Inventario Maquinaria</div>
        <h1 class="header-title">Catálogo de Equipos</h1>
        <p class="header-desc">Explora lasmaquinas y consulta las hojas de vida técnica.</p>
    </div>

    <div class="equipos-grid">
        <?php if (empty($equipos)): ?>
            <div class="empty-state">
                <i data-lucide="package-search" style="width: 60px; height: 60px; margin-bottom: 1.5rem; opacity: 0.3;"></i>
                <p style="font-size: 1.2rem; font-weight: 600;">No hay equipos registrados actualmente.</p>
                <p>Las máquinas aparecerán aquí una vez sean añadidas al sistema.</p>
            </div>
        <?php else: ?>
            <?php foreach ($equipos as $eq): ?>
                <?php
                $esTexto = is_string($eq);
                $nombre = $esTexto ? trim($eq) : trim((string)($eq['nombre'] ?? ''));
                if ($nombre === '') continue;

                $id = $esTexto ? $nombre : ($eq['machine_id'] ?? $nombre);
                ?>
                <a href="index.php?controller=Mantenimiento&action=detalle_equipo&equipo=<?php echo urlencode($id); ?>" class="equipo-card">
                    <div class="icon-container">
                        <i data-lucide="factory" style="width: 45px; height: 45px;"></i>
                    </div>
                    <h3 class="card-title"><?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p class="card-subtitle">
                        Hoja de Vida Técnica <i data-lucide="arrow-right" style="width: 16px;"></i>
                    </p>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</main>

<footer>
    <?php include __DIR__ . '/../layout/footer.php'; ?>
</footer>

<script>
    // Inicializar iconos
    lucide.createIcons();
</script>

</body>
</html>