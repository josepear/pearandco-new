document.documentElement.classList.add('js');

const navToggle = document.querySelector('.nav-toggle');
const siteNav = document.querySelector('.site-nav');
const revealNodes = document.querySelectorAll('[data-reveal]');
const serviceField = document.querySelector('#service-field');
const serviceTriggers = document.querySelectorAll('.service-trigger');
const clientGrid = document.querySelector('[data-client-grid]');
const objectHero = document.querySelector('.rd-object-hero');
const objectScene = document.querySelector('.rd-object-scene');
const objectMark = document.querySelector('.rd-object-mark');
const objectClaim = document.querySelector('.rd-object-claim');
const objectStage = document.querySelector('.rd-object-stage');
const footerPearImage = document.querySelector('[data-footer-pear]');
const integralSection = document.querySelector('.rd-integral');
const areaToggles = document.querySelectorAll('[data-area-toggle]');
const getHeroClaimPosition = () => Math.max(window.innerHeight * 0.78, 520);

if (objectStage) {
    const objectFrames = [...objectStage.querySelectorAll('.rd-object')];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let objectIndex = 0;
    let objectTimer = null;

    const showObject = (nextIndex) => {
        objectFrames[objectIndex].classList.remove('is-active');
        objectIndex = nextIndex;
        objectFrames[objectIndex].classList.add('is-active');

        if (footerPearImage) {
            footerPearImage.src = objectFrames[objectIndex].currentSrc
                || objectFrames[objectIndex].src;
        }
    };

    const startObjectRotation = () => {
        if (objectTimer || reducedMotion || document.hidden) {
            return;
        }

        objectTimer = window.setInterval(() => {
            showObject((objectIndex + 1) % objectFrames.length);
        }, 1000);
    };

    const stopObjectRotation = () => {
        window.clearInterval(objectTimer);
        objectTimer = null;
    };

    // Esperamos a que todas estén dibujadas en memoria antes de enseñar la primera.
    Promise.allSettled(objectFrames.map((image) => image.decode())).then(() => {
        objectFrames[0].classList.add('is-active');
        startObjectRotation();
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopObjectRotation();
        } else {
            startObjectRotation();
        }
    });
}

