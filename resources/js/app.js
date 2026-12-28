import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
let motionPaused = false; // the visitor's "Jeda animasi" in the menu
let pauseRibbon = null;
const coarsePointer = matchMedia('(pointer: coarse)').matches;
const lerp = (a, b, k) => a + (b - a) * k;
// heavy one-off setup waits for a quiet main thread (Safari has no requestIdleCallback)
const whenIdle = (callback, timeout) => (window.requestIdleCallback
    ? requestIdleCallback(callback, { timeout })
    : setTimeout(callback, 300));

// Opening curtain (app.css): a click, scroll or key opens it at once; the ID card waits for that
const intro = document.getElementById('intro');
const curtain = intro.getAnimations()[0]; // none without a curtain
const liftAt = curtain?.effect.getTiming().delay ?? 0;
const curtainLifts = new Promise((resolve) => {
    if (!curtain || curtain.currentTime >= liftAt) return resolve();
    intro.addEventListener('animationstart', (event) => { if (event.target === intro) resolve(); }); // the dot's own event bubbles up
    const skip = () => {
        if (curtain.currentTime >= liftAt) return;
        [intro, ...document.querySelectorAll('.hero-in')].flatMap((el) => el.getAnimations({ subtree: el === intro }))
            .forEach((animation) => { animation.currentTime = liftAt; });
    };
    ['pointerdown', 'wheel', 'keydown'].forEach((event) => addEventListener(event, skip, { once: true, passive: true }));
});

// Inertial page scroll; anchors glide instead of jumping
const lenis = reduce ? null : new Lenis({ lerp: .09 });
// both paths honour the sections' CSS scroll-margin-top, so the fixed nav never covers a section label
document.querySelectorAll('a[href^="#"]').forEach((a) => a.addEventListener('click', (e) => {
    const href = a.getAttribute('href');
    const t = document.querySelector(href);
    if (!t) return;
    e.preventDefault();
    lenis ? lenis.scrollTo(t, { duration: 1.4 }) : t.scrollIntoView({ behavior: 'auto' });
    history[location.hash === href ? 'replaceState' : 'pushState'](null, '', href);
    // the next Tab continues from the target section; tabindex only while focused, so plain clicks never focus sections
    t.setAttribute('tabindex', '-1');
    t.addEventListener('blur', () => t.removeAttribute('tabindex'), { once: true });
    t.focus({ preventScroll: true });
    wake();
}));
// Back/Forward during an anchor glide: let the browser's scroll win instead of Lenis finishing the old glide
addEventListener('popstate', () => { lenis?.stop(); lenis?.start(); });

const photo = document.getElementById('portrait');
const particleCanvas = document.getElementById('portrait-particles');
const ptr = { x: -100, y: -100 };

// Originkit Ribbon Glow (React) behind the hero, loaded on demand so React stays out of the main bundle
const ribbonHost = document.getElementById('hero-ribbon');
// reduced motion: not mounted at all (it would redraw every frame even when still); the CSS glow stays instead
if (ribbonHost && !reduce) {
    // after first paint and once the main thread is idle: React's parse and the shader compile are the heaviest
    // tasks of the load; the CSS glow covers the gap and the canvas fades in over it
    whenIdle(() => import('./ribbon-background.jsx')
        .then(({ mountRibbonGlow }) => { pauseRibbon = mountRibbonGlow(ribbonHost, motionPaused); })
        .catch(() => {}), 1500); // chunk failed to load: the CSS glow stays
}

// The portrait in "Tentang" as ~30k particles drawn by WebGL in a single call. They fly in the first time
// the section is reached, scatter and fade as it scrolls out of view either way and reassemble as it comes
// back (pure functions of time and scroll), and bulge away from the pointer. The CPU only updates uniforms.
const PARTICLE_VERTEX = `
    attribute vec2 aHome;
    attribute vec2 aScatter;
    attribute float aDelay;
    attribute vec4 aColor;
    uniform vec2 uCanvas;
    uniform vec2 uOrigin;
    uniform float uRatio;
    uniform float uSnap;
    uniform float uElapsed;
    uniform float uIntroDuration;
    uniform float uProgress;
    uniform float uPointSize;
    uniform vec2 uPointer;
    uniform float uPointerStrength;
    uniform float uRadius;
    varying vec4 vColor;

    void main() {
        float intro = clamp((uElapsed - aDelay) / uIntroDuration, 0.0, 1.0);
        float spread = max(uProgress, pow(1.0 - intro, 3.0) * 1.3); // 1 - easeOutCubic
        vec2 position = aHome + aScatter * spread;
        vec2 away = position - uPointer;
        float distance = length(away);
        position += away / max(distance, 1.0) * (1.0 - smoothstep(0.0, uRadius, distance)) * uRadius * 0.22 * uPointerStrength;
        // lock every dot to whole device pixels, otherwise 125%/150% screens show moiré bands
        vec2 device = floor((position + uOrigin) * uRatio) + uSnap;
        vec2 clip = device / (uCanvas * uRatio) * 2.0 - 1.0;
        gl_Position = vec4(clip.x, -clip.y, 0.0, 1.0);
        gl_PointSize = uPointSize;
        vColor = aColor;
    }
`;
const PARTICLE_FRAGMENT = `
    precision mediump float;
    uniform float uAlpha;
    varying vec4 vColor;

    void main() {
        float alpha = vColor.a * uAlpha;
        gl_FragColor = vec4(vColor.rgb * alpha, alpha); // premultiplied, matches the canvas default
    }
`;

