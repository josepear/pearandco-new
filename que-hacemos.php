<?php

declare(strict_types=1);

$site = require __DIR__ . '/includes/site-data.php';
$pageTitle = 'Qué hacemos | Pear&co';
$pageDescription = 'Comunicación, estrategia, producción y creatividad coordinadas para construir soluciones completas.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#ed1f5f">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css?v=<?= filemtime(__DIR__ . '/assets/css/styles.css') ?>">
    <link rel="stylesheet" href="assets/css/redesign.css?v=<?= filemtime(__DIR__ . '/assets/css/redesign.css') ?>">
    <script defer src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>"></script>
</head>
<body class="services-page">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>

    <header class="site-header">
        <a class="brand" href="index.php#inicio" aria-label="Pear&co, volver al inicio">
            <img src="assets/img/brand/pearandco.svg" alt="Pear&co">
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span>Menú</span>
            <i></i>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Navegación principal">
            <?php foreach ($site['navigation'] as $item): ?>
                <?php
                $href = $item['href'];
                if (str_starts_with($href, '#')) {
                    $href = 'index.php' . $href;
                }
                ?>
                <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <main id="contenido">
        <section class="service-index" aria-label="Comunicación, estrategia, producción y creatividad">
            <?php foreach ($site['services'] as $service): ?>
                <a href="#<?= htmlspecialchars($service['slug'], ENT_QUOTES, 'UTF-8') ?>" data-reveal>
                    <span><?= htmlspecialchars($service['number'], ENT_QUOTES, 'UTF-8') ?></span>
                    <strong><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <i aria-hidden="true">↓</i>
                </a>
            <?php endforeach; ?>
        </section>

        <section class="service-intro">
            <p data-reveal>Cuatro áreas. Un solo proyecto.</p>
            <h1 data-reveal>Las combinamos según lo que el encargo necesita. Ni más. Ni menos.</h1>
        </section>

        <div class="service-details">
            <?php foreach ($site['services'] as $service): ?>
                <section class="service-detail service-detail--<?= htmlspecialchars($service['slug'], ENT_QUOTES, 'UTF-8') ?>" id="<?= htmlspecialchars($service['slug'], ENT_QUOTES, 'UTF-8') ?>">
                    <header data-reveal>
                        <span><?= htmlspecialchars($service['number'], ENT_QUOTES, 'UTF-8') ?></span>
                        <h2><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                    </header>
                    <div class="service-detail-body">
                        <p class="service-detail-lead" data-reveal><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <ul data-reveal>
                            <?php foreach ($service['items'] as $item): ?>
                                <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="service-detail-art" aria-hidden="true">
                        <span><?= htmlspecialchars($service['number'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>

        <section class="service-closing">
            <p data-reveal>Una estructura independiente, dirigida personalmente y reforzada con los especialistas adecuados para cada proyecto.</p>
            <h2 data-reveal>Más de 35 años de experiencia. Y todavía hacemos los deberes.</h2>
            <a class="button button-dark" href="index.php#contacto">Cuéntanos tu proyecto</a>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-details">
            <a class="footer-brand" href="index.php#inicio" aria-label="Pear&co, volver al inicio">
                <img src="assets/img/brand/pearandco.svg" alt="Pear&co">
            </a>

            <div class="footer-column">
                <p>Contacto</p>
                <a href="mailto:<?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['brand']['email'], ENT_QUOTES, 'UTF-8') ?></a>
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
            <a href="#contenido">Volver arriba ↑</a>
        </div>
    </footer>
</body>
</html>