if (integralSection) {
    let integralFrame = null;
    let integralSnapRunning = false;
    let integralPanelState = null;
    let integralInputLockedUntil = 0;
    let integralTouchStartY = null;
    let integralTouchHandled = false;
    const reducedIntegralMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const getIntegralMetrics = () => {
        const header = document.querySelector('.site-header');
        const headerHeight = header ? header.offsetHeight : 82;
        const visibleHeight = Math.max(window.innerHeight - headerHeight, 1);
        const sectionTop = integralSection.getBoundingClientRect().top;
        const travel = Math.max(integralSection.offsetHeight - visibleHeight, 1);
        const progress = Math.min(Math.max((headerHeight - sectionTop) / travel, 0), 1);

        return { headerHeight, sectionTop, travel, progress };
    };

    const updateIntegralScene = () => {
        const { headerHeight, sectionTop, travel, progress } = getIntegralMetrics();
        const visibleHeight = Math.max(window.innerHeight - headerHeight, 1);
        // Primero se construye y se deja leer la composición inicial.
        const revealProgress = Math.min(progress / 0.34, 1);
        const revealEased = revealProgress * revealProgress * (3 - (2 * revealProgress));
        // El viaje lateral empieza después de esa pausa y termina antes de los conmutadores.
        const horizontalProgress = Math.min(Math.max((progress - 0.48) / 0.22, 0), 1);
        const horizontalEased = horizontalProgress * horizontalProgress * (3 - (2 * horizontalProgress));
        const claimVisibleHeight = Math.min(
            Math.max(sectionTop - headerHeight, 0),
            visibleHeight,
        );
        const backgroundStart = [17, 17, 17];
        const backgroundEnd = [237, 31, 95];
        const backgroundColor = backgroundStart.map((channel, index) => (
            Math.round(channel + ((backgroundEnd[index] - channel) * revealEased))
        ));
        const foregroundProgress = Math.min(Math.max((revealProgress - 0.72) / 0.28, 0), 1);
        const foregroundEased = foregroundProgress * foregroundProgress
            * (3 - (2 * foregroundProgress));
        const foregroundColor = Math.round(255 + ((17 - 255) * foregroundEased));
        const mobile = window.innerWidth <= 760;
        const compactIntegral = window.innerWidth <= 1050;
        const titleStartX = compactIntegral ? 0 : 32;
        const titleEndX = mobile ? -26 : (compactIntegral ? -36 : 0);
        const titleEndY = mobile ? -25 : (compactIntegral ? -27 : 0);
        const titleScale = compactIntegral ? 1 - (revealEased * 0.53) : 1;
        // La pera se queda centrada mientras se construye la primera composición.
        // Durante el viaje horizontal también permanece fija; solo cambia su opacidad.
        const pearOpacity = mobile
            ? 1
            : 1 - horizontalEased;

        integralSection.style.setProperty('--integral-bg', `rgb(${backgroundColor.join(', ')})`);
        integralSection.style.setProperty(
            '--integral-fg',
            `rgb(${foregroundColor}, ${foregroundColor}, ${foregroundColor})`,
        );
        integralSection.style.setProperty('--integral-track-x', mobile ? '0vw' : `${(-horizontalEased * 100).toFixed(3)}vw`);
        integralSection.style.setProperty('--integral-title-x', `${titleStartX + ((titleEndX - titleStartX) * revealEased)}vw`);
        integralSection.style.setProperty('--integral-title-y', `${titleEndY * revealEased}vh`);
        integralSection.style.setProperty('--integral-title-scale', titleScale.toFixed(3));
        integralSection.style.setProperty('--integral-copy-x', `${compactIntegral ? 0 : (1 - revealEased) * 55}vw`);
        integralSection.style.setProperty('--integral-copy-y', `${compactIntegral ? (1 - revealEased) * 55 : 0}vh`);
        integralSection.style.setProperty('--integral-copy-opacity', revealEased.toFixed(3));
        objectStage?.style.setProperty('opacity', pearOpacity.toFixed(3));
        objectStage?.style.setProperty('transform', 'translateX(0)');
        objectScene?.style.setProperty('--claim-visible-height', `${claimVisibleHeight}px`);
        objectStage?.classList.toggle(
            'is-finished',
            integralSection.getBoundingClientRect().bottom <= headerHeight,
        );
        integralFrame = null;
    };

    const snapIntegralPanel = (targetProgress, transitionDuration = 1800) => {
        if (integralSnapRunning) {
            return;
        }

        const { headerHeight, travel } = getIntegralMetrics();
        const sectionDocumentTop = window.scrollY + integralSection.getBoundingClientRect().top;
        const target = sectionDocumentTop - headerHeight + (targetProgress * travel);

        integralSnapRunning = true;
        const start = window.scrollY;
        const distance = Math.max(0, target) - start;
        const duration = reducedIntegralMotion ? 0 : transitionDuration;
        const startTime = performance.now();
        const previousScrollBehavior = document.documentElement.style.scrollBehavior;

        // Evita que el scroll suave general compita con esta transición.
        document.documentElement.style.scrollBehavior = 'auto';

        const animateSnap = (currentTime) => {
            const progress = duration === 0
                ? 1
                : Math.min((currentTime - startTime) / duration, 1);
            const eased = progress < 0.5
                ? 4 * progress * progress * progress
                : 1 - Math.pow(-2 * progress + 2, 3) / 2;

            window.scrollTo(0, start + (distance * eased));

            if (progress < 1) {
                window.requestAnimationFrame(animateSnap);
                return;
            }

            window.scrollTo(0, target);
            document.documentElement.style.scrollBehavior = previousScrollBehavior;
            integralPanelState = targetProgress === 0.7 ? 'bridge' : 'intro';
            window.history.replaceState(
                { pearSection: 'integral', integralProgress: targetProgress },
                '',
                '#integral',
            );
            integralInputLockedUntil = performance.now() + 280;
            requestIntegralUpdate();
            window.requestAnimationFrame(() => {
                integralSnapRunning = false;
            });
        };

        window.requestAnimationFrame(animateSnap);
    };

    const snapAreasBelowHeader = () => {
        const areas = document.querySelector('.rd-areas');
        const header = document.querySelector('.site-header');

        if (!areas || integralSnapRunning) {
            return;
        }

        const headerHeight = header?.offsetHeight ?? 82;
        const start = window.scrollY;
        const target = start + areas.getBoundingClientRect().top - headerHeight;
        const distance = Math.max(0, target) - start;
        const duration = reducedIntegralMotion ? 0 : 1450;
        const startTime = performance.now();
        const previousScrollBehavior = document.documentElement.style.scrollBehavior;

        integralSnapRunning = true;
        document.documentElement.style.scrollBehavior = 'auto';

        const animateAreasSnap = (currentTime) => {
            const progress = duration === 0
                ? 1
                : Math.min((currentTime - startTime) / duration, 1);
            const eased = progress < 0.5
                ? 4 * progress * progress * progress
                : 1 - Math.pow(-2 * progress + 2, 3) / 2;

            window.scrollTo(0, start + (distance * eased));

            if (progress < 1) {
                window.requestAnimationFrame(animateAreasSnap);
                return;
            }

            window.scrollTo(0, target);
            document.documentElement.style.scrollBehavior = previousScrollBehavior;
            integralPanelState = 'areas';
            window.history.replaceState(null, '', '#servicios');
            // Absorbe la inercia restante del trackpad para evitar un parpadeo al aterrizar.
            integralInputLockedUntil = performance.now() + 420;
            requestIntegralUpdate();
            window.requestAnimationFrame(() => {
                integralSnapRunning = false;
            });
        };

        window.requestAnimationFrame(animateAreasSnap);
    };

    const snapProcessBelowHeader = () => {
        const processSection = document.querySelector('.rd-process');
        const header = document.querySelector('.site-header');

        if (!processSection || integralSnapRunning) {
            return;
        }

        const headerHeight = header?.offsetHeight ?? 82;
        const start = window.scrollY;
        const duration = reducedIntegralMotion ? 0 : 1250;
        const startTime = performance.now();
        const previousScrollBehavior = document.documentElement.style.scrollBehavior;

        integralSnapRunning = true;
        document.documentElement.style.scrollBehavior = 'auto';

        const animateProcessSnap = (currentTime) => {
            const progress = duration === 0
                ? 1
                : Math.min((currentTime - startTime) / duration, 1);
            const eased = progress * progress * (3 - (2 * progress));
            // El destino se actualiza durante el viaje por si una foto o vídeo
            // termina de cargar dentro del conmutador abierto.
            const liveTarget = window.scrollY
                + processSection.getBoundingClientRect().top
                - headerHeight;
            const distance = liveTarget - start;

            window.scrollTo(0, start + (distance * eased));

            if (progress < 1) {
                window.requestAnimationFrame(animateProcessSnap);
                return;
            }

            // Fijamos una única posición final para evitar el ajuste de un píxel de Safari.
            const finalTarget = window.scrollY
                + processSection.getBoundingClientRect().top
                - headerHeight;
            window.scrollTo(0, finalTarget);
            document.documentElement.style.scrollBehavior = previousScrollBehavior;
            integralPanelState = 'process';
            window.history.replaceState(null, '', '#proceso');
            integralInputLockedUntil = performance.now() + 320;
            requestIntegralUpdate();
            window.requestAnimationFrame(() => {
                integralSnapRunning = false;
            });
        };

        window.requestAnimationFrame(animateProcessSnap);
    };

    const snapManifestoBelowHeader = () => {
        const manifestoSection = document.querySelector('.rd-manifesto');
        const header = document.querySelector('.site-header');

        if (!manifestoSection || integralSnapRunning) {
            return;
        }

        const headerHeight = header?.offsetHeight ?? 82;
        const start = window.scrollY;
        const target = start + manifestoSection.getBoundingClientRect().top - headerHeight;
        const distance = target - start;
        const duration = reducedIntegralMotion ? 0 : 1250;
        const startTime = performance.now();
        const previousScrollBehavior = document.documentElement.style.scrollBehavior;

        integralSnapRunning = true;
        document.documentElement.style.scrollBehavior = 'auto';

        const animateManifestoSnap = (currentTime) => {
            const progress = duration === 0
                ? 1
                : Math.min((currentTime - startTime) / duration, 1);
            const eased = progress * progress * (3 - (2 * progress));

            window.scrollTo(0, start + (distance * eased));

            if (progress < 1) {
                window.requestAnimationFrame(animateManifestoSnap);
                return;
            }

            window.scrollTo(0, target);
            document.documentElement.style.scrollBehavior = previousScrollBehavior;
            integralPanelState = 'manifesto';
            window.history.replaceState(null, '', '#manifiesto');
            integralInputLockedUntil = performance.now() + 320;
            requestIntegralUpdate();
            window.requestAnimationFrame(() => {
                integralSnapRunning = false;
            });
        };

        window.requestAnimationFrame(animateManifestoSnap);
    };

    const snapHeroSection = () => {
        if (!objectHero || integralSnapRunning) {
            return;
        }

        const start = window.scrollY;
        // Estado de portada con el claim completo y el logo colocado en la cabecera.
        const target = getHeroClaimPosition();
        const distance = target - start;
        const duration = reducedIntegralMotion ? 0 : 2100;
        const startTime = performance.now();
        const previousScrollBehavior = document.documentElement.style.scrollBehavior;

        integralSnapRunning = true;
        document.documentElement.style.scrollBehavior = 'auto';

        const animateHeroSnap = (currentTime) => {
            const progress = duration === 0
                ? 1
                : Math.min((currentTime - startTime) / duration, 1);
            const eased = progress < 0.5
                ? 4 * progress * progress * progress
                : 1 - Math.pow(-2 * progress + 2, 3) / 2;

            window.scrollTo(0, start + (distance * eased));

            if (progress < 1) {
                window.requestAnimationFrame(animateHeroSnap);
                return;
            }

            window.scrollTo(0, target);
            document.documentElement.style.scrollBehavior = previousScrollBehavior;
            integralPanelState = 'hero';
            window.history.replaceState(null, '', '#inicio');
            integralInputLockedUntil = performance.now() + 280;
            requestIntegralUpdate();
            window.requestAnimationFrame(() => {
                integralSnapRunning = false;
            });
        };

        window.requestAnimationFrame(animateHeroSnap);
    };

    const requestIntegralUpdate = () => {
        if (!integralFrame) {
            integralFrame = window.requestAnimationFrame(updateIntegralScene);
        }
    };

    const restoreIntegralState = () => {
        const { headerHeight, progress } = getIntegralMetrics();
        const areasRect = document.querySelector('.rd-areas')?.getBoundingClientRect();
        const processRect = document.querySelector('.rd-process')?.getBoundingClientRect();
        const manifestoRect = document.querySelector('.rd-manifesto')?.getBoundingClientRect();
        const trackPosition = Number.parseFloat(
            getComputedStyle(integralSection).getPropertyValue('--integral-track-x'),
        );

        if (
            manifestoRect
            && manifestoRect.top <= headerHeight + 24
            && manifestoRect.bottom > headerHeight
        ) {
            integralPanelState = 'manifesto';
        } else if (
            processRect
            && processRect.top <= headerHeight + 24
            && processRect.bottom > headerHeight
        ) {
            integralPanelState = 'process';
        } else if (
            areasRect
            && areasRect.top <= headerHeight + 24
            && areasRect.bottom > headerHeight
        ) {
            integralPanelState = 'areas';
        } else if (trackPosition <= -90 || progress >= 0.64) {
            integralPanelState = 'bridge';
        } else if (progress >= 0.26) {
            integralPanelState = 'intro';
        } else {
            integralPanelState = 'hero';
        }

        integralSnapRunning = false;
        integralInputLockedUntil = 0;
        updateIntegralScene();
    };

    const alignRestoredSection = () => {
        const header = document.querySelector('.site-header');
        const headerHeight = header?.offsetHeight ?? (window.innerWidth <= 760 ? 70 : 82);
        const hash = window.location.hash;
        let target = null;

        if (hash === '#inicio') {
            target = getHeroClaimPosition();
        } else if (hash === '#integral') {
            const { travel } = getIntegralMetrics();
            const sectionDocumentTop = window.scrollY + integralSection.getBoundingClientRect().top;
            const savedProgress = Number(window.history.state?.integralProgress);
            const defaultProgress = window.innerWidth <= 760 ? 0.34 : 0.48;
            const progress = Number.isFinite(savedProgress) ? savedProgress : defaultProgress;
            target = sectionDocumentTop - headerHeight + (progress * travel);
        } else {
            const sectionByHash = {
                '#servicios': document.querySelector('.rd-areas'),
                '#proceso': document.querySelector('.rd-process'),
                '#manifiesto': document.querySelector('.rd-manifesto'),
            };
            const section = sectionByHash[hash];

            if (section) {
                target = window.scrollY + section.getBoundingClientRect().top - headerHeight;
            }
        }

        if (target === null) {
            restoreIntegralState();
            return;
        }

        const previousScrollBehavior = document.documentElement.style.scrollBehavior;
        document.documentElement.style.scrollBehavior = 'auto';
        window.scrollTo(0, Math.max(0, target));
        document.documentElement.style.scrollBehavior = previousScrollBehavior;
        restoreIntegralState();
    };

    const handleIntegralWheel = (event) => {
        if (performance.now() < integralInputLockedUntil) {
            event.preventDefault();
            return;
        }

        if (window.innerWidth <= 760) {
            const { headerHeight, progress, sectionTop } = getIntegralMetrics();
            const areas = document.querySelector('.rd-areas');
            const processSection = document.querySelector('.rd-process');
            const manifestoSection = document.querySelector('.rd-manifesto');
            const areasRect = areas?.getBoundingClientRect();
            const processRect = processSection?.getBoundingClientRect();
            const manifestoRect = manifestoSection?.getBoundingClientRect();
            const allAreasCollapsed = !areas?.querySelector('.rd-area-item.is-active');
            const areasAtTop = Math.abs((areasRect?.top ?? -9999) - headerHeight) <= 18;
            const processAtTop = Math.abs((processRect?.top ?? -9999) - headerHeight) <= 18;
            const manifestoAtTop = Math.abs((manifestoRect?.top ?? -9999) - headerHeight) <= 18;
            const movingToIntro = (
                event.deltaY > 0
                && window.scrollY >= getHeroClaimPosition() - 40
                && sectionTop > headerHeight + 18
            );
            const movingToAreas = (
                event.deltaY > 0
                && (
                    (
                        progress >= 0.3
                        && (areasRect?.top ?? Infinity) > window.innerHeight
                    )
                    || (
                        (areasRect?.top ?? Infinity) > headerHeight + 18
                        && (areasRect?.top ?? Infinity) <= window.innerHeight + 18
                    )
                )
            );
            const movingToProcess = (
                event.deltaY > 0
                && (processRect?.top ?? Infinity) > headerHeight + 18
                && (
                    (allAreasCollapsed && areasAtTop)
                    || (areasRect?.bottom ?? Infinity) <= window.innerHeight + 2
                )
            );
            const movingToManifesto = (
                event.deltaY > 0
                && (processRect?.bottom ?? Infinity) <= window.innerHeight + 2
                && (manifestoRect?.top ?? Infinity) > headerHeight + 18
            );
            const movingFromManifesto = event.deltaY < 0 && manifestoAtTop;
            const movingFromProcess = event.deltaY < 0 && processAtTop;
            const movingFromAreas = event.deltaY < 0 && areasAtTop;

            if (
                integralSnapRunning
                || movingToIntro
                || movingToAreas
                || movingToProcess
                || movingToManifesto
                || movingFromManifesto
                || movingFromProcess
                || movingFromAreas
            ) {
                event.preventDefault();
            }

            if (integralSnapRunning) {
                return;
            }

            if (movingToIntro) {
                snapIntegralPanel(0.34, 1100);
            } else if (movingToAreas) {
                snapAreasBelowHeader();
            } else if (movingToProcess || movingFromManifesto) {
                snapProcessBelowHeader();
            } else if (movingToManifesto) {
                snapManifestoBelowHeader();
            } else if (movingFromProcess) {
                snapAreasBelowHeader();
            } else if (movingFromAreas) {
                snapIntegralPanel(0.34, 1250);
            }

            return;
        }

        const { headerHeight, progress, travel } = getIntegralMetrics();
        const projectedProgress = progress + (event.deltaY / travel);
        const areas = document.querySelector('.rd-areas');
        const processSection = document.querySelector('.rd-process');
        const manifestoSection = document.querySelector('.rd-manifesto');
        const areasTop = areas?.getBoundingClientRect().top ?? Number.NEGATIVE_INFINITY;
        const areasBottom = areas?.getBoundingClientRect().bottom ?? Number.POSITIVE_INFINITY;
        const processTop = processSection?.getBoundingClientRect().top
            ?? Number.NEGATIVE_INFINITY;
        const processBottom = processSection?.getBoundingClientRect().bottom
            ?? Number.POSITIVE_INFINITY;
        const manifestoTop = manifestoSection?.getBoundingClientRect().top
            ?? Number.POSITIVE_INFINITY;
        // Solo volvemos al recorrido horizontal desde el borde real de los conmutadores.
        // Así, el scroll de las secciones posteriores se comporta como una web normal.
        const areasAtUpperBoundary = Math.abs(areasTop - headerHeight) <= 24;
        const allAreasCollapsed = !areas?.querySelector('.rd-area-item.is-active');
        // En un conmutador abierto esperamos a que termine completamente la galería.
        const areasAtLowerBoundary = areasBottom <= window.innerHeight + 2;
        const trackPosition = Number.parseFloat(
            getComputedStyle(integralSection).getPropertyValue('--integral-track-x'),
        );
        const bridgeIsComplete = (
            trackPosition <= -99
            && (areas?.getBoundingClientRect().top ?? 0) >= window.innerHeight - 8
        );
        const bridgeIsActive = integralPanelState === 'bridge' || bridgeIsComplete;
        const introIsActive = (
            integralPanelState === 'intro'
            || (trackPosition >= -1 && progress >= 0.34 && progress <= 0.5)
        );
        const movingToAreas = (
            event.deltaY > 0
            && bridgeIsActive
        );
        const movingForward = (
            event.deltaY > 0
            && !bridgeIsActive
            && progress < 0.7
            && projectedProgress >= 0.4
        );
        const movingBackward = (
            event.deltaY < 0
            && !introIsActive
            && (bridgeIsActive || (progress > 0.48 && progress <= 0.73))
        );
        const movingFromAreas = (
            event.deltaY < 0
            && progress > 0.73
            && !bridgeIsActive
            && areasAtUpperBoundary
        );
        const movingToProcess = (
            event.deltaY > 0
            && progress > 0.73
            && !bridgeIsActive
            && processTop > headerHeight + 24
            && (
                (allAreasCollapsed && areasAtUpperBoundary)
                || areasAtLowerBoundary
            )
        );
        const movingFromProcess = (
            event.deltaY < 0
            && Math.abs(processTop - headerHeight) <= 24
        );
        const movingToManifesto = (
            event.deltaY > 0
            && processBottom <= window.innerHeight + 24
            && manifestoTop > headerHeight + 24
        );
        const movingToHero = event.deltaY < 0 && introIsActive;

        if (
            integralSnapRunning
            || movingForward
            || movingBackward
            || movingToAreas
            || movingFromAreas
            || movingToProcess
            || movingFromProcess
            || movingToManifesto
            || movingToHero
        ) {
            event.preventDefault();
        }

        if (movingToHero) {
            snapHeroSection();
        } else if (movingForward) {
            snapIntegralPanel(0.7);
        } else if (movingToAreas) {
            snapAreasBelowHeader();
        } else if (movingToProcess) {
            snapProcessBelowHeader();
        } else if (movingFromProcess) {
            snapAreasBelowHeader();
        } else if (movingToManifesto) {
            snapManifestoBelowHeader();
        } else if (movingFromAreas) {
            snapIntegralPanel(0.7, 1450);
        } else if (movingBackward) {
            snapIntegralPanel(0.48);
        }
    };

    updateIntegralScene();
    window.addEventListener('pageshow', () => {
        // Safari y Chrome restauran el scroll después de construir la página.
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(alignRestoredSection);
        });
        window.setTimeout(alignRestoredSection, 180);
    });
    window.addEventListener('scroll', requestIntegralUpdate, { passive: true });
    window.addEventListener('wheel', handleIntegralWheel, { passive: false });
    window.addEventListener('touchstart', (event) => {
        integralTouchStartY = event.touches[0]?.clientY ?? null;
        integralTouchHandled = false;
    }, { passive: true });
    window.addEventListener('touchmove', (event) => {
        const currentY = event.touches[0]?.clientY;

        if (
            integralSnapRunning
            || performance.now() < integralInputLockedUntil
        ) {
            event.preventDefault();
            return;
        }

        if (
            integralTouchStartY === null
            || currentY === undefined
            || integralTouchHandled
        ) {
            return;
        }

        const deltaY = integralTouchStartY - currentY;

        if (Math.abs(deltaY) < 18) {
            return;
        }

        let transitionStarted = false;
        handleIntegralWheel({
            deltaY,
            preventDefault: () => {
                transitionStarted = true;
                event.preventDefault();
            },
        });

        // Si todavía no hemos llegado al punto de cambio, seguimos escuchando
        // el mismo gesto en lugar de obligar a levantar y volver a apoyar el dedo.
        if (transitionStarted || integralSnapRunning) {
            integralTouchHandled = true;
        }
    }, { passive: false });
    window.addEventListener('touchend', () => {
        integralTouchStartY = null;
        integralTouchHandled = false;
    }, { passive: true });
    window.addEventListener('resize', requestIntegralUpdate);
}