const initParticles = () => {
    const portrait = photo.querySelector('.portrait-image');
    const gl = particleCanvas.getContext('webgl', { antialias: false });
    if (!gl) return; // no WebGL: the plain <img> stays visible
    const compile = (type, source) => {
        const shader = gl.createShader(type);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);
        return shader;
    };
    const program = gl.createProgram();
    gl.attachShader(program, compile(gl.VERTEX_SHADER, PARTICLE_VERTEX));
    gl.attachShader(program, compile(gl.FRAGMENT_SHADER, PARTICLE_FRAGMENT));
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return;
    gl.useProgram(program);

    const uniform = Object.fromEntries(['uCanvas', 'uOrigin', 'uRatio', 'uSnap', 'uElapsed', 'uIntroDuration', 'uProgress', 'uPointSize', 'uPointer', 'uPointerStrength', 'uRadius', 'uAlpha']
        .map((name) => [name, gl.getUniformLocation(program, name)]));
    const geometry = gl.createBuffer();
    const colors = gl.createBuffer();
    const bindAttribute = (buffer, name, size, type, normalized, stride, offset) => {
        const location = gl.getAttribLocation(program, name);
        gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
        gl.enableVertexAttribArray(location);
        gl.vertexAttribPointer(location, size, type, normalized, stride, offset);
    };
    // geometry per particle: home x/y, scatter x/y, intro delay = 5 floats
    bindAttribute(geometry, 'aHome', 2, gl.FLOAT, false, 20, 0);
    bindAttribute(geometry, 'aScatter', 2, gl.FLOAT, false, 20, 8);
    bindAttribute(geometry, 'aDelay', 1, gl.FLOAT, false, 20, 16);
    bindAttribute(colors, 'aColor', 4, gl.UNSIGNED_BYTE, true, 0, 0);
    gl.enable(gl.BLEND);
    gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
    gl.clearColor(0, 0, 0, 0);

    const duotoneShadow = [38, 42, 30];
    const duotoneLight = [236, 236, 228]; // --fg
    const duotoneLime = [201, 236, 34]; // --accent
    const introDuration = 1400;
    const introStagger = 700;
    gl.uniform1f(uniform.uIntroDuration, introDuration);
    gl.uniform1f(uniform.uRadius, 110);

    const sampleCanvas = document.createElement('canvas');
    const sampleContext = sampleCanvas.getContext('2d', { willReadFrequently: true });
    const push = { x: 0, y: 0, strength: 0 }; // smoothed pointer bulge
    let count = 0;
    let pad = 240; // room around the photo so scattered particles are not clipped
    const origin = { x: 240, y: 240 }; // photo top-left inside the canvas, in CSS px
    let width = 0;
    let height = 0;
    let introStart = 0;
    let lastProgress = -1;
    let needsDraw = false;

    const resizeParticles = () => {
        if (!portrait.naturalWidth || gl.isContextLost()) return;
        const bounds = portrait.getBoundingClientRect();
        // full device resolution keeps the dots crisp on 3x phones; less padding there keeps memory down
        const ratio = Math.min(devicePixelRatio || 1, 3);
        // the photo is smaller on phones, so a finer grid keeps the face readable (re-checked on rotate)
        const small = innerWidth < 768;
        // grid spacing and dot size in whole device pixels, so every gap is identical
        const deviceStep = Math.max(2, Math.round((small ? 2 : 2.5) * ratio));
        const step = deviceStep / ratio;
        const dotPixels = Math.max(1, Math.round(deviceStep * .75));
        const reachScale = small ? .65 : 1;
        pad = small ? 170 : 240;
        particleCanvas.style.setProperty('--pad', `${pad}px`);
        width = bounds.width;
        height = bounds.height;
        // canvas edge on a device pixel, and backing store exactly 1:1 with its CSS size (no resampling)
        const snapOffset = (edge) => ((edge - pad) * ratio - Math.round((edge - pad) * ratio)) / ratio;
        origin.x = pad + snapOffset(bounds.left);
        origin.y = pad + snapOffset(bounds.top);
        particleCanvas.width = Math.max(1, Math.round((width + pad * 2) * ratio));
        particleCanvas.height = Math.max(1, Math.round((height + pad * 2) * ratio));
        const canvasWidth = particleCanvas.width / ratio;
        const canvasHeight = particleCanvas.height / ratio;
        Object.assign(particleCanvas.style, { left: `${-origin.x}px`, top: `${-origin.y}px`, width: `${canvasWidth}px`, height: `${canvasHeight}px` });
        gl.viewport(0, 0, particleCanvas.width, particleCanvas.height);
        gl.uniform2f(uniform.uCanvas, canvasWidth, canvasHeight);
        gl.uniform2f(uniform.uOrigin, origin.x, origin.y);
        gl.uniform1f(uniform.uRatio, ratio);
        gl.uniform1f(uniform.uPointSize, dotPixels);
        gl.uniform1f(uniform.uSnap, dotPixels % 2 ? .5 : 0); // odd sizes centre on a pixel, even on a pixel edge

        sampleCanvas.width = Math.max(1, Math.round(width / step));
        sampleCanvas.height = Math.max(1, Math.round(height / step));
        sampleContext.clearRect(0, 0, sampleCanvas.width, sampleCanvas.height);
        sampleContext.drawImage(portrait, 0, 0, sampleCanvas.width, sampleCanvas.height);
        const pixels = sampleContext.getImageData(0, 0, sampleCanvas.width, sampleCanvas.height).data;
        const geometryData = [];
        const colorData = [];
        for (let y = 0; y < sampleCanvas.height; y++) {
            for (let x = 0; x < sampleCanvas.width; x++) {
                const index = (y * sampleCanvas.width + x) * 4;
                if (pixels[index + 3] < 100) continue;
                const px = x * step;
                const py = y * step;
                // scatter direction: away from the photo centre, with some noise and an upward drift
                const angle = Math.atan2(py - height / 2, px - width / 2) + (Math.random() - .5) * 1.4;
                const reach = (30 + Math.random() * 110) * reachScale;
                geometryData.push(px, py, Math.cos(angle) * reach, Math.sin(angle) * reach - Math.random() * 60 * reachScale, Math.random() * introStagger);
                // duotone in the site palette: shadows -> dark olive, lights -> off-white, a touch of lime in the mid-tones
                const luma = Math.min(1, Math.max(0, ((pixels[index] * .299 + pixels[index + 1] * .587 + pixels[index + 2] * .114) / 255 - .08) / .8));
                const light = luma * luma * (3 - 2 * luma); // S-curve keeps the face readable
                const lime = light * (1 - light) * .5;
                for (let c = 0; c < 3; c++) colorData.push(Math.round(lerp(lerp(duotoneShadow[c], duotoneLight[c], light), duotoneLime[c], lime)));
                colorData.push(pixels[index + 3]);
            }
        }
        gl.bindBuffer(gl.ARRAY_BUFFER, geometry);
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(geometryData), gl.STATIC_DRAW);
        gl.bindBuffer(gl.ARRAY_BUFFER, colors);
        gl.bufferData(gl.ARRAY_BUFFER, new Uint8Array(colorData), gl.STATIC_DRAW);
        count = colorData.length / 4;
        needsDraw = true; // resizing cleared the canvas
        wake();
    };

    // The ResizeObserver's first callback builds the particles when the image is already loaded
    if (!portrait.complete) portrait.addEventListener('load', resizeParticles, { once: true });
    new ResizeObserver(resizeParticles).observe(photo);
    // browser zoom or a move to another monitor changes the DPR without resizing the (capped) photo
    const watchPixelRatio = () => matchMedia(`(resolution: ${devicePixelRatio}dppx)`).addEventListener('change', () => {
        resizeParticles();
        watchPixelRatio();
    }, { once: true });
    watchPixelRatio();
    // GPU reset (driver crash, too many contexts): fall back to the plain photo
    particleCanvas.addEventListener('webglcontextlost', () => { count = 0; photo.classList.remove('has-particles'); photo.style.opacity = ''; });

    photo.renderParticles = () => {
        if (!count) return false;
        const bounds = particleCanvas.getBoundingClientRect(); // read before any style write this frame
        // 0 while the photo's centre is in the middle 70% of the screen, rising to 1 as it reaches either edge
        const centre = (bounds.top + bounds.height / 2 - innerHeight / 2) / (innerHeight / 2);
        const progress = Math.min(1, Math.max(0, (Math.abs(centre) - .35) / .6));
        photo.style.opacity = (1 - progress) ** 2.4;
        if (progress >= 1) { lastProgress = progress; return false; }
        const now = performance.now();
        // the fly-in starts once the portrait is mostly on screen, not while the scroll fade still hides it
        if (!introStart && progress < .3) introStart = now;
        const introElapsed = introStart ? now - introStart : 0;
        const introRunning = !!introStart && introElapsed < introDuration + introStagger;

        const px = ptr.x - bounds.left - origin.x;
        const py = ptr.y - bounds.top - origin.y;
        const active = px >= 0 && px <= width && py >= 0 && py <= height;
        if (active) {
            if (push.strength < .01) { push.x = px; push.y = py; } // grow from the pointer, don't sweep in
            push.x = lerp(push.x, px, .25);
            push.y = lerp(push.y, py, .25);
        }
        push.strength = lerp(push.strength, active ? 1 : 0, .12);
        const pushing = Math.abs(push.strength - (active ? 1 : 0)) > .005 || (active && Math.abs(push.x - px) + Math.abs(push.y - py) > .3);
        // nothing changed since the last frame: the canvas keeps showing the last frame
        if (!introRunning && !pushing && !needsDraw && progress === lastProgress) return false;
        lastProgress = progress;
        needsDraw = false;

        gl.uniform1f(uniform.uElapsed, introElapsed);
        gl.uniform1f(uniform.uProgress, progress);
        gl.uniform2f(uniform.uPointer, push.x, push.y);
        gl.uniform1f(uniform.uPointerStrength, push.strength);
        gl.uniform1f(uniform.uAlpha, Math.min(1, introElapsed / 500));
        gl.clear(gl.COLOR_BUFFER_BIT);
        gl.drawArrays(gl.POINTS, 0, count);
        // the <img> is hidden from the first draw; before the fly-in starts that draw is still transparent (uAlpha 0)
        photo.classList.add('has-particles');
        return introRunning || pushing;
    };
};
// built in idle time after load (shader compile + sampling ~30k pixels): not during the load, not mid-scroll
if (photo && particleCanvas && !reduce) whenIdle(initParticles, 3000);


