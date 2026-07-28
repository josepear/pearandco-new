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

    const updateIntegralScene = () => {
        const header = document.querySelector('.site-header');
        const headerHeight = header ? header.offsetHeight : 82;
        const visibleHeight = Math.max(window.innerHeight - headerHeight, 1);
        const sectionTop = integralSection.getBoundingClientRect().top;
        const travel = Math.max(integralSection.offsetHeight - visibleHeight, 1);
        const progress = Math.min(Math.max((headerHeight - sectionTop) / travel, 0), 1);
        // Primero se construye y se deja leer la composición inicial.
        const revealProgress = Math.min(progress / 0.34, 1);
        const revealEased = revealProgress * revealProgress * (3 - (2 * revealProgress));
        // El viaje lateral empieza después de esa pausa y termina antes de los conmutadores.
        const horizontalProgress = Math.min(Math.max((progress - 0.48) / 0.42, 0), 1);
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
        const titleStartX = window.innerWidth <= 760 ? 25 : 32;
        const mobile = window.innerWidth <= 760;
        // La pera se queda centrada mientras se construye la primera composición.
        // Durante el viaje horizontal también permanece fija; solo cambia su opacidad.
        const pearOpacity = mobile
            ? 1
            : 1 - horizontalEased;

        integralSection.style.setProperty('--integral-bg', `rgb(${backgroundColor.join(', ')})`);
        integralSection.style.setProperty('--integral-track-x', mobile ? '0vw' : `${(-horizontalEased * 100).toFixed(3)}vw`);
        integralSection.style.setProperty('--integral-title-x', `${(1 - revealEased) * titleStartX}vw`);
        integralSection.style.setProperty('--integral-title-y', `${mobile ? (1 - revealEased) * 33 : 0}vh`);
        integralSection.style.setProperty('--integral-copy-x', `${mobile ? 0 : (1 - revealEased) * 55}vw`);
        integralSection.style.setProperty('--integral-copy-y', `${mobile ? (1 - revealEased) * 55 : 0}vh`);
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

    const requestIntegralUpdate = () => {
        if (!integralFrame) {
            integralFrame = window.requestAnimationFrame(updateIntegralScene);
        }
    };

    updateIntegralScene();
    window.addEventListener('scroll', requestIntegralUpdate, { passive: true });
    window.addEventListener('resize', requestIntegralUpdate);
}

if (areaToggles.length) {
    const reducedAreaMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const areaPanelAnimations = new WeakMap();
    let areaAnimationToken = 0;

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
                duration: open ? 680 : 540,
                easing: open
                    ? 'cubic-bezier(0.22, 1, 0.36, 1)'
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

    const placeAreaBelowHeader = (toggle, behavior = 'smooth') => {
        const item = toggle.closest('[data-area-item]');
        const header = document.querySelector('.site-header');

        if (!item) {
            return;
        }

        const headerHeight = header?.offsetHeight ?? 0;
        const target = window.scrollY + item.getBoundingClientRect().top - headerHeight;

        window.scrollTo({
            top: Math.max(0, target),
            behavior: reducedAreaMotion ? 'instant' : behavior,
        });
    };

    const placeCollapsedAreasBelowHeader = () => {
        const areas = document.querySelector('.rd-areas');
        const header = document.querySelector('.site-header');

        if (!areas) {
            return;
        }

        const headerHeight = header?.offsetHeight ?? 0;
        const target = window.scrollY + areas.getBoundingClientRect().top - headerHeight;

        window.scrollTo({
            top: Math.max(0, target),
            behavior: 'instant',
        });
    };

    const keepToggleInPlace = (toggle) => {
        const initialTop = toggle.getBoundingClientRect().top;
        let frame = null;
        let running = true;

        const updatePosition = () => {
            const movement = toggle.getBoundingClientRect().top - initialTop;

            if (Math.abs(movement) > 0.5) {
                window.scrollBy({
                    top: movement,
                    behavior: 'instant',
                });
            }

            if (running) {
                frame = window.requestAnimationFrame(updatePosition);
            }
        };

        frame = window.requestAnimationFrame(updatePosition);

        return () => {
            running = false;

            if (frame) {
                window.cancelAnimationFrame(frame);
            }
        };
    };

    const activateArea = async (activeToggle, sourceToggle) => {
        const currentToken = ++areaAnimationToken;
        const animations = [];
        const stopKeepingPosition = sourceToggle
            ? keepToggleInPlace(sourceToggle)
            : () => {};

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

        await Promise.all(animations);
        stopKeepingPosition();

        if (currentToken === areaAnimationToken) {
            if (activeToggle) {
                placeAreaBelowHeader(activeToggle);
            } else {
                placeCollapsedAreasBelowHeader();
            }
        }
    };

    areaToggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            activateArea(isOpen ? null : toggle, toggle);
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