if (areaToggles.length) {
    const reducedAreaMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const areaPanelAnimations = new WeakMap();
    let areaAnimationToken = 0;
    let areaScrollToken = 0;

    const animateAreaPanel = (panel, open) => {
        areaPanelAnimations.get(panel)?.cancel();

        if (reducedAreaMotion) {
            panel.hidden = !open;
            return Promise.resolve();
        }

        if (open) {
            panel.hidden = false;
        }

        const startHeight = open ? 0 : panel.getBoundingClientRect().height;
        const endHeight = open ? panel.scrollHeight : 0;

        panel.style.overflow = 'hidden';
        panel.style.minHeight = '0';

        const animation = panel.animate(
            [
                { height: `${startHeight}px` },
                { height: `${endHeight}px` },
            ],
            {
                duration: open ? 760 : 540,
                easing: open
                    ? 'cubic-bezier(0.25, 0.8, 0.25, 1)'
                    : 'cubic-bezier(0.4, 0, 1, 1)',
            },
        );

        areaPanelAnimations.set(panel, animation);

        return animation.finished
            .catch(() => {})
            .finally(() => {
                if (areaPanelAnimations.get(panel) !== animation) {
                    return;
                }

                // Ocultamos primero para que el panel no recupere su altura durante un fotograma.
                if (!open) {
                    panel.hidden = true;
                }

                panel.style.removeProperty('height');
                panel.style.removeProperty('overflow');
                panel.style.removeProperty('min-height');
                areaPanelAnimations.delete(panel);
            });
    };

    const animateAreaScroll = (targetSource, duration) => {
        const currentToken = ++areaScrollToken;
        const start = window.scrollY;
        const resolveTarget = () => Math.max(
            0,
            typeof targetSource === 'function' ? targetSource() : targetSource,
        );
        const initialTarget = resolveTarget();

        if (reducedAreaMotion || Math.abs(initialTarget - start) < 1) {
            window.scrollTo(0, initialTarget);
            document.documentElement.style.removeProperty('scroll-behavior');
            return;
        }

        const startTime = performance.now();
        document.documentElement.style.scrollBehavior = 'auto';

        const updateScroll = (currentTime) => {
            if (currentToken !== areaScrollToken) {
                return;
            }

            const progress = Math.min((currentTime - startTime) / duration, 1);
            const eased = progress * progress * (3 - (2 * progress));
            const target = resolveTarget();
            const distance = target - start;
            window.scrollTo(0, start + (distance * eased));

            if (progress < 1) {
                window.requestAnimationFrame(updateScroll);
                return;
            }

            window.scrollTo(0, resolveTarget());
            document.documentElement.style.removeProperty('scroll-behavior');
        };

        window.requestAnimationFrame(updateScroll);
    };

    const placeAreaBelowHeader = (toggle) => {
        const item = toggle.closest('[data-area-item]');
        const header = document.querySelector('.site-header');

        if (!item) {
            return;
        }

        const getTarget = () => {
            const headerHeight = header?.offsetHeight ?? 0;
            return window.scrollY + item.getBoundingClientRect().top - headerHeight;
        };

        window.history.replaceState(null, '', '#servicios');
        animateAreaScroll(getTarget, 760);
    };

    const placeCollapsedAreasBelowHeader = () => {
        const areas = document.querySelector('.rd-areas');
        const header = document.querySelector('.site-header');

        if (!areas) {
            return;
        }

        const headerHeight = header?.offsetHeight ?? 0;
        const target = window.scrollY + areas.getBoundingClientRect().top - headerHeight;

        window.history.replaceState(null, '', '#servicios');
        areaScrollToken += 1;
        document.documentElement.style.removeProperty('scroll-behavior');
        window.scrollTo({
            top: Math.max(0, target),
            behavior: reducedAreaMotion ? 'instant' : 'smooth',
        });
    };

    const activateArea = async (activeToggle) => {
        const currentToken = ++areaAnimationToken;
        const animations = [];

        areaToggles.forEach((toggle) => {
            const item = toggle.closest('[data-area-item]');
            const panelId = toggle.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            const isActive = toggle === activeToggle;
            const wasActive = toggle.getAttribute('aria-expanded') === 'true';

            toggle.setAttribute('aria-expanded', String(isActive));
            item?.classList.toggle('is-active', isActive);

            if (panel && wasActive !== isActive) {
                animations.push(animateAreaPanel(panel, isActive));
            }
        });

        if (currentToken === areaAnimationToken) {
            if (activeToggle) {
                placeAreaBelowHeader(activeToggle);
            } else {
                placeCollapsedAreasBelowHeader();
            }
        }

        await Promise.all(animations);
        await new Promise((resolve) => window.requestAnimationFrame(resolve));
    };

    areaToggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            activateArea(isOpen ? null : toggle);
        });
    });
}