addEventListener('pointermove', (event) => {
    ptr.x = event.clientX;
    ptr.y = event.clientY;
    wake();
}, { passive: true });
// A lifted finger or a mouse leaving the window must not keep pushing particles forever
const releasePointer = () => { ptr.x = ptr.y = -100; wake(); };
addEventListener('pointerup', (event) => { if (event.pointerType !== 'mouse') releasePointer(); }, { passive: true });
addEventListener('pointercancel', releasePointer, { passive: true });
document.documentElement.addEventListener('mouseleave', releasePointer);

let running = false;
const wake = () => { if (!running) { running = true; requestAnimationFrame(frame); } };
const frame = (time) => {
    lenis?.raf(time);
    const particlesMoving = photo?.renderParticles?.() ?? false;
    const cursorBusy = !reduce && !coarsePointer && moveCursor();
    const previewBusy = movePreview();
    const lanyardBusy = moveLanyard(time);
    const orbitBusy = moveOrbit(time);
    running = particlesMoving || cursorBusy || previewBusy || lanyardBusy || orbitBusy || !!lenis?.isScrolling;
    if (running) requestAnimationFrame(frame);
};
['scroll', 'wheel', 'touchmove', 'keydown'].forEach((event) => addEventListener(event, wake, { passive: true }));
if (!reduce) document.documentElement.classList.add('js-cursor');
wake();

