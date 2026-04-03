<?php

declare(strict_types=1);

session_start();

$site = require __DIR__ . '/includes/site-data.php';

if (empty($_SESSION['form_token'])) {
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}

$pageTitle = 'Pear&co | Estrategia, creatividad y tecnología para atraer mejores clientes';
$pageDescription = 'Web corporativa de ejemplo para Pear&co: una propuesta profesional, clara y orientada a convertir visitas en oportunidades reales.';
$status = $_GET['status'] ?? null;
$error = $_GET['error'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#0f3b2e">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="assets/img/hero-growth.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script defer src="assets/js/main.js"></script>
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <div class="container header-row">
                <a class="brand" href="#top" aria-label="Ir al inicio">
                    <span class="brand-mark">P&co</span>
                    <span class="brand-copy">
                        <strong><?= htmlspecialchars($site['brand']['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <small><?= htmlspecialchars($site['brand']['tagline'], ENT_QUOTES, 'UTF-8') ?></small>
                    </span>
                </a>

                <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Abrir menu principal">
                    <span></span>
                    <span></span>
                </button>

                <nav id="site-nav" class="site-nav" aria-label="Principal">
                    <?php foreach ($site['navigation'] as $item): ?>
                        <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                    <a class="button button-small" href="#contacto">Quiero hablar</a>
                </nav>
            </div>
        </header>

        <main id="top">
            <section class="hero">
                <div class="container hero-grid">
                    <div class="hero-copy" data-reveal>
                        <p class="eyebrow">Agencia de comunicación, web y transformación digital</p>
                        <h1>Una web elegante no basta. Tiene que <span>explicar</span>, <span>convencer</span> y <span>activar</span>.</h1>
                        <p class="hero-lead">
                            Esta propuesta nace con un objetivo muy claro: que Pear&co se vea como una agencia con criterio,
                            proceso y foco comercial. Menos ruido, más claridad. Menos catálogo, más clientes cualificados.
                        </p>
                        <p class="hero-note">Diseño con aire. Mensajes claros. Una presencia digital que se entiende y se recuerda.</p>
                        <div class="hero-actions">
                            <a class="button" href="#contacto">Pedir una propuesta</a>
                            <a class="button button-secondary" href="#diferencia">Ver el enfoque</a>
                        </div>

                        <ul class="hero-points" aria-label="Beneficios principales">
                            <?php foreach ($site['hero_points'] as $point): ?>
                                <li><?= htmlspecialchars($point, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="hero-visual" data-reveal>
                        <div class="hero-card hero-card-main">
                            <img src="assets/img/hero-growth.svg" alt="Ilustracion abstracta de crecimiento digital">
                        </div>
                        <div class="hero-card hero-metric metric-top">
                            <strong>Mensaje claro</strong>
                            <span>Tu cliente entiende qué haces y por qué tú.</span>
                        </div>
                        <div class="hero-card hero-metric metric-bottom">
                            <strong>Conversión real</strong>
                            <span>Más oportunidades desde una estructura pensada para captar.</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="signal-bar" aria-label="Señales de valor">
                <div class="container signal-row">
                    <span>Estrategia con criterio</span>
                    <span>Branding con intención</span>
                    <span>Web con narrativa comercial</span>
                    <span>Captación orientada al cliente</span>
                </div>
            </section>

            <section class="section" id="diagnostico">
                <div class="container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">Antes de diseñar</p>
                        <h2>Lo primero no es la web. Lo primero es entender por qué hoy no convierte más.</h2>
                        <p>
                            La versión actual transmite amplitud de servicios, pero no jerarquiza bien la promesa comercial.
                            En una web que quiere captar clientes, la claridad manda sobre la cantidad.
                        </p>
                    </div>

                    <div class="diagnostic-grid">
                        <?php foreach ($site['diagnostics'] as $card): ?>
                            <article class="info-card" data-reveal>
                                <h3><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p><?= htmlspecialchars($card['description'], ENT_QUOTES, 'UTF-8') ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="section section-tinted" id="servicios">
                <div class="container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">Servicios agrupados por resultado</p>
                        <h2>Una agencia más fácil de comprar porque está mejor explicada.</h2>
                        <p>
                            En vez de una lista infinita, ordenamos Pear&co en cuatro palancas de negocio. Así el cliente entiende rápido
                            cómo le ayudamos y qué encaja mejor con su momento.
                        </p>
                    </div>

                    <div class="services-grid">
                        <?php foreach ($site['services'] as $service): ?>
                            <article class="service-card" data-reveal>
                                <p class="card-kicker"><?= htmlspecialchars($service['eyebrow'], ENT_QUOTES, 'UTF-8') ?></p>
                                <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                <ul>
                                    <?php foreach ($service['items'] as $item): ?>
                                        <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <a class="text-link service-trigger" href="#contacto" data-service="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>">Quiero ayuda con esto</a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="section" id="proceso">
                <div class="container process-grid">
                    <div class="process-copy" data-reveal>
                        <p class="eyebrow">Proceso</p>
                        <h2>Un camino sencillo para que el proyecto avance sin que te sientas perdido.</h2>
                        <p>
                            Si sabes poco de programación, el proyecto tiene que estar diseñado para darte seguridad:
                            primero entendemos, luego ordenamos, después construimos y por último mejoramos.
                        </p>
                        <img class="process-art" src="assets/img/process-orbit.svg" alt="Diagrama visual de proceso creativo y digital">
                    </div>

                    <div class="timeline">
                        <?php foreach ($site['process'] as $index => $step): ?>
                            <article class="timeline-item" data-reveal>
                                <span class="timeline-number"><?= $index + 1 ?></span>
                                <div>
                                    <h3><?= htmlspecialchars($step['step'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p><?= htmlspecialchars($step['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="section section-dark" id="diferencia">
                <div class="container">
                    <div class="section-heading section-heading-light" data-reveal>
                        <p class="eyebrow">La diferencia</p>
                        <h2>Así se siente una web pensada para ganar confianza desde el primer vistazo.</h2>
                    </div>

                    <div class="difference-grid">
                        <div class="difference-cards">
                            <?php foreach ($site['differentiators'] as $item): ?>
                                <article class="difference-card" data-reveal>
                                    <h3><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <aside class="deliverable-box" data-reveal>
                            <img src="assets/img/brand-wave.svg" alt="Composicion abstracta de marca">
                            <h3>Qué debe llevar una web casi perfecta</h3>
                            <ul>
                                <?php foreach ($site['deliverables'] as $item): ?>
                                    <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </aside>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">Encaje</p>
                        <h2>Esta propuesta está pensada para clientes que necesitan más claridad, no más ruido.</h2>
                    </div>

                    <div class="audience-grid">
                        <?php foreach ($site['audiences'] as $audience): ?>
                            <article class="info-card" data-reveal>
                                <h3><?= htmlspecialchars($audience['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p><?= htmlspecialchars($audience['description'], ENT_QUOTES, 'UTF-8') ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="section section-tinted" id="faq">
                <div class="container">
                    <div class="section-heading" data-reveal>
                        <p class="eyebrow">Preguntas frecuentes</p>
                        <h2>Las dudas que suelen aparecer antes de dar el paso.</h2>
                    </div>

                    <div class="faq-list">
                        <?php foreach ($site['faq'] as $item): ?>
                            <details class="faq-item" data-reveal>
                                <summary><?= htmlspecialchars($item['question'], ENT_QUOTES, 'UTF-8') ?></summary>
                                <p><?= htmlspecialchars($item['answer'], ENT_QUOTES, 'UTF-8') ?></p>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="section contact-section" id="contacto">
                <div class="container contact-grid">
                    <div class="contact-copy" data-reveal>
                        <p class="eyebrow">Contacto</p>
                        <h2>Si la web tiene que empezar a trabajar por ti, aquí empieza la conversación.</h2>
                        <p>
                            He dejado un formulario directo, corto y útil. También puedes escribir por correo o ir a WhatsApp
                            si prefieres un contacto más rápido.
                        </p>

                        <div class="contact-direct">
                            <a href="mailto:<?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?></a>
                            <a href="tel:+34624290729"><?= htmlspecialchars($site['brand']['phone'], ENT_QUOTES, 'UTF-8') ?></a>
                            <span><?= htmlspecialchars($site['brand']['location'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>

                        <a class="button button-secondary" href="<?= htmlspecialchars($site['brand']['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer">Abrir WhatsApp</a>
                    </div>

                    <div class="contact-panel" data-reveal>
                        <?php if ($status === 'sent'): ?>
                            <div class="alert alert-success" role="status">
                                Gracias. El mensaje se ha guardado correctamente y ya tenemos tu lead registrado.
                            </div>
                        <?php elseif ($error): ?>
                            <div class="alert alert-error" role="alert">
                                Revisa el formulario: faltan datos obligatorios o la validación ha fallado.
                            </div>
                        <?php endif; ?>

                        <form action="contact.php" method="post" class="lead-form">
                            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['form_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <input type="text" name="company_site" class="hidden-field" tabindex="-1" autocomplete="off">

                            <label>
                                Nombre
                                <input type="text" name="name" required>
                            </label>

                            <label>
                                Empresa
                                <input type="text" name="company" required>
                            </label>

                            <label>
                                Email
                                <input type="email" name="email" required>
                            </label>

                            <label>
                                Teléfono
                                <input type="tel" name="phone" placeholder="+34 ...">
                            </label>

                            <label>
                                Servicio de interés
                                <select name="service" id="service-field" required>
                                    <option value="">Selecciona una opción</option>
                                    <?php foreach ($site['services'] as $service): ?>
                                        <option value="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>

                            <label>
                                Cuéntame tu objetivo
                                <textarea name="message" rows="5" placeholder="Qué necesitas, qué problema quieres resolver y en qué punto estás." required></textarea>
                            </label>

                            <label class="checkbox">
                                <input type="checkbox" name="privacy" value="1" required>
                                <span>Acepto que se guarden estos datos para responder a mi solicitud.</span>
                            </label>

                            <button class="button" type="submit">Enviar consulta</button>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="container footer-row">
                <div>
                    <strong><?= htmlspecialchars($site['brand']['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <p>Una base web más clara, más comercial y mucho más fácil de evolucionar.</p>
                </div>
                <div class="footer-links">
                    <a href="#servicios">Servicios</a>
                    <a href="#proceso">Proceso</a>
                    <a href="#contacto">Contacto</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