if (objectHero && objectMark) {
    let heroFrame = null;

    const updateHeroState = () => {
        const header = document.querySelector('.site-header');
        const headerHeight = header ? header.offsetHeight : 82;
        const mobile = window.innerWidth <= 760;
        const startWidth = Math.min(window.innerWidth * (mobile ? 0.58 : 0.36), mobile ? 280 : 560);
        const endWidth = mobile ? 68 : 82;
        const travel = Math.max(window.innerHeight * 0.78, 520);
        const progress = Math.min(Math.max(window.scrollY / travel, 0), 1);
        const moveProgress = Math.min(progress * 1.35, 1);
        const easedMove = moveProgress * moveProgress * (3 - (2 * moveProgress));
        const scaleProgress = Math.min(progress * 1.8, 1);
        const easedScale = scaleProgress * scaleProgress * (3 - (2 * scaleProgress));
        const startY = headerHeight + ((window.innerHeight - headerHeight) / 2);
        const endY = headerHeight / 2;
        const logoY = startY + ((endY - startY) * easedMove);
        const logoScale = 1 + (((endWidth / startWidth) - 1) * easedScale);
        const claimProgress = Math.min(Math.max((progress - 0.08) / 0.82, 0), 1);
        const claimEase = claimProgress * claimProgress * (3 - (2 * claimProgress));

        objectMark.style.width = `${startWidth}px`;
        objectMark.style.top = `${logoY}px`;
        objectMark.style.transform = `translate(-50%, -50%) scale(${logoScale})`;

        if (objectClaim) {
            objectClaim.style.transform = `translateY(${(1 - claimEase) * window.innerHeight * 0.82}px)`;
        }

        if (siteNav) {
            siteNav.style.setProperty('--nav-logo-space', `${112 * easedMove}px`);
        }

        document.body.classList.toggle('is-hero-scrolled', progress > 0.08);
        document.body.classList.toggle('is-logo-docked', progress > 0.48);
        heroFrame = null;
    };

    const requestHeroUpdate = () => {
        if (!heroFrame) {
            heroFrame = window.requestAnimationFrame(updateHeroState);
        }
    };

    updateHeroState();
    window.addEventListener('scroll', requestHeroUpdate, { passive: true });
    window.addEventListener('resize', requestHeroUpdate);

    document.querySelectorAll('a[href="#inicio"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            window.history.pushState(null, '', '#inicio');
            window.scrollTo({
                top: getHeroClaimPosition(),
                behavior: 'smooth',
            });
        });
    });

    if (window.location.hash === '#inicio') {
        window.requestAnimationFrame(() => {
            window.scrollTo({
                top: getHeroClaimPosition(),
                behavior: 'instant',
            });
        });
    }
}