// Cursor: dot + trailing halo that swells over links; ripples on click and on entering a link
const dot = document.getElementById('cursor-dot'), halo = document.getElementById('cursor-halo');
const cd = { x: -100, y: -100 }, ch = { x: -100, y: -100, s: .4, o: 0 };
let hover = false;
const ripple = (d) => {
    const r = document.createElement('div');
    r.className = 'cursor-ring';
    r.style.cssText = `left:${ptr.x}px;top:${ptr.y}px;--d:${d}s`;
    r.addEventListener('animationend', () => r.remove());
    document.body.appendChild(r);
};
addEventListener('pointerdown', () => { if (!reduce && !coarsePointer) [0, .09, .18].forEach(ripple); }, { passive: true });
// What is under the pointer drives the halo. Checked once per frame, so it
// also catches content scrolling under a still pointer.
const syncUnderPointer = () => {
    const el = document.elementFromPoint(ptr.x, ptr.y);
    const on = !!el?.closest('a, button, input, [data-hover]');
    if (on && !hover && !reduce) ripple(0);
    hover = on;
};
const moveCursor = () => {
    syncUnderPointer();
    cd.x = lerp(cd.x, ptr.x, .35); cd.y = lerp(cd.y, ptr.y, .35);
    ch.x = lerp(ch.x, ptr.x, .14); ch.y = lerp(ch.y, ptr.y, .14);
    ch.s = lerp(ch.s, hover ? 1 : .4, .15); ch.o = lerp(ch.o, hover ? 1 : 0, .15);
    dot.style.transform = `translate3d(${cd.x}px,${cd.y}px,0) translate(-50%,-50%)`;
    halo.style.transform = `translate3d(${ch.x}px,${ch.y}px,0) translate(-50%,-50%) scale(${ch.s})`;
    halo.style.opacity = ch.o;
    return Math.abs(ch.x - ptr.x) + Math.abs(ch.y - ptr.y) + Math.abs(ch.o - (hover ? 1 : 0)) > .2;
};


// "Proyek": hovering a cover shows a panel that trails the pointer. A click, tap or Enter opens the detail dialog;
// without JS the card is a plain link.
const detail = document.getElementById('project-detail');
const preview = document.getElementById('project-preview');
const previewPanel = preview.querySelector('.preview-panel');
const previewRing = preview.querySelector('.preview-ring');
const pp = { x: 0, y: 0 }, pr = { x: 0, y: 0 };
let previewing = false;
const hidePreview = () => {
    previewing = false;
    document.documentElement.classList.remove('previewing');
};
// The cover grows into the dialog's image and shrinks back on close (view transition, styled in app.css).
// #detail-image always carries the shared name; the cover only while the dialog is closed at one end of the transition.
let detailCover = null;
const morph = (update) => {
    if (reduce || motionPaused || !document.startViewTransition) return update();
    const transition = document.startViewTransition(update);
    transition.ready.catch(() => {}); // rejects when a quick second close skips this one
    return transition.finished;
};
const openDetail = (card) => {
    hidePreview();
    if (detail.open) return;
    const text = (selector) => card.querySelector(selector).textContent;
    const image = document.getElementById('detail-image');
    image.src = card.querySelector('img').src;
    image.alt = card.querySelector('img').alt;
    image.style.background = card.dataset.color;
    document.getElementById('detail-title').textContent = text('h3');
    document.getElementById('detail-meta').textContent = text('[data-meta]');
    document.getElementById('detail-desc').textContent = text('[data-desc]');
    const link = document.getElementById('detail-link');
    link.href = card.href;
    link.textContent = card.host === location.host ? 'Buka gambar penuh ↗' : 'Buka GitHub ↗';
    lenis?.stop();
    const cover = detailCover = card.querySelector('[data-cover]');
    cover.style.viewTransitionName = 'project-image';
    morph(() => {
        cover.style.viewTransitionName = '';
        detail.showModal();
        detail.scrollTop = 0;
    });
};
const closeDetail = async (event) => {
    event.preventDefault();
    const cover = detailCover;
    await morph(() => {
        detail.close();
        cover.style.viewTransitionName = 'project-image';
    });
    cover.style.viewTransitionName = '';
};
detail.addEventListener('submit', closeDetail); // "Tutup"
detail.addEventListener('cancel', closeDetail); // Escape, or Back on Android
detail.addEventListener('close', () => lenis?.start());
detail.addEventListener('click', (event) => { if (event.target === detail) closeDetail(event); }); // the backdrop
document.querySelectorAll('[data-project]').forEach((card, index) => {
    card.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return; // still a normal link for a new tab
        event.preventDefault();
        openDetail(card);
    });
    if (reduce || coarsePointer) return;
    const cover = card.querySelector('[data-cover]');
    cover.addEventListener('pointerenter', (event) => {
        if (event.pointerType !== 'mouse') return;
        if (!previewing) { pp.x = pr.x = event.clientX; pp.y = pr.y = event.clientY; }
        previewing = true;
        document.documentElement.classList.add('previewing');
        preview.style.setProperty('--index', index);
        wake();
    });
    cover.addEventListener('pointerleave', hidePreview);
});
const movePreview = () => {
    if (!previewing) return false;
    pp.x = lerp(pp.x, ptr.x, .1); pp.y = lerp(pp.y, ptr.y, .1);
    pr.x = lerp(pr.x, ptr.x, .22); pr.y = lerp(pr.y, ptr.y, .22);
    previewPanel.style.translate = `${pp.x}px ${pp.y}px`;
    previewRing.style.translate = `${pr.x}px ${pr.y}px`;
    return true;
};

// Fade-up reveal for blocks as they enter the viewport
// blocks already on screen (reload or a #works link) stay visible instead of blinking out and fading back in
document.querySelectorAll('[data-reveal]').forEach((el) => { if (el.getBoundingClientRect().top < innerHeight) el.classList.add('in'); });
if (!reduce) document.documentElement.classList.add('js-reveal');
const io = new IntersectionObserver((es) => es.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
}), { threshold: .15 });
document.querySelectorAll('[data-reveal]').forEach((el) => io.observe(el));

