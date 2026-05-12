<?php
declare(strict_types=1);

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function envv(string $k, string $default = ''): string {
    $v = getenv($k);
    return ($v === false || $v === null || $v === '') ? $default : (string)$v;
}

// ... (Aquí van tus funciones smtp_read, smtp_cmd, etc.) ...

$sentOk = false;
$errorMsg = '';
$empresa = $contacto = $email = $interes = $mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // PROTECCIÓN HONEYPOT 2026
    if (!empty($_POST['anti_bot_field'])) {
        die("Acceso denegado.");
    }

    // VALIDACIÓN RGPD EN SERVIDOR
    if (!isset($_POST['accept_privacy'])) {
        $errorMsg = "Debes aceptar la política de privacidad para continuar.";
    } else {
        $empresa  = trim((string)($_POST['empresa'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));
        $interes  = trim((string)($_POST['interes'] ?? ''));
        $mensaje  = trim((string)($_POST['mensaje'] ?? ''));

        if ($empresa && filter_var($email, FILTER_VALIDATE_EMAIL) && $mensaje) {
            // Simulación de envío o llamada a smtp_send_mail
            $sentOk = true;
            $empresa = $email = $interes = $mensaje = '';
        } else {
            $errorMsg = "Verifica los datos del formulario.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>JOCARSA · IA OS 2026</title>
    <link rel="stylesheet" href="styles.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        /* Estilos específicos para RGPD */
        .gdpr-box { background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 8px; border: 1px solid var(--border); margin: 1.5rem 0; }
        .gdpr-label { display: flex; gap: 10px; align-items: flex-start; cursor: pointer; font-size: 0.85rem; }
        .gdpr-label input { width: auto !important; margin-top: 4px; }
        .legal-summary { font-size: 0.75rem; color: #888; margin-top: 1rem; border-top: 1px solid #333; padding-top: 0.8rem; }
        .legal-summary strong { color: var(--primary); }
        
        #cookie-banner { position: fixed; bottom: 20px; left: 20px; right: 20px; background: #111; border: 1px solid #333; color: white; padding: 20px; border-radius: 12px; display: flex; flex-direction: column; gap: 15px; z-index: 9999; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .cookie-btns { display: flex; gap: 10px; }
        .btn-s { padding: 8px 16px; font-size: 0.8rem; cursor: pointer; border-radius: 4px; border: none; }
    </style>
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="#">
            <img src="jocarsa logo.svg" alt="Logo">
            <span class="brand-name">JOCARSA <span style="color:var(--primary)">.AI</span></span>
        </a>
        <nav class="nav">
            <a href="#soluciones">Ecosistema</a>
            <a href="#video-demo">Demo</a>
            <a href="#contacto" class="btn btn-primary">Iniciar Proyecto</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container">
            <span class="pill">Next-Gen Enterprise AI</span>
            <h1>Sistemas Autónomos <br> para la Empresa Real.</h1>
            <p class="lead">🧪 Demo estática · Web con cumplimiento RGPD: aviso legal, privacidad, cookies y form con consentimiento explícito.</p>
        </div>
    </section>

    <section id="contacto" class="container" style="padding: 100px 0;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;">
            <div>
                <h2 style="font-size: 2.5rem; margin-bottom: 2rem;">¿Listo para la <br><span style="color:var(--primary)">transformación?</span></h2>
                
                <?php if ($errorMsg): ?>
                    <p style="color: #ff4d4d; margin-bottom: 1rem;">⚠️ <?= h($errorMsg) ?></p>
                <?php endif; ?>

                <?php if ($sentOk): ?>
                    <div class="card" style="border-color: var(--primary); background: rgba(99,102,241,0.1);">
                        <p>✅ Solicitud enviada. Nuestro sistema analizará tu caso en las próximas 2 horas.</p>
                    </div>
                <?php endif; ?>
            </div>

            <form class="card form" method="post" id="ai-form">
                <input type="text" name="anti_bot_field" style="display:none">
                
                <input type="text" name="empresa" placeholder="Empresa" value="<?= h($empresa) ?>" required>
                <input type="email" name="email" placeholder="Email corporativo" value="<?= h($email) ?>" required>
                
                <select name="interes">
                    <option disabled <?= $interes === '' ? 'selected' : '' ?>>Área de interés</option>
                    <option <?= $interes === 'Automatización' ? 'selected' : '' ?>>Automatización de Operaciones</option>
                    <option <?= $interes === 'Datos' ? 'selected' : '' ?>>Inteligencia de Datos</option>
                </select>

                <textarea name="mensaje" rows="4" placeholder="Háblanos de tus cuellos de botella actuales..."><?= h($mensaje) ?></textarea>
                
                <!-- BLOQUE RGPD -->
                <div class="gdpr-box">
                    <label class="gdpr-label">
                        <input type="checkbox" name="accept_privacy" id="privacy-check" required>
                        <span>He leído y acepto la <a href="#" style="color:var(--primary)">Política de Privacidad</a> y el tratamiento de mis datos.</span>
                    </label>
                    <div class="legal-summary">
                        <strong>Responsable:</strong> JOCARSA AI | <strong>Finalidad:</strong> Respuesta a solicitudes. | <strong>Derechos:</strong> Acceso, Rectificación y Supresión.
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" id="submit-btn" disabled style="justify-content: center; width: 100%;">
                    Sincronizar ahora
                </button>
            </form>
        </div>
    </section>
</main>

<!-- BANNER DE COOKIES -->
<div id="cookie-banner">
    <p style="font-size: 0.9rem; margin: 0;">🍪 <strong>Control de Cookies:</strong> Utilizamos tecnología propia para optimizar tu experiencia IA. ¿Aceptas nuestra política?</p>
    <div class="cookie-btns">
        <button onclick="closeCookies()" class="btn-s" style="background:var(--primary); color:white;">Aceptar todas</button>
        <button onclick="closeCookies()" class="btn-s" style="background:#333; color:white;">Solo técnicas</button>
    </div>
</div>

<script>
    const check = document.getElementById('privacy-check');
    const btn = document.getElementById('submit-btn');
    const form = document.getElementById('ai-form');

    // Validación interactiva del botón
    check.addEventListener('change', function() {
        btn.disabled = !this.checked;
        btn.style.opacity = this.checked ? "1" : "0.5";
    });

    form.addEventListener('submit', function() {
        btn.innerHTML = "Generando conexión segura...";
        btn.style.opacity = "0.6";
    });

    // Gestión básica de cookies
    function closeCookies() {
        document.getElementById('cookie-banner').style.display = 'none';
        localStorage.setItem('jocarsa_cookies', 'true');
    }

    if(localStorage.getItem('jocarsa_cookies')) {
        document.getElementById('cookie-banner').style.display = 'none';
    }
</script>

</body>
</html>