if (navToggle && siteNav) {
    navToggle.addEventListener('click', () => {
        const expanded = navToggle.getAttribute('aria-expanded') === 'true';
        navToggle.setAttribute('aria-expanded', String(!expanded));
        siteNav.classList.toggle('is-open', !expanded);
    });

    siteNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            navToggle.setAttribute('aria-expanded', 'false');
            siteNav.classList.remove('is-open');
        });
    });
}

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -8% 0px',
    });

    revealNodes.forEach((node) => observer.observe(node));
} else {
    revealNodes.forEach((node) => node.classList.add('is-visible'));
}

serviceTriggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const service = trigger.getAttribute('data-service');

        if (serviceField && service) {
            serviceField.value = service;
        }
    });
});

if (clientGrid && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const clientTiles = [...clientGrid.querySelectorAll('[data-client-tile]')];
    const visibleClientCount = Math.min(16, clientTiles.length);
    let clientTimer = null;
    let previousPair = [];

    const swapClients = () => {
        let firstIndex;
        let secondIndex;

        // Elegimos una casilla visible y un logo de la reserva que todavía no se ve.
        do {
            firstIndex = Math.floor(Math.random() * visibleClientCount);
            secondIndex = visibleClientCount
                + Math.floor(Math.random() * (clientTiles.length - visibleClientCount));
        } while (
            previousPair.includes(firstIndex)
            || previousPair.includes(secondIndex)
        );

        previousPair = [firstIndex, secondIndex];

        const firstTile = clientTiles[firstIndex];
        const secondTile = clientTiles[secondIndex];
        const firstImage = firstTile.querySelector('img');
        const secondImage = secondTile.querySelector('img');

        firstTile.classList.add('is-changing');

        window.setTimeout(() => {
            // El logo que sale pasa a la reserva y deja sitio al nuevo.
            const firstSource = firstImage.src;
            const firstAlt = firstImage.alt;

            firstImage.src = secondImage.src;
            firstImage.alt = secondImage.alt;
            secondImage.src = firstSource;
            secondImage.alt = firstAlt;

            firstTile.classList.remove('is-changing');
        }, 340);
    };

    const startClientRotation = () => {
        if (!clientTimer && !document.hidden) {
            clientTimer = window.setInterval(swapClients, 2200);
        }
    };

    const stopClientRotation = () => {
        window.clearInterval(clientTimer);
        clientTimer = null;
    };

    // La animación solo funciona mientras el bloque de clientes está a la vista.
    const clientObserver = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            startClientRotation();
        } else {
            stopClientRotation();
        }
    }, {
        threshold: 0.08,
    });

    clientObserver.observe(clientGrid);

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopClientRotation();
        } else if (clientGrid.getBoundingClientRect().top < window.innerHeight
            && clientGrid.getBoundingClientRect().bottom > 0) {
            startClientRotation();
        }
    });
}