// Hero: the ID card swings on its strap and can be dragged. A chain of points (Verlet integration): the first is
// pinned to the top edge of #lanyard, the last two are the top and bottom of the card. The strap is elastic: it stretches
// under a pull and bounces back. Reduced motion skips the opening fall and the turns by itself; dragging still works there.
const STRAP = 190, CARD = 444, STRAP_PARTS = 5, STEP = 1000 / 240; // more steps per second = everything faster
const GRAVITY = .17, SPRING = .006, SPRING_DAMPING = .018, MAX_HOP = 7.5, MAX_SWING = 16; // per step
const STRAP_SLACK = STRAP - 2 * GRAVITY / SPRING; // unloaded length: the card's weight stretches it to exactly STRAP
const lanyard = document.getElementById('lanyard');
const lanyardCard = lanyard.querySelector('.lanyard-card');
const lanyardFlip = lanyard.querySelector('.lanyard-flip'), flipButton = lanyard.querySelector('button');
const strapBand = lanyard.querySelector('.strap-band'), strapEdges = lanyard.querySelectorAll('.strap-edge');
const strapPrint = lanyard.querySelectorAll('.lanyard-strap [data-at]');
// the band is cut into short pieces, so each can be lit by how far it is twisted
const strapPieces = Array.from({ length: STRAP_PARTS * 6 }, () => strapBand.cloneNode());
strapBand.replaceWith(...strapPieces);
const chain = Array.from({ length: STRAP_PARTS + 1 }, (_, i) => STRAP / STRAP_PARTS * i).concat(STRAP + CARD)
    .map((y) => ({ x: 0, y, px: 0, py: y }));
const cardTop = chain.at(-2), cardBottom = chain.at(-1);
// degrees the card is turned, and degrees per second: a loose spring to turnTarget, so it swings past and settles
const TURN_SPRING = 30, TURN_DAMPING = 4.2, TURN_KICK = 516, SWING_TURN = 40;
let turn = 0, turnTarget = 0, turnSpeed = 0, peeking = false;
let grab = null, dragged = false, lanyardAwake = false, lanyardTime = 0;

