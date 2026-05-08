/**
 * =====================================================
 * VISOR DIGITAL SIGNAGE - JavaScript
 * Connexió amb API REST, rotació de diapositives,
 * transicions, i actualització periòdica.
 * =====================================================
 */

// ===== CONFIGURACIÓ =====
const CONFIG = {
    API_BASE: window.location.origin + '/api',
    POLLING_INTERVAL: 30000,    // Actualització cada 30 segons
    CLOCK_INTERVAL: 1000,       // Rellotge cada segon
    TRANSITIONS: ['fade', 'slideLeft', 'slideUp', 'zoom'],
    RSS_PROXY: null,             // S'usarà un proxy CORS si cal
};

// ===== ESTAT DE L'APLICACIÓ =====
const state = {
    pantallaId: null,
    pantallaNom: '',
    diapositives: [],
    currentSlide: 0,
    isPaused: false,
    timer: null,
    progressTimer: null,
    progressValue: 0,
    pollingTimer: null,
};

// ===== ELEMENTS DEL DOM =====
const DOM = {
    selectorScreen: document.getElementById('selector-screen'),
    visorScreen: document.getElementById('visor-screen'),
    pantallesList: document.getElementById('pantalles-list'),
    pantallaNom: document.getElementById('pantalla-nom'),
    slideCounter: document.getElementById('slide-counter'),
    slideBackground: document.getElementById('slide-background'),
    slideTitle: document.getElementById('slide-title'),
    slideBody: document.getElementById('slide-body'),
    slideContent: document.getElementById('slide-content'),
    slideContainer: document.getElementById('slide-container'),
    progressFill: document.getElementById('progress-fill'),
    indicators: document.getElementById('slide-indicators'),
    clock: document.getElementById('clock'),
    clockTime: document.getElementById('clock-time'),
    clockDate: document.getElementById('clock-date'),
    btnBack: document.getElementById('btn-back'),
    btnPause: document.getElementById('btn-pause'),
    btnFullscreen: document.getElementById('btn-fullscreen'),
    connectionStatus: document.getElementById('connection-status'),
};

// ===== INICIALITZACIÓ =====
document.addEventListener('DOMContentLoaded', () => {
    // Comprovar si hi ha una pantalla a la URL
    const params = new URLSearchParams(window.location.search);
    const pantallaId = params.get('pantalla');

    if (pantallaId) {
        startVisor(parseInt(pantallaId));
    } else {
        loadPantalles();
    }

    // Events
    DOM.btnBack.addEventListener('click', goBack);
    DOM.btnPause.addEventListener('click', togglePause);
    DOM.btnFullscreen.addEventListener('click', toggleFullscreen);

    // Teclat
    document.addEventListener('keydown', handleKeyboard);
});

