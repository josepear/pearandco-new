<?php

declare(strict_types=1);

session_start();

$site = require __DIR__ . '/includes/site-data.php';

if (empty($_SESSION['form_token'])) {
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}

$pageTitle = 'Pear&co | Soluciones integrales de comunicación y creatividad';
$pageDescription = 'Comunicación, estrategia, producción y creatividad para proyectos que necesitan una solución completa.';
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
    <link href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@150,900&family=Archivo+Black&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css?v=<?= filemtime(__DIR__ . '/assets/css/styles.css') ?>">
    <link rel="stylesheet" href="assets/css/redesign.css?v=<?= filemtime(__DIR__ . '/assets/css/redesign.css') ?>">
    <script defer src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>"></script>
</head>
<body class="home-page">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>

    <header class="site-header">
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span>Menú</span>
            <i></i>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Navegación principal">
            <div class="site-nav-group site-nav-group--left">
                <?php foreach (array_slice($site['navigation'], 0, 2) as $item): ?>
                    <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
            </div>
            <span class="site-nav-logo-space" aria-hidden="true"></span>
            <div class="site-nav-group site-nav-group--right">
                <?php foreach (array_slice($site['navigation'], 2, 3) as $item): ?>
                    <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
            </div>
        </nav>
    </header>

    <a class="rd-object-mark" href="#inicio" aria-label="Pear&co, volver al inicio">
        <img src="assets/img/brand/pearandco.svg" alt="Pear&co">
    </a>

    <div class="rd-object-stage" aria-hidden="true">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/a-2.png" alt="" style="animation-delay: 0s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-pelo.png" alt="" style="animation-delay: 1s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-ojos.png" alt="" style="animation-delay: 2s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-bloques.png" alt="" style="animation-delay: 3s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-platano.png?v=2" alt="" style="animation-delay: 4s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-gominolas.png" alt="" style="animation-delay: 5s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-ceramica.png" alt="" style="animation-delay: 6s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-perlas.png" alt="" style="animation-delay: 7s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-periodico.png" alt="" style="animation-delay: 8s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-terciopelo.png" alt="" style="animation-delay: 9s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-hielo.png" alt="" style="animation-delay: 10s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-lapices.png" alt="" style="animation-delay: 11s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-petalos.png" alt="" style="animation-delay: 12s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-damero.png" alt="" style="animation-delay: 13s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-palomitas.png" alt="" style="animation-delay: 14s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-botones.png" alt="" style="animation-delay: 15s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-punky.png?v=2" alt="" style="animation-delay: 16s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-coral.png" alt="" style="animation-delay: 17s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-plastilina.png" alt="" style="animation-delay: 18s">
        <img class="rd-object rd-object--pera-coleccion" src="assets/img/hero-objects/pera-cables.png" alt="" style="animation-delay: 19s">
    </div>

    <main id="contenido">
        <section class="rd-object-hero" id="inicio">
            <div class="rd-object-scene">
                <div class="rd-object-claim" aria-hidden="true">
                    <h1 aria-label="Creamos soluciones">
                        <span class="rd-object-claim-line rd-object-claim-line--top">Creamos</span>
                        <span class="rd-object-claim-line rd-object-claim-line--bottom">Soluciones.</span>
                    </h1>
                    <p>Ni más ni menos.</p>
                </div>

                <a class="rd-arrow-link" href="#integral" aria-label="Seguir leyendo">↓</a>
            </div>
        </section>

        <section class="rd-integral" id="integral">
            <div class="rd-integral-stage" aria-hidden="true"></div>

            <div class="rd-integral-track">
                <article class="rd-integral-panel rd-integral-panel--intro">
                    <h2 class="rd-integral-title" aria-label="Una cosa lleva a la otra">
                        <span>Una</span>
                        <span>Cosa</span>
                        <span>Lleva</span>
                        <span>A la</span>
                        <span>Otra.</span>
                    </h2>

                    <div class="rd-integral-info">
                        <div class="rd-kicker">Soluciones integrales</div>
                        <div class="rd-integral-copy">
                            <p>Una campaña puede necesitar estrategia, identidad, prensa, diseño, una web o un evento.</p>
                            <p>Reunimos las disciplinas necesarias y las gestionamos como un único proyecto, para que el cliente no tenga que coordinar cada parte por separado.</p>
                        </div>
                    </div>
                </article>

                <article class="rd-integral-panel rd-integral-panel--bridge">
                    <figure class="rd-integral-bridge-visual" aria-hidden="true">
                        <img
                            src="assets/img/hero-objects/megafono-cuatro-piernas.png"
                            alt=""
                        >
                    </figure>

                    <div class="rd-integral-bridge-copy">
                        <div class="rd-kicker">Soluciones integrales</div>
                        <h3>Las combinamos según lo que el encargo necesita. Ni más. Ni menos.</h3>
                    </div>
                </article>
            </div>
        </section>

        <section class="rd-areas" id="servicios" aria-label="Áreas de trabajo">
            <?php foreach ($site['services'] as $index => $service): ?>
                <?php
                $isActive = false;
                $toggleId = 'area-toggle-' . $service['slug'];
                $panelId = 'area-panel-' . $service['slug'];
                ?>
                <article class="rd-area-item<?= $isActive ? ' is-active' : '' ?>" data-area-item>
                    <button
                        class="rd-area-toggle"
                        id="<?= htmlspecialchars($toggleId, ENT_QUOTES, 'UTF-8') ?>"
                        type="button"
                        aria-expanded="<?= $isActive ? 'true' : 'false' ?>"
                        aria-controls="<?= htmlspecialchars($panelId, ENT_QUOTES, 'UTF-8') ?>"
                        data-area-toggle
                    >
                        <span class="rd-area-number"><?= htmlspecialchars($service['number'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="rd-area-title"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="rd-area-tagline"><?= htmlspecialchars($service['tagline'], ENT_QUOTES, 'UTF-8') ?></span>
                        <i aria-hidden="true">+</i>
                    </button>

                    <div
                        class="rd-area-panel"
                        id="<?= htmlspecialchars($panelId, ENT_QUOTES, 'UTF-8') ?>"
                        role="region"
                        aria-labelledby="<?= htmlspecialchars($toggleId, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $isActive ? '' : 'hidden' ?>
                        data-area-panel
                    >
                        <div class="rd-area-panel-copy">
                            <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
                            <ul>
                                <?php foreach ($service['items'] as $item): ?>
                                    <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="rd-area-gallery" aria-label="Selección visual provisional">
                            <figure class="rd-area-gallery-item rd-area-gallery-item--feature">
                                <img
                                    src="<?= htmlspecialchars($service['visual'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($service['visual_alt'], ENT_QUOTES, 'UTF-8') ?>"
                                >
                                <figcaption>Pieza principal</figcaption>
                            </figure>

                            <figure class="rd-area-gallery-item rd-area-gallery-item--video">
                                <span class="rd-area-gallery-play" aria-hidden="true">▶</span>
                                <figcaption>Vídeo de proyecto / 01</figcaption>
                            </figure>

                            <figure class="rd-area-gallery-item rd-area-gallery-item--portrait">
                                <span aria-hidden="true">FOTO</span>
                                <figcaption>Imagen de proyecto / 02</figcaption>
                            </figure>

                            <figure class="rd-area-gallery-item rd-area-gallery-item--wide">
                                <span aria-hidden="true">VÍDEO</span>
                                <figcaption>Pieza en movimiento / 03</figcaption>
                            </figure>

                            <figure class="rd-area-gallery-item rd-area-gallery-item--square">
                                <span aria-hidden="true">FOTO</span>
                                <figcaption>Detalle / 04</figcaption>
                            </figure>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="rd-process" id="proceso">
            <header class="rd-process-head" data-reveal>
                <p class="rd-kicker">Cómo trabajamos</p>
                <h2>Un proceso claro,<br>no una fórmula cerrada.</h2>
                <p>Cada proyecto exige un recorrido diferente. Adaptamos las fases cuando es necesario, pero siempre trabajamos con planificación, responsabilidades y validaciones claras.</p>
            </header>

            <div class="rd-process-list">
                <?php foreach ($site['process'] as $step): ?>
                    <article data-reveal>
                        <span><?= htmlspecialchars($step['number'], ENT_QUOTES, 'UTF-8') ?></span>
                        <h3><?= htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($step['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="rd-manifesto" id="manifiesto">
            <div class="rd-axe" aria-hidden="true">
                <span></span>
            </div>
            <div class="rd-manifesto-copy">
                <p class="rd-kicker" data-reveal>Manifiesto</p>
                <h2 data-reveal>Primero,<br>afilamos<br>el hacha.</h2>
                <ol>
                    <?php foreach ($site['manifesto'] as $index => $line): ?>
                        <li data-reveal><span>0<?= $index + 1 ?></span><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ol>
                <a class="button button-light" href="#contacto">Leer el manifiesto completo</a>
            </div>
        </section>

        <section class="rd-clients" id="clientes">
            <div class="rd-clients-heading" data-reveal>
                <h2>Han confiado<br>en nosotros.</h2>
            </div>

            <div class="client-grid" data-client-grid data-reveal>
                <?php foreach ($site['clients'] as $client): ?>
                    <figure class="client-logo" data-client-tile>
                        <img src="<?= htmlspecialchars($client['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($client['name'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="contact rd-contact" id="contacto">
            <div class="contact-copy" data-reveal>
                <p class="eyebrow">Hablemos</p>
                <h2>Todo proyecto empieza por una conversación.</h2>
                <p>Cuéntanos qué necesitas, en qué punto estás y dónde quieres llegar. Te ayudaremos a ordenar el resto.</p>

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
        <div class="footer-cta">
            <p class="eyebrow">Nada más y nada menos</p>
            <h2>Creamos soluciones.</h2>
            <a class="footer-cta-link" href="#contacto">
                <span>Cuéntanos tu proyecto</span>
                <i aria-hidden="true">↗</i>
            </a>
        </div>

        <div class="footer-details">
            <div class="footer-brand-block">
                <div class="footer-pear-animation" aria-hidden="true">
                    <img src="assets/img/hero-objects/a-2.png" alt="" data-footer-pear>
                </div>

                <a class="footer-brand" href="#inicio" aria-label="Pear&co, volver al inicio">
                    <img src="assets/img/brand/pearandco.svg" alt="Pear&co">
                </a>
            </div>

            <div class="footer-column">
                <p>Contacto</p>
                <a href="mailto:<?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?></a>
                <a href="tel:+34624290729"><?= htmlspecialchars($site['brand']['phone'], ENT_QUOTES, 'UTF-8') ?></a>
                <a href="<?= htmlspecialchars($site['brand']['whatsapp'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer">WhatsApp ↗</a>
            </div>

            <div class="footer-column">
                <p>Desde aquí</p>
                <span><?= htmlspecialchars($site['brand']['location'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <div class="footer-column">
                <p>Síguenos</p>
                <a href="<?= htmlspecialchars($site['brand']['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer">Instagram ↗</a>
                <a href="<?= htmlspecialchars($site['brand']['linkedin'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noreferrer">LinkedIn ↗</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© <?= date('Y') ?> Pear&co.</p>
            <div>
                <a href="https://pearandco.es/politica-de-privacidad/" target="_blank" rel="noreferrer">Privacidad</a>
                <a href="https://pearandco.es/politica-de-cookies/" target="_blank" rel="noreferrer">Cookies</a>
            </div>
            <a href="#inicio">Volver arriba ↑</a>
        </div>
    </footer>
</body>
</html>