// the pointer from the strap's pin, in the card's own pixels: CSS scales #lanyard to the screen
const lanyardPointer = () => {
    const box = lanyard.getBoundingClientRect(), scale = box.width / lanyard.offsetWidth;
    return { x: (ptr.x - box.left) / scale - lanyard.offsetWidth / 2, y: (ptr.y - box.top) / scale };
};
const stepLanyard = (target) => {
    if (!reduce) { // swinging sideways turns the card a little too
        turnSpeed += (TURN_SPRING * (turnTarget - turn) - TURN_DAMPING * turnSpeed + SWING_TURN * (cardBottom.x - cardBottom.px)) * STEP / 1000;
        turn += turnSpeed * STEP / 1000;
        if (peeking && Math.abs(turn) > 153) { peeking = false; turnLanyard(0, TURN_KICK * .4); }
    }
    chain.slice(1).forEach((p) => {
        // capped, so a release from far away bounces instead of flying off the screen
        const vx = Math.min(MAX_SWING, Math.max(-MAX_SWING, (p.x - p.px) * .995)), vy = Math.max(-MAX_HOP, (p.y - p.py) * .995);
        p.px = p.x; p.py = p.y;
        p.x += vx; p.y += vy + GRAVITY;
    });
    const pulled = Math.hypot(cardTop.x, cardTop.y);
    if (pulled > STRAP_SLACK) {
        const nx = cardTop.x / pulled, ny = cardTop.y / pulled;
        const speed = (cardTop.x - cardTop.px) * nx + (cardTop.y - cardTop.py) * ny;
        const pull = (pulled - STRAP_SLACK) * SPRING + speed * SPRING_DAMPING;
        cardTop.x -= nx * pull; cardTop.y -= ny * pull;
    }
    if (target) { grab.x = lerp(grab.x, target.x, .2); grab.y = lerp(grab.y, target.y, .2); }
    for (let pass = 0; pass < 24; pass++) {
        if (target) { // pull the held spot of the card to the pointer, shared between its two ends
            const top = 1 - grab.at, share = 1 / (top ** 2 + grab.at ** 2);
            const ex = (grab.x - lerp(cardTop.x, cardBottom.x, grab.at)) * share, ey = (grab.y - lerp(cardTop.y, cardBottom.y, grab.at)) * share;
            cardTop.x += ex * top; cardTop.y += ey * top;
            cardBottom.x += ex * grab.at; cardBottom.y += ey * grab.at;
        }
        const strapPart = Math.max(STRAP, Math.hypot(cardTop.x, cardTop.y)) / STRAP_PARTS;
        for (let i = 1; i < chain.length; i++) {
            const a = chain[i - 1], b = chain[i], rigid = b === cardBottom;
            const length = rigid ? CARD : strapPart;
            const dx = b.x - a.x, dy = b.y - a.y, distance = Math.hypot(dx, dy) || 1;
            if (!rigid && distance <= length) continue; // the strap may go slack, the card may not
            const fix = (distance - length) / distance, aShare = i === 1 ? 0 : b === cardTop ? 1 : .5; // strap points follow the card, never drag it
            a.x += dx * fix * aShare; a.y += dy * fix * aShare;
            b.x -= dx * fix * (1 - aShare); b.y -= dy * fix * (1 - aShare);
        }
    }
};
// a spot on the strap, 0 (pin) to STRAP_PARTS (card), on a Catmull-Rom curve through the chain: position, direction, and
// how much of its width faces the viewer (1 flat, 0 edge-on, negative from behind). The pin never turns, so the twist
// builds up towards the card and stays in the strap while the back is showing
const strapAt = (at) => {
    const i = Math.min(STRAP_PARTS - 1, Math.floor(at)), k = at - i;
    const a = chain[Math.max(0, i - 1)], b = chain[i], c = chain[i + 1], d = chain[Math.min(STRAP_PARTS, i + 2)];
    const curve = (axis) => {
        const p = c[axis] - a[axis], q = 2 * a[axis] - 5 * b[axis] + 4 * c[axis] - d[axis], r = 3 * (b[axis] - c[axis]) + d[axis] - a[axis];
        return [b[axis] + k * (p + k * (q + k * r)) / 2, p + k * (2 * q + 3 * k * r)];
    };
    const [x, dx] = curve('x'), [y, dy] = curve('y'), length = Math.hypot(dx, dy) || 1;
    return { x, y, dx: dx / length, dy: dy / length, face: Math.cos(turn * (at / STRAP_PARTS) ** 1.3 * Math.PI / 180) };
};
const drawStrap = () => {
    const stretch = Math.max(1, Math.hypot(cardTop.x, cardTop.y) / STRAP), thin = stretch ** -.35; // like rubber: longer is thinner
    const spots = Array.from({ length: strapPieces.length + 1 }, (_, i) => strapAt(i / 6));
    const edge = (offset) => spots.map((s) => `${s.x + s.dy * offset * thin * s.face} ${s.y - s.dx * offset * thin * s.face}`);
    const left = edge(-20), right = edge(20);
    strapPieces.forEach((piece, i) => {
        piece.setAttribute('d', `M${left[i]}L${left[i + 1]}L${right[i + 1]}L${right[i]}Z`);
        const color = `hsl(75 8% ${(5 + 6 * Math.abs(spots[i].face)).toFixed(1)}%)`;
        piece.setAttribute('fill', color);
        piece.setAttribute('stroke', color); // closes the hairline gaps between pieces
    });
    strapEdges.forEach((path, i) => path.setAttribute('d', `M${(i ? right : left).join('L')}`));
    strapPrint.forEach((letter) => {
        const s = strapAt(letter.dataset.at / STRAP * STRAP_PARTS), width = Math.abs(s.face) * thin; // printed on both sides, so never mirrored
        letter.setAttribute('transform', `matrix(${s.dx * stretch} ${s.dy * stretch} ${-s.dy * width} ${s.dx * width} ${s.x} ${s.y})`);
    });
};
const moveLanyard = (time) => {
    if (!lanyardAwake) return false;
    let target = null;
    if (grab) {
        const pointer = lanyardPointer();
        target = { x: pointer.x - grab.dx, y: pointer.y - grab.dy }; // no limit: the strap stretches as far as the pointer goes
    }
    lanyardTime = Math.max(lanyardTime, time - 100); // after a pause, continue instead of catching up
    for (; lanyardTime < time; lanyardTime += STEP) stepLanyard(target);

    const angle = Math.atan2(cardTop.x - cardBottom.x, cardBottom.y - cardTop.y);
    lanyardCard.style.transform = `translate(${cardTop.x}px, ${cardTop.y - STRAP}px) rotate(${angle}rad)`;
    drawStrap();
    lanyardFlip.style.transform = `rotateY(${turn}deg)`;
    const tilt = turn - 180 * Math.round(turn / 180); // away from the side now showing, -90 to 90
    flipButton.style.transform = `rotateY(${tilt}deg)`; // one button for both sides
    lanyardFlip.style.setProperty('--tilt', (tilt / 90).toFixed(2)); // moves the shine and darkens the card
    lanyardAwake = !!grab || Math.abs(turnSpeed) > .5 || Math.abs(turn - turnTarget) > .1 || Math.abs(cardTop.y - STRAP) > 1 || chain.some((p) => Math.abs(p.x) > .3 || Math.hypot(p.x - p.px, p.y - p.py) > .02);
    return lanyardAwake;
};
const wakeLanyard = () => { lanyardAwake = true; wake(); };
const turnLanyard = (target, kick) => {
    turnSpeed += Math.sign(target - turnTarget) * kick;
    turnTarget = target;
    if (reduce) { turn = target; turnSpeed = 0; }
    wakeLanyard();
};
lanyardCard.addEventListener('pointerdown', (event) => {
    if (event.button || grab) return; // a second finger does not take over
    ptr.x = event.clientX; ptr.y = event.clientY; // a touch has not moved yet
    const { x, y } = lanyardPointer();
    const dx = cardBottom.x - cardTop.x, dy = cardBottom.y - cardTop.y;
    const at = Math.min(1, Math.max(0, ((x - cardTop.x) * dx + (y - cardTop.y) * dy) / CARD ** 2));
    const held = { x: cardTop.x + dx * at, y: cardTop.y + dy * at };
    grab = { id: event.pointerId, at, ...held, dx: x - held.x, dy: y - held.y, pressX: ptr.x, pressY: ptr.y };
    dragged = false;
    lanyardCard.setPointerCapture(event.pointerId);
    wakeLanyard();
});
lanyardCard.addEventListener('pointermove', (event) => {
    if (event.pointerId === grab?.id && Math.hypot(event.clientX - grab.pressX, event.clientY - grab.pressY) > 6) dragged = true;
});
lanyardCard.addEventListener('lostpointercapture', (event) => { if (event.pointerId === grab?.id) grab = null; }); // also fires after pointerup and pointercancel
// A click anywhere on the card turns it over, a drag does not. On the card, not the button: pointer capture sends the
// click here, and the button's keyboard click (detail 0) bubbles up.
lanyardCard.addEventListener('click', (event) => {
    if (dragged && event.detail) return;
    const flipped = lanyardCard.classList.toggle('flipped');
    const box = lanyardCard.getBoundingClientRect();
    const side = event.detail && event.clientX < box.left + box.width / 2 ? -1 : 1; // the pressed side swings away; turning back always unwinds the strap
    // clicked while it peeks: carry on from that turn instead of unwinding through the front
    turnLanyard(flipped ? (peeking ? turnTarget : 180 * side) : 0, TURN_KICK);
    peeking = false;
    flipButton.setAttribute('aria-pressed', flipped);
    lanyardCard.querySelectorAll('.lanyard-face').forEach((face, i) => { face.inert = flipped !== (i === 1); });
});
if (!reduce) {
    // falls in from the right the first time it comes into view
    new IntersectionObserver(async ([entry], observer) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        await curtainLifts;
        chain.forEach((p) => { p.px = p.x = p.y * Math.sin(1.2); p.py = p.y *= Math.cos(1.2); });
        lanyard.parentElement.getAnimations().forEach((fade) => { fade.currentTime = liftAt; }); // a late script must not make a visible card jump
        wakeLanyard();
    }, { threshold: .4 }).observe(lanyard);
    // now and then it turns over by itself and straight back, unless someone is using it
    const peek = () => {
        if (!motionPaused && !document.hidden && scrollY < innerHeight / 2 && !grab && !turnTarget && !lanyardCard.matches(':hover, :focus-within')) {
            peeking = true;
            turnLanyard(Math.random() < .5 ? -180 : 180, TURN_KICK * .4);
        }
        setTimeout(peek, 8000 + Math.random() * 12000);
    };
    setTimeout(peek, 6000 + Math.random() * 6000);
}

// "My Skills": two orbits crossing like an atom. Both turn the same way, half a step apart, so discs never meet where the
// orbits cross (opposite directions would make them pass through each other). Dragging spins it, a click brings a skill to the front.
const orbit = document.getElementById('orbit');
const orbitItems = [...orbit.querySelectorAll('.orbit-item')];
const orbitLines = orbit.querySelectorAll('ellipse');
const PER_ORBIT = Math.ceil(orbitItems.length / 2), ORBIT_STEP = 360 / PER_ORBIT;
let orbitAngle = 90, orbitSpin = 0, orbitGoal = null, orbitSpread = reduce ? 1 : 0, orbitTime = 0; // degrees, degrees per second
let orbitVisible = false, orbitWidth = 0, orbitHeight = 0, orbitFront = null, orbitDrag = null, orbitDragged = false;
// true only after a real mouse move: a disc that glides under a resting pointer, or stays :hover after a tap, is not chosen
let orbitHover = false;
const orbitChosen = () => orbitItems.find((item) => item.matches(orbitHover ? ':hover, :has(:focus-visible)' : ':has(:focus-visible)'));

const orbitOffset = (i) => (i % PER_ORBIT) * ORBIT_STEP + (i < PER_ORBIT ? 0 : ORBIT_STEP / 2);
const drawOrbit = () => {
    const disc = orbitItems[0].querySelector('.orbit-disc').offsetWidth;
    const tilt = (orbitWidth < 1000 ? 3 : 16) * Math.PI / 180; // steeper on a narrow screen makes the discs overlap
    // the largest ellipse that, once tilted, still fits the box; 42: half of the longest name, 32: the name under a disc
    const reachX = orbitWidth / 2 - Math.max(disc * .6, 42), reachY = orbitHeight / 2 - disc * .5 - 32;
    const cos2 = Math.cos(tilt) ** 2, sin2 = Math.sin(tilt) ** 2;
    const rx = Math.sqrt((reachX ** 2 * cos2 - reachY ** 2 * sin2) / (cos2 - sin2));
    const ry = Math.sqrt((reachY ** 2 * cos2 - reachX ** 2 * sin2) / (cos2 - sin2));
    orbitLines.forEach((line, i) => {
        line.setAttribute('rx', rx * orbitSpread);
        line.setAttribute('ry', ry * orbitSpread);
        line.setAttribute('transform', `translate(${orbitWidth / 2} ${orbitHeight / 2}) rotate(${(i ? -tilt : tilt) * 180 / Math.PI})`);
    });
    let front = null, nearest = -2;
    orbitItems.forEach((item, i) => {
        const angle = (orbitAngle + orbitOffset(i)) * Math.PI / 180, lean = i < PER_ORBIT ? tilt : -tilt;
        const x = rx * Math.cos(angle) * orbitSpread, y = ry * Math.sin(angle) * orbitSpread, depth = Math.sin(angle); // 1 front, -1 back
        item.style.transform = `translate(${x * Math.cos(lean) - y * Math.sin(lean)}px, ${x * Math.sin(lean) + y * Math.cos(lean)}px) scale(${.92 + .13 * depth})`;
        item.style.opacity = .75 + .25 * depth;
        item.style.zIndex = Math.round(20 + 9 * depth);
        if (depth > nearest) { nearest = depth; front = item; }
    });
    const shown = orbitChosen() ?? front;
    if (shown === orbitFront) return;
    orbitFront?.classList.remove('active');
    orbitFront = shown;
    shown.classList.add('active');
    const { name, type, use } = shown.querySelector('button').dataset;
    [['orbit-type', type], ['orbit-name', name], ['orbit-use', use]].forEach(([id, text]) => {
        const line = document.getElementById(id);
        line.textContent = text;
        if (!reduce) line.animate([{ opacity: 0, transform: 'translateY(10px)' }, {}], { duration: 450, easing: 'cubic-bezier(.16,1,.3,1)' });
    });
};
const moveOrbit = (time) => {
    if (!orbitVisible) return false;
    const seconds = Math.min(.05, (time - orbitTime) / 1000); // after a pause, continue instead of jumping
    orbitTime = time;
    orbitSpread = lerp(orbitSpread, 1, 1 - Math.exp(-3 * seconds));
    if (orbitGoal !== null) {
        orbitAngle = reduce ? orbitGoal : lerp(orbitAngle, orbitGoal, 1 - Math.exp(-6 * seconds));
        if (Math.abs(orbitGoal - orbitAngle) < .2) orbitGoal = null;
    } else if (!orbitDrag) {
        orbitSpin = lerp(orbitSpin, reduce || motionPaused || orbitChosen() ? 0 : 9, 1 - Math.exp(-2.5 * seconds));
        orbitAngle += orbitSpin * seconds;
    }
    drawOrbit();
    return !(reduce || motionPaused) || orbitSpread < .999 || !!orbitDrag || orbitGoal !== null || Math.abs(orbitSpin) > .1;
};
orbit.classList.add('orbit-ready');
new ResizeObserver(() => { orbitWidth = orbit.clientWidth; orbitHeight = orbit.clientHeight; drawOrbit(); }).observe(orbit);
new IntersectionObserver(([entry]) => { orbitVisible = entry.isIntersecting; if (orbitVisible) wake(); }).observe(orbit);
orbit.addEventListener('pointerdown', (event) => {
    if (event.button || orbitDrag) return;
    const box = orbit.getBoundingClientRect();
    const side = event.clientY < box.top + box.height / 2 ? 1 : -1; // the far side runs the other way, so the grabbed disc follows the pointer
    orbitDrag = { id: event.pointerId, side, startX: event.clientX, x: event.clientX, time: event.timeStamp };
    orbitDragged = false;
});
orbit.addEventListener('pointermove', (event) => {
    orbitHover = event.pointerType === 'mouse';
    if (event.pointerId !== orbitDrag?.id) return; // the page-wide pointermove already wakes the loop for the hovered name
    if (!orbitDragged) {
        if (Math.abs(event.clientX - orbitDrag.startX) < 6) return;
        orbitDragged = true;
        orbitGoal = null;
        orbit.setPointerCapture(event.pointerId); // only now, so a plain click still lands on the disc
    }
    const turned = orbitDrag.side * (event.clientX - orbitDrag.x) / (orbitWidth / 2) * 180 / Math.PI;
    orbitAngle += turned;
    orbitSpin = Math.max(-300, Math.min(300, lerp(orbitSpin, turned / Math.max(1, event.timeStamp - orbitDrag.time) * 1000, .4)));
    orbitDrag.x = event.clientX; orbitDrag.time = event.timeStamp;
    wake();
});
const endOrbitDrag = (event) => {
    if (event.pointerId !== orbitDrag?.id) return;
    if (reduce || event.timeStamp - orbitDrag.time > 100) orbitSpin = 0; // held still before letting go: no throw
    orbitDrag = null;
    wake();
};
addEventListener('pointerup', endOrbitDrag);
addEventListener('pointercancel', endOrbitDrag);
orbitItems.forEach((item, i) => {
    item.addEventListener('click', (event) => {
        if (orbitDragged && event.detail) return;
        const goal = 90 - orbitOffset(i);
        orbitHover = false;
        orbitGoal = goal + 360 * Math.round((orbitAngle - goal) / 360); // the short way round
        orbitSpin = 0;
        wake();
    });
    item.addEventListener('focusin', wake);
});