// ===== CARREGAR PANTALLES =====
async function loadPantalles() {
    try {
        const response = await fetch(`${CONFIG.API_BASE}/pantalles`);
        const json = await response.json();

        if (json.status === 'ok' && json.data.length > 0) {
            renderPantalles(json.data);
        } else {
            DOM.pantallesList.innerHTML = `
                <div class="loading">
                    <p>No hi ha pantalles disponibles.</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error carregant pantalles:', error);
        DOM.pantallesList.innerHTML = `
            <div class="loading">
                <p>⚠️ Error de connexió amb l'API</p>
                <p style="font-size: 16px; margin-top: 10px;">Comprova que el servidor està actiu.</p>
            </div>
        `;
    }
}

function renderPantalles(pantalles) {
    DOM.pantallesList.innerHTML = pantalles.map(p => `
        <div class="pantalla-card" 
             role="listitem"
             tabindex="0" 
             onclick="startVisor(${p.id})"
             onkeydown="if(event.key==='Enter')startVisor(${p.id})"
             aria-label="Pantalla: ${p.nom}, ${p.ubicacio}, ${p.diapositives_count} diapositives">
            <div class="card-icon" aria-hidden="true">🖥️</div>
            <h2>${p.nom}</h2>
            <p class="card-location">📍 ${p.ubicacio}</p>
            <span class="card-slides">🎞️ ${p.diapositives_count} diapositives</span>
        </div>
    `).join('');
}

// ===== INICIAR VISOR =====
async function startVisor(pantallaId) {
    state.pantallaId = pantallaId;

    try {
        const response = await fetch(`${CONFIG.API_BASE}/pantalles/${pantallaId}/diapositives`);
        const json = await response.json();

        if (json.status === 'bloquejada') {
            alert('Aquesta pantalla està bloquejada.');
            return;
        }

        if (json.status === 'ok' && json.data.length > 0) {
            state.pantallaNom = json.pantalla;
            state.diapositives = json.data;
            state.currentSlide = 0;
            state.isPaused = false;

            // Canviar a vista visor
            DOM.selectorScreen.style.display = 'none';
            DOM.visorScreen.style.display = 'block';
            DOM.clock.style.display = 'block';
            DOM.pantallaNom.textContent = state.pantallaNom;

            // Generar indicadors
            renderIndicators();

            // Mostrar primera diapositiva
            showSlide(0);

            // Iniciar rellotge
            updateClock();
            setInterval(updateClock, CONFIG.CLOCK_INTERVAL);

            // Iniciar polling per actualitzar contingut
            state.pollingTimer = setInterval(refreshContent, CONFIG.POLLING_INTERVAL);

            hideConnectionError();
        } else {
            alert('No hi ha diapositives per a aquesta pantalla.');
        }
    } catch (error) {
        console.error('Error carregant diapositives:', error);
        showConnectionError();
    }
}

// ===== MOSTRAR DIAPOSITIVA =====
function showSlide(index) {
    if (index < 0 || index >= state.diapositives.length) return;

    const slide = state.diapositives[index];
    state.currentSlide = index;

    // Transició aleatòria
    const transition = CONFIG.TRANSITIONS[Math.floor(Math.random() * CONFIG.TRANSITIONS.length)];
    DOM.slideContainer.className = 'slide-container slide-transition-' + transition;

    // Forçar reflow per reiniciar l'animació
    DOM.slideContent.style.animation = 'none';
    DOM.slideContent.offsetHeight; // trigger reflow
    DOM.slideContent.style.animation = '';

    // Imatge de fons
    if (slide.imatge_url) {
        DOM.slideBackground.style.backgroundImage = `url('${slide.imatge_url}')`;
        DOM.slideBackground.style.opacity = '1';
    } else {
        DOM.slideBackground.style.backgroundImage = 'none';
        DOM.slideBackground.style.opacity = '0';
    }

    // Títol
    DOM.slideTitle.textContent = slide.titol;

    // Contingut segons tipus
    if (slide.tipus === 'rss' && slide.font_url) {
        DOM.slideBody.innerHTML = slide.contingut || '<p>Carregant notícies...</p>';
        loadRSSContent(slide.font_url);
    } else if (slide.tipus === 'api' && slide.font_url) {
        DOM.slideBody.innerHTML = slide.contingut || '<p>Carregant notícies...</p>';
        loadWPContent(slide.font_url);
    } else {
        DOM.slideBody.innerHTML = slide.contingut || '';
    }

    // Comptador
    DOM.slideCounter.textContent = `${index + 1} / ${state.diapositives.length}`;

    // Indicadors
    updateIndicators(index);

    // Barra de progrés i timer
    startSlideTimer(slide.duracio);
}

// ===== TIMER DE DIAPOSITIVA =====
function startSlideTimer(duration) {
    clearTimeout(state.timer);
    clearInterval(state.progressTimer);
    state.progressValue = 0;
    DOM.progressFill.style.width = '0%';

    if (state.isPaused) return;

    const totalMs = duration * 1000;
    const step = 50; // actualitzar cada 50ms

    state.progressTimer = setInterval(() => {
        if (state.isPaused) return;

        state.progressValue += (step / totalMs) * 100;
        DOM.progressFill.style.width = Math.min(state.progressValue, 100) + '%';
    }, step);

    state.timer = setTimeout(() => {
        clearInterval(state.progressTimer);
        nextSlide();
    }, totalMs);
}

function nextSlide() {
    const next = (state.currentSlide + 1) % state.diapositives.length;
    showSlide(next);
}

function prevSlide() {
    const prev = (state.currentSlide - 1 + state.diapositives.length) % state.diapositives.length;
    showSlide(prev);
}

// ===== INDICADORS =====
function renderIndicators() {
    DOM.indicators.innerHTML = state.diapositives.map((_, i) => `
        <button class="indicator ${i === 0 ? 'active' : ''}" 
                role="tab"
                aria-selected="${i === 0}"
                aria-label="Diapositiva ${i + 1}"
                onclick="goToSlide(${i})">
        </button>
    `).join('');
}

function updateIndicators(activeIndex) {
    const indicators = DOM.indicators.querySelectorAll('.indicator');
    indicators.forEach((ind, i) => {
        ind.classList.toggle('active', i === activeIndex);
        ind.setAttribute('aria-selected', i === activeIndex);
    });
}

function goToSlide(index) {
    showSlide(index);
}

// ===== CONTROLS =====
function togglePause() {
    state.isPaused = !state.isPaused;
    DOM.btnPause.textContent = state.isPaused ? '▶️ Reprèn' : '⏸️ Pausa';
    DOM.btnPause.setAttribute('aria-label', state.isPaused ? 'Reprendre reproducció' : 'Pausar reproducció');

    if (!state.isPaused) {
        const slide = state.diapositives[state.currentSlide];
        startSlideTimer(slide.duracio);
    }
}

function toggleFullscreen() {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch(err => {
            console.log('Error en pantalla completa:', err);
        });
    } else {
        document.exitFullscreen();
    }
}

function goBack() {
    clearTimeout(state.timer);
    clearInterval(state.progressTimer);
    clearInterval(state.pollingTimer);

    DOM.visorScreen.style.display = 'none';
    DOM.clock.style.display = 'none';
    DOM.selectorScreen.style.display = 'flex';

    // Netejar URL
    window.history.replaceState({}, '', '/visor/');
}

// ===== TECLAT =====
function handleKeyboard(e) {
    switch (e.key) {
        case 'ArrowRight':
        case ' ':
            e.preventDefault();
            nextSlide();
            break;
        case 'ArrowLeft':
            e.preventDefault();
            prevSlide();
            break;
        case 'p':
        case 'P':
            togglePause();
            break;
        case 'f':
        case 'F':
            toggleFullscreen();
            break;
        case 'Escape':
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                goBack();
            }
            break;
    }
}

// ===== RELLOTGE =====
function updateClock() {
    const now = new Date();
    DOM.clockTime.textContent = now.toLocaleTimeString('ca-ES', {
        hour: '2-digit',
        minute: '2-digit',
    });
    DOM.clockDate.textContent = now.toLocaleDateString('ca-ES', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
}

// ===== ACTUALITZACIÓ PERIÒDICA (POLLING) =====
async function refreshContent() {
    try {
        const response = await fetch(`${CONFIG.API_BASE}/pantalles/${state.pantallaId}/diapositives`);
        const json = await response.json();

        if (json.status === 'ok') {
            // Comprovar si hi ha canvis
            const newData = JSON.stringify(json.data);
            const currentData = JSON.stringify(state.diapositives);

            if (newData !== currentData) {
                console.log('Contingut actualitzat des de l\'API');
                state.diapositives = json.data;
                renderIndicators();

                // Si la diapositiva actual ja no existeix, tornar al principi
                if (state.currentSlide >= state.diapositives.length) {
                    showSlide(0);
                }
            }

            hideConnectionError();
        }
    } catch (error) {
        console.error('Error al actualitzar contingut:', error);
        showConnectionError();
    }
}

// ===== RSS =====
async function loadRSSContent(feedUrl) {
    try {
        // Usar un proxy CORS públic per RSS
        const proxyUrl = `https://api.allorigins.win/get?url=${encodeURIComponent(feedUrl)}`;
        const response = await fetch(proxyUrl);
        const data = await response.json();

        if (data.contents) {
            const parser = new DOMParser();
            const xml = parser.parseFromString(data.contents, 'text/xml');
            const items = xml.querySelectorAll('item');

            let html = '<ul class="rss-items">';
            const maxItems = 4; // Mostrar màxim 4 notícies
            let count = 0;

            items.forEach(item => {
                if (count >= maxItems) return;
                const title = item.querySelector('title')?.textContent || '';
                const description = item.querySelector('description')?.textContent || '';
                // Netejar HTML de la descripció
                const cleanDesc = description.replace(/<[^>]*>/g, '').substring(0, 150);

                html += `
                    <li>
                        <div>
                            <div class="rss-item-title">${title}</div>
                            <div class="rss-item-desc">${cleanDesc}...</div>
                        </div>
                    </li>
                `;
                count++;
            });

            html += '</ul>';
            DOM.slideBody.innerHTML = html;
        }
    } catch (error) {
        console.log('No s\'ha pogut carregar el RSS:', error);
        // Mantenir el contingut per defecte
    }
}

// ===== WORDPRESS API =====
async function loadWPContent(apiUrl) {
    try {
        const response = await fetch(apiUrl);
        const posts = await response.json();

        if (Array.isArray(posts) && posts.length > 0) {
            let html = '<ul class="rss-items">';
            
            posts.forEach(post => {
                const title = post.title && post.title.rendered ? post.title.rendered : '';
                const excerpt = post.excerpt && post.excerpt.rendered ? post.excerpt.rendered : '';
                const cleanDesc = excerpt.replace(/<[^>]*>/g, '').trim().substring(0, 120);

                // Obtenir la imatge destacada des de _embedded
                let imgUrl = '';
                try {
                    if (post._embedded && post._embedded['wp:featuredmedia'] && post._embedded['wp:featuredmedia'][0]) {
                        const media = post._embedded['wp:featuredmedia'][0];
                        // Preferir la mida "medium" per rendiment, si no "source_url"
                        if (media.media_details && media.media_details.sizes && media.media_details.sizes.medium) {
                            imgUrl = media.media_details.sizes.medium.source_url;
                        } else {
                            imgUrl = media.source_url || '';
                        }
                    }
                } catch (e) {
                    imgUrl = '';
                }

                const imgHtml = imgUrl ? `<img src="${imgUrl}" alt="${title}" class="rss-item-img" />` : '';

                html += `
                    <li>
                        ${imgHtml}
                        <div>
                            <div class="rss-item-title">${title}</div>
                            <div class="rss-item-desc">${cleanDesc}${cleanDesc.length > 100 ? '...' : ''}</div>
                        </div>
                    </li>
                `;
            });

            html += '</ul>';
            DOM.slideBody.innerHTML = html;
        } else {
            DOM.slideBody.innerHTML = '<p>No hi ha notícies disponibles en aquest moment.</p>';
        }
    } catch (error) {
        console.error("Error al carregar l'API de WordPress:", error);
    }
}

// ===== CONNEXIÓ =====
function showConnectionError() {
    DOM.connectionStatus.style.display = 'block';
}

function hideConnectionError() {
    DOM.connectionStatus.style.display = 'none';
}
