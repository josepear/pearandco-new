<?php

declare(strict_types=1);

session_start();

$site = require __DIR__ . '/includes/site-data.php';

if (empty($_SESSION['form_token'])) {
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}

$pageTitle = 'Pear&co | Comunicación, transformación digital y creatividad';
$pageDescription = 'Creamos soluciones de comunicación, transformación digital y creatividad para marcas que necesitan avanzar.';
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
    <meta name="theme-color" content="#ed1f5f">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="assets/img/brand/hero-peras.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script defer src="assets/js/main.js"></script>
</head>
<body>
    <a class="skip-link" href="#contenido">Saltar al contenido</a>

    <header class="site-header">
        <a class="brand" href="#inicio" aria-label="Pear&co, volver al inicio">
            <img src="assets/img/brand/pearandco.svg" alt="Pear&co">
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span>Menú</span>
            <i></i>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Navegación principal">
            <?php foreach ($site['navigation'] as $item): ?>
                <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <main id="contenido">
        <section class="hero" id="inicio">
            <div class="hero-intro" data-reveal>
                <p class="eyebrow">Comunicación · Transformación digital · Creatividad</p>
                <h1>Creamos<br><span>soluciones.</span></h1>
                <div class="hero-bottom">
                    <p class="hero-claim">Nada más<br>y nada menos.</p>
                    <div class="hero-copy">
                        <p>Somos Pear&co. Ponemos estrategia, creatividad y tecnología a trabajar en la misma dirección para que las marcas comuniquen mejor y avancen de verdad.</p>
                        <div class="hero-actions">
                            <a class="button button-dark" href="#contacto">Cuéntanos qué necesitas</a>
                            <a class="text-link" href="#servicios">Ver qué hacemos <span>↓</span></a>
                        </div>
                    </div>
                </div>
            </div>

            <figure class="pear-strip" data-reveal>
                <img src="assets/img/brand/hero-peras.jpg" alt="Composición de peras con una pera rosa en el centro">
            </figure>
        </section>

        <div class="marquee" aria-label="Áreas de trabajo">
            <div class="marquee-track">
                <span>Comunicación</span><i>+</i><span>Contenido</span><i>+</i><span>Web y digital</span><i>+</i><span>Eventos</span><i>+</i><span>Audiovisual</span><i>+</i><span>Prensa</span><i>+</i>
                <span aria-hidden="true">Comunicación</span><i aria-hidden="true">+</i><span aria-hidden="true">Contenido</span><i aria-hidden="true">+</i><span aria-hidden="true">Web y digital</span><i aria-hidden="true">+</i><span aria-hidden="true">Eventos</span><i aria-hidden="true">+</i><span aria-hidden="true">Audiovisual</span><i aria-hidden="true">+</i><span aria-hidden="true">Prensa</span><i aria-hidden="true">+</i>
            </div>
        </div>

        <section class="section services" id="servicios">
            <div class="section-label" data-reveal>
                <p>Qué hacemos</p>
                <span>Todo empieza entendiendo qué necesitas conseguir.</span>
            </div>

            <div class="services-list">
                <?php foreach ($site['services'] as $service): ?>
                    <article class="service" data-reveal>
                        <span class="service-number"><?= htmlspecialchars($service['number'], ENT_QUOTES, 'UTF-8') ?></span>
                        <div class="service-main">
                            <h2><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <ul>
                            <?php foreach ($service['items'] as $item): ?>
                                <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="service-trigger" href="#contacto" data-service="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>" aria-label="Consultar sobre <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>">↗</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section clients" id="clientes">
            <div class="clients-heading" data-reveal>
                <p class="eyebrow">Nos han confiado cosas importantes</p>
                <h2>Marcas grandes.<br>Retos de todos los tamaños.</h2>
                <p>No importa cuánto ocupe el proyecto. Importa cuánto puede mover.</p>
            </div>

            <div class="client-grid" data-reveal>
                <?php foreach ($site['clients'] as $client): ?>
                    <figure class="client-logo">
                        <img src="<?= htmlspecialchars($client['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($client['name'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="statement" aria-label="Forma de trabajar">
            <p data-reveal>Sin humo.</p>
            <p data-reveal>Sin palabras huecas.</p>
            <p class="accent" data-reveal>Con criterio y con ganas.</p>
        </section>

        <section class="section process" id="proceso">
            <div class="process-intro" data-reveal>
                <p class="eyebrow">Cómo trabajamos</p>
                <h2>Las buenas ideas necesitan un buen proceso.</h2>
                <p>Nos gusta que sepas qué estamos haciendo, por qué y qué viene después. La comunicación también forma parte del trabajo.</p>
            </div>

            <div class="process-list">
                <?php foreach ($site['process'] as $step): ?>
                    <article class="process-step" data-reveal>
                        <span><?= htmlspecialchars($step['number'], ENT_QUOTES, 'UTF-8') ?></span>
                        <h3><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($step['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="manifesto">
            <div class="manifesto-title" data-reveal>
                <p class="eyebrow">Pequeño manifiesto</p>
                <h2>La forma también importa.</h2>
            </div>
            <ol>
                <?php foreach ($site['manifesto'] as $index => $line): ?>
                    <li data-reveal><span>0<?= $index + 1 ?></span><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ol>
            <a class="button button-light" href="https://pearandco.es/manifiesto/" target="_blank" rel="noreferrer">Leer el manifiesto completo</a>
        </section>

        <section class="contact" id="contacto">
            <div class="contact-copy" data-reveal>
                <p class="eyebrow">Hablemos</p>
                <h2>¿Tienes algo entre manos?</h2>
                <p>Cuéntanos lo justo para empezar. Nosotros hacemos las preguntas después.</p>

                <div class="contact-direct">
                    <a href="mailto:<?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?></a>
                    <a href="<?= htmlspecialchars($site['brand']['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer">WhatsApp ↗</a>
                    <span><?= htmlspecialchars($site['brand']['location'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>

            <div class="contact-form-wrap" data-reveal>
                <?php if ($status === 'sent'): ?>
                    <div class="alert alert-success" role="status">Gracias. Tu mensaje ha llegado. Te responderemos lo antes posible.</div>
                <?php elseif ($error): ?>
                    <div class="alert alert-error" role="alert">Revisa los campos marcados e inténtalo de nuevo.</div>
                <?php endif; ?>

                <form action="contact.php" method="post" class="lead-form">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['form_token'], ENT_QUOTES, 'UTF-8') ?>">
                    <input type="text" name="company_site" class="hidden-field" tabindex="-1" autocomplete="off">

                    <label>¿Cómo te llamas?
                        <input type="text" name="name" autocomplete="name" required>
                    </label>

                    <label>¿A qué email respondemos?
                        <input type="email" name="email" autocomplete="email" required>
                    </label>

                    <label>Empresa <small>(opcional)</small>
                        <input type="text" name="company" autocomplete="organization">
                    </label>

                    <label>¿En qué podemos ayudarte?
                        <select name="service" id="service-field" required>
                            <option value="">Elige una opción</option>
                            <?php foreach ($site['services'] as $service): ?>
                                <option value="<?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                            <option value="No lo tengo claro">No lo tengo claro todavía</option>
                        </select>
                    </label>

                    <label class="form-wide">Cuéntanos un poco
                        <textarea name="message" rows="4" placeholder="Qué necesitas, qué te preocupa o qué idea tienes." required></textarea>
                    </label>

                    <label class="checkbox form-wide">
                        <input type="checkbox" name="privacy" value="1" required>
                        <span>He leído y acepto la <a href="https://pearandco.es/politica-de-privacidad/" target="_blank" rel="noreferrer">política de privacidad</a>.</span>
                    </label>

                    <button class="button button-dark form-wide" type="submit">Enviar mensaje ↗</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <img src="assets/img/brand/pearandco.svg" alt="Pear&co">
        <div class="footer-contact">
            <a href="mailto:<?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?></a>
            <a href="tel:+34624290729"><?= htmlspecialchars($site['brand']['phone'], ENT_QUOTES, 'UTF-8') ?></a>
        </div>
        <div class="footer-social">
            <a href="<?= htmlspecialchars($site['brand']['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer">Instagram ↗</a>
            <a href="<?= htmlspecialchars($site['brand']['linkedin'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer">LinkedIn ↗</a>
        </div>
        <p>© <?= date('Y') ?> Pear&co.</p>
    </footer>
</body>
</html>