// "Jeda animasi" in the menu stops everything that moves by itself; dragging and clicking still work
const motionToggle = document.getElementById('motion-toggle');
if (reduce) motionToggle.remove(); // nothing moves by itself there
motionToggle.addEventListener('click', () => {
    motionPaused = !motionPaused;
    motionToggle.textContent = motionPaused ? 'Lanjutkan animasi' : 'Jeda animasi';
    pauseRibbon?.(motionPaused);
    menuToggle.focus({ preventScroll: true }); // the menu closes and takes the focused button with it
    wake();
});

// Menu: closes on a link, a click outside or Escape; while closed its links are inert, so Tab skips them
const menu = document.getElementById('menu');
const menuToggle = document.getElementById('menu-toggle');
const setMenu = (open) => {
    menu.classList.toggle('open', open);
    menuToggle.setAttribute('aria-expanded', open);
    document.getElementById('menu-panel').inert = !open;
};
menuToggle.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
document.addEventListener('click', (event) => { if (!menu.contains(event.target) || event.target.closest('.menu-link')) setMenu(false); });
addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !menu.classList.contains('open')) return;
    setMenu(false);
    menuToggle.focus();
});

// Message and comment form: sending takes a moment, so say so and block a second click. Back restores the page as it was left: undo it there
document.querySelectorAll('#contact form').forEach((form) => {
    const button = form.querySelector('button'), label = button.querySelector('span'), idle = label.textContent;
    const setSending = (sending) => {
        button.disabled = sending;
        label.textContent = sending ? 'Mengirim…' : idle;
    };
    form.addEventListener('submit', () => setSending(true));
    addEventListener('pageshow', (event) => { if (event.persisted) setSending(false); });
});

// Comment photo: cropped to a 96px square here, so a large phone photo uploads at once and its location data stays behind
const photoInput = document.getElementById('comment-photo');
const photoPreview = document.getElementById('comment-photo-preview');
const photoHint = document.getElementById('comment-photo-hint');
const photoHintText = photoHint.textContent;
photoInput.addEventListener('change', async () => {
    const [file] = photoInput.files;
    photoPreview.hidden = true;
    photoHint.textContent = photoHintText;
    if (!file) return;
    try {
        if (file.size > 5 * 1024 * 1024) throw new Error('too large');
        const bitmap = await createImageBitmap(file);
        const side = Math.min(bitmap.width, bitmap.height);
        const canvas = Object.assign(document.createElement('canvas'), { width: 96, height: 96 });
        canvas.getContext('2d').drawImage(bitmap, (bitmap.width - side) / 2, (bitmap.height - side) / 2, side, side, 0, 0, 96, 96);
        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/webp', .85)); // Safari makes a PNG of it
        const transfer = new DataTransfer();
        transfer.items.add(new File([blob], 'foto', { type: blob.type }));
        photoInput.files = transfer.files;
        photoPreview.src = canvas.toDataURL();
        photoPreview.hidden = false;
        photoHint.textContent = file.name;
    } catch {
        photoInput.value = '';
        photoHint.textContent = 'Foto tidak bisa dipakai. Coba JPG, PNG, atau WebP di bawah 5MB.';
    }
});
