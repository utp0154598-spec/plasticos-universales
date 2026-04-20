<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>404 | Plásticos Universales</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<style>
:root {
    --primary-blue: #1f6fb2;
    --secondary-blue: #3498db;
    --primary-green: #74b42c;
    --secondary-green: #2ecc71;
    --dark: #0f172a;
    --light: #f8fafc;
    --text: #334155;
    --gray: #64748b;
    --shadow: 0 15px 40px rgba(0,0,0,0.1);
    --transition: all 0.3s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8fafc, #eef2f7);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--text);
    padding: 20px;
    position: relative;
    overflow-x: hidden;
}

/* BLOBS DE FONDO */
.background-blobs {
    position: fixed;
    width: 100%;
    height: 100%;
    z-index: 0;
    overflow: hidden;
}

.blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(40px);
    opacity: 0.15;
    animation: float 20s infinite ease-in-out;
}

.blob-1 {
    width: clamp(200px, 40vw, 500px);
    height: clamp(200px, 40vw, 500px);
    background: radial-gradient(circle at 30% 30%, var(--primary-blue), transparent 70%);
    top: -10%;
    left: -10%;
}

.blob-2 {
    width: clamp(150px, 30vw, 400px);
    height: clamp(150px, 30vw, 400px);
    background: radial-gradient(circle at 70% 70%, var(--primary-green), transparent 70%);
    bottom: -15%;
    right: -10%;
    animation-delay: 5s;
}

@keyframes float {
    0% { transform: translateY(0) translateX(0) scale(1); }
    33% { transform: translateY(-50px) translateX(30px) scale(1.05); }
    66% { transform: translateY(20px) translateX(-20px) scale(0.95); }
    100% { transform: translateY(0) translateX(0) scale(1); }
}

/* CONTENEDOR PRINCIPAL */
.container {
    max-width: 900px;
    width: 100%;
    padding: clamp(30px, 5vw, 60px);
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    box-shadow: var(--shadow);
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: clamp(30px, 5vw, 60px);
    align-items: center;
    z-index: 1;
    position: relative;
    border: 1px solid rgba(255, 255, 255, 0.2);
    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* LOGO */
.logo {
    text-align: left;
    margin-bottom: clamp(20px, 4vw, 30px);
}

.logo img {
    max-width: clamp(200px, 25vw, 300px);
    height: auto;
}

/* TEXTO */
.text-content {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.error-code {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 10px;
}

h1 {
    font-size: clamp(72px, 10vw, 120px);
    line-height: 1;
    color: var(--primary-blue);
    font-weight: 800;
    text-shadow: 3px 3px 0 rgba(31, 111, 178, 0.1);
}

h2 {
    font-size: clamp(20px, 4vw, 32px);
    margin: 5px 0;
    color: var(--dark);
    font-weight: 600;
    line-height: 1.2;
}

p {
    font-size: clamp(14px, 3vw, 18px);
    line-height: 1.6;
    color: #475569;
    margin-bottom: 10px;
}

/* BADGE */
.badge {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 24px;
    background: linear-gradient(90deg, var(--primary-green), var(--primary-blue));
    color: #fff;
    font-size: clamp(12px, 2.5vw, 15px);
    letter-spacing: 0.5px;
    border-radius: 50px;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(31, 111, 178, 0.2);
    max-width: fit-content;
}

/* ELEMENTO VISUAL */
.visual {
    width: 100%;
    height: 100%;
    min-height: 300px;
    background: linear-gradient(135deg, rgba(31, 111, 178, 0.1), rgba(116, 180, 44, 0.1));
    border-radius: 16px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0 0 20px rgba(0,0,0,0.05);
}

.visual::before {
    content: "404";
    position: absolute;
    font-size: clamp(120px, 20vw, 200px);
    font-weight: 900;
    color: rgba(31, 111, 178, 0.05);
    transform: rotate(-15deg);
}

/* FOOTER */
footer {
    margin-top: 40px;
    font-size: clamp(12px, 2.5vw, 14px);
    color: var(--gray);
    text-align: center;
    z-index: 1;
    padding: 20px;
    width: 100%;
    max-width: 800px;
}

/* RESPONSIVE DESIGN */
@media (max-width: 900px) {
    .container {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 40px;
    }
    
    .logo {
        text-align: center;
    }
    
    .badge {
        margin-left: auto;
        margin-right: auto;
    }
    
    .visual {
        min-height: 250px;
        order: -1;
    }
    
    .error-code {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .container {
        padding: 25px;
    }
    
    .visual {
        min-height: 200px;
    }
}
</style>
</head>

<body>
<!-- BLOBS DE FONDO -->
<div class="background-blobs">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
</div>

<div class="container">
    <div class="text-content">
        <div class="logo">
            <img src="/logo_plasticos_universales.png" alt="Plásticos Universales">
        </div>

        <div class="error-code">
            <h1>404</h1>
        </div>
        
        <h2>Página no encontrada</h2>
        
        <p>
            La dirección a la que intentas acceder no existe o no está disponible.
            Es posible que el recurso haya sido movido, eliminado o que no cuentes
            con los permisos necesarios para visualizarlo.
        </p>

        <div class="badge">
            PLÁSTICOS UNIVERSALES · INTRANET
        </div>
    </div>

    <div class="visual"></div>
</div>

<footer>
    <p>© 2026 Plásticos Universales · Sistema Interno</p>
</footer>

</body>
</html>