import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const coarsePointer = matchMedia('(pointer: coarse)').matches;
const lerp = (a, b, k) => a + (b - a) * k;
// heavy one-off setup waits for a quiet main thread (Safari has no requestIdleCallback)
const whenIdle = (callback, timeout) => (window.requestIdleCallback
    ? requestIdleCallback(callback, { timeout })
    : setTimeout(callback, 300));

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
        .then(({ mountRibbonGlow }) => mountRibbonGlow(ribbonHost))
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
    running = particlesMoving || cursorBusy || previewBusy || lanyardBusy || !!lenis?.isScrolling;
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


// "Proyek": hovering a cover shows a panel that trails the pointer while a ring counts down, then the detail dialog
// opens. A click, tap or Enter opens it right away; without JS the card is a plain link.
const detail = document.getElementById('project-detail');
const preview = document.getElementById('project-preview');
const previewPanel = preview.querySelector('.preview-panel');
const previewRing = preview.querySelector('.preview-ring');
const previewCount = document.getElementById('preview-count');
const previewSeconds = 3;
const pp = { x: 0, y: 0 }, pr = { x: 0, y: 0 };
let countdown = null;
let detailClosedAt = -Infinity;
const hidePreview = () => {
    countdown?.cancel();
    countdown = null;
    document.documentElement.classList.remove('previewing');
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
    detail.showModal();
    detail.scrollTop = 0;
};
detail.addEventListener('close', () => { detailClosedAt = performance.now(); lenis?.start(); });
detail.addEventListener('click', (event) => { if (event.target === detail) detail.close(); }); // the backdrop
document.querySelectorAll('[data-project]').forEach((card, index) => {
    card.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return; // still a normal link for a new tab
        event.preventDefault();
        openDetail(card);
    });
    if (reduce || coarsePointer) return;
    const cover = card.querySelector('[data-cover]');
    cover.addEventListener('pointerenter', (event) => {
        // closing the dialog over a cover counts as entering it: don't start over and reopen
        if (event.pointerType !== 'mouse' || performance.now() - detailClosedAt < 400) return;
        const root = document.documentElement;
        if (!root.classList.contains('previewing')) { pp.x = pr.x = event.clientX; pp.y = pr.y = event.clientY; }
        root.classList.add('previewing');
        preview.style.setProperty('--index', index);
        countdown = document.getElementById('preview-arc').animate([{ strokeDashoffset: 1 }, { strokeDashoffset: 0 }], previewSeconds * 1000);
        countdown.onfinish = () => openDetail(card);
        wake();
    });
    cover.addEventListener('pointerleave', hidePreview);
});
const movePreview = () => {
    if (!countdown) return false;
    pp.x = lerp(pp.x, ptr.x, .1); pp.y = lerp(pp.y, ptr.y, .1);
    pr.x = lerp(pr.x, ptr.x, .22); pr.y = lerp(pr.y, ptr.y, .22);
    previewPanel.style.translate = `${pp.x}px ${pp.y}px`;
    previewRing.style.translate = `${pr.x}px ${pr.y}px`;
    previewCount.textContent = Math.max(1, Math.ceil(previewSeconds - (countdown.currentTime ?? 0) / 1000));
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
// under a pull and bounces back. Reduced motion skips the opening push; dragging still works there.
const STRAP = 190, CARD = 444, STRAP_PARTS = 5, STEP = 1000 / 240; // more steps per second = everything faster
const GRAVITY = .17, SPRING = .006, SPRING_DAMPING = .018, MAX_HOP = 7.5, MAX_SWING = 16; // per step
const STRAP_SLACK = STRAP - 2 * GRAVITY / SPRING; // unloaded length: the card's weight stretches it to exactly STRAP
const lanyard = document.getElementById('lanyard');
const lanyardCard = lanyard.querySelector('.lanyard-card');
const lanyardFlip = lanyard.querySelector('.lanyard-flip'), flipButton = lanyard.querySelector('button');
const strapBand = lanyard.querySelector('.strap-band'), strapStitches = lanyard.querySelectorAll('.strap-stitch');
const strapLetters = lanyard.querySelectorAll('.lanyard-strap text');
const chain = Array.from({ length: STRAP_PARTS + 1 }, (_, i) => STRAP / STRAP_PARTS * i).concat(STRAP + CARD)
    .map((y) => ({ x: 0, y, px: 0, py: y }));
const cardTop = chain.at(-2), cardBottom = chain.at(-1);
// degrees turned at each strap point, the last one is the card: it springs to turnTarget and the strap follows it upwards
const twist = Array(STRAP_PARTS + 1).fill(0);
let turnTarget = 0, turnSpeed = 0;
let grab = null, dragged = false, lanyardAwake = false, lanyardTime = 0;

// the pointer from the strap's pin, in the card's own pixels: CSS scales #lanyard to the screen
const lanyardPointer = () => {
    const box = lanyard.getBoundingClientRect(), scale = box.width / lanyard.offsetWidth;
    return { x: (ptr.x - box.left) / scale - lanyard.offsetWidth / 2, y: (ptr.y - box.top) / scale };
};
const stepLanyard = (target) => {
    turnSpeed = (turnSpeed + (turnTarget - twist[STRAP_PARTS]) * .003) * .915;
    twist[STRAP_PARTS] += turnSpeed;
    for (let i = STRAP_PARTS - 1; i >= 0; i--) twist[i] = lerp(twist[i], twist[i + 1], .14);
    chain.slice(1).forEach((p) => {
        // capped, so a release from far away bounces instead of flying off the screen
        const vx = Math.min(MAX_SWING, Math.max(-MAX_SWING, (p.x - p.px) * .99)), vy = Math.max(-MAX_HOP, (p.y - p.py) * .99);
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
// how much of its width faces the viewer (1 flat, 0 edge-on, negative from behind)
const strapAt = (at) => {
    const i = Math.min(STRAP_PARTS - 1, Math.floor(at)), k = at - i;
    const a = chain[Math.max(0, i - 1)], b = chain[i], c = chain[i + 1], d = chain[Math.min(STRAP_PARTS, i + 2)];
    const curve = (axis) => {
        const p = c[axis] - a[axis], q = 2 * a[axis] - 5 * b[axis] + 4 * c[axis] - d[axis], r = 3 * (b[axis] - c[axis]) + d[axis] - a[axis];
        return [b[axis] + k * (p + k * (q + k * r)) / 2, p + k * (2 * q + 3 * k * r)];
    };
    const [x, dx] = curve('x'), [y, dy] = curve('y'), length = Math.hypot(dx, dy) || 1;
    return { x, y, dx: dx / length, dy: dy / length, face: Math.cos(lerp(twist[i], twist[i + 1], k) * Math.PI / 180) };
};
const drawStrap = () => {
    const stretch = Math.max(1, Math.hypot(cardTop.x, cardTop.y) / STRAP), thin = 1 / Math.sqrt(stretch); // like rubber: longer is thinner
    const spots = Array.from({ length: STRAP_PARTS * 5 + 1 }, (_, i) => strapAt(i / 5));
    const edge = (offset) => spots.map((s) => `${s.x + s.dy * offset * thin * s.face} ${s.y - s.dx * offset * thin * s.face}`);
    strapBand.setAttribute('d', `M${edge(-18).join('L')}L${edge(18).reverse().join('L')}Z`);
    strapStitches.forEach((path, i) => path.setAttribute('d', `M${edge(i ? 15 : -15).join('L')}`));
    strapLetters.forEach((letter) => {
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
    const turned = twist[STRAP_PARTS];
    lanyardFlip.style.transform = `rotateY(${turned}deg)`;
    flipButton.style.transform = `rotateY(${turned > 90 ? turned - 180 : turned}deg)`; // one button for both sides
    lanyardAwake = !!grab || Math.abs(turnSpeed) > .01 || Math.abs(twist[0] - turnTarget) > .1 || Math.abs(cardTop.y - STRAP) > 1 || chain.some((p) => Math.abs(p.x) > .3 || Math.hypot(p.x - p.px, p.y - p.py) > .02);
    return lanyardAwake;
};
const wakeLanyard = () => { lanyardAwake = true; wake(); };
lanyardCard.addEventListener('pointerdown', (event) => {
    if (event.button || grab) return; // a second finger does not take over
    ptr.x = event.clientX; ptr.y = event.clientY; // a touch has not moved yet
    const { x, y } = lanyardPointer();
    const dx = cardBottom.x - cardTop.x, dy = cardBottom.y - cardTop.y;
    const at = Math.min(1, Math.max(0, ((x - cardTop.x) * dx + (y - cardTop.y) * dy) / CARD ** 2));
    const held = { x: cardTop.x + dx * at, y: cardTop.y + dy * at };
    grab = { at, ...held, dx: x - held.x, dy: y - held.y, pressX: ptr.x, pressY: ptr.y };
    dragged = false;
    lanyardCard.setPointerCapture(event.pointerId);
    wakeLanyard();
});
lanyardCard.addEventListener('pointermove', (event) => {
    if (grab && Math.hypot(event.clientX - grab.pressX, event.clientY - grab.pressY) > 6) dragged = true;
});
lanyardCard.addEventListener('lostpointercapture', () => { grab = null; }); // also fires after pointerup and pointercancel
// A click anywhere on the card turns it over, a drag does not. On the card, not the button: pointer capture sends the
// click here, and the button's keyboard click (detail 0) bubbles up.
lanyardCard.addEventListener('click', (event) => {
    if (dragged && event.detail) return;
    const flipped = lanyardCard.classList.toggle('flipped');
    turnTarget = flipped ? 180 : 0;
    if (reduce) twist.fill(turnTarget);
    wakeLanyard();
    flipButton.setAttribute('aria-pressed', flipped);
    lanyardCard.querySelectorAll('.lanyard-face').forEach((face, i) => { face.inert = flipped !== (i === 1); });
});
if (!reduce) {
    // a push the first time it comes into view
    new IntersectionObserver(([entry], observer) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        chain.slice(1).forEach((p) => { p.px -= p.y / 110; });
        wakeLanyard();
    }, { threshold: .4 }).observe(lanyard);
}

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
