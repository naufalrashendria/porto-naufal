import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
let motionPaused = false; // the visitor's "Jeda animasi" in the menu
let pauseSprite = null;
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

const ptr = { x: -100, y: -100 };

// Originkit Cobalt Sprite (React) in the hero, loaded on demand so React stays out of the main bundle. Reduced motion: a still picture
whenIdle(() => import('./hero-sprite.jsx')
    .then(({ mountHeroSprite }) => { pauseSprite = mountHeroSprite(document.getElementById('hero-sprite'), reduce || motionPaused); })
    .catch(() => {}), 1500); // decoration only: the hero is complete without it

addEventListener('pointermove', (event) => {
    ptr.x = event.clientX;
    ptr.y = event.clientY;
    wake();
}, { passive: true });
// A lifted finger or a mouse leaving the window must not leave its position behind
const releasePointer = () => { ptr.x = ptr.y = -100; wake(); };
addEventListener('pointerup', (event) => { if (event.pointerType !== 'mouse') releasePointer(); }, { passive: true });
addEventListener('pointercancel', releasePointer, { passive: true });
document.documentElement.addEventListener('mouseleave', releasePointer);

let running = false, movedAt = 0;
const wake = () => { if (!running) { running = true; requestAnimationFrame(frame); } };
const frame = (time) => {
    lenis?.raf(time);
    if (time - movedAt < 10) return requestAnimationFrame(frame); // 120 Hz screens: every other frame is enough here
    movedAt = time;
    const previewBusy = movePreview();
    const lanyardBusy = moveLanyard(time);
    const orbitBusy = moveOrbit(time);
    const reelBusy = moveReel(time);
    running = previewBusy || lanyardBusy || orbitBusy || reelBusy || !!lenis?.isScrolling;
    if (running) requestAnimationFrame(frame);
};
['scroll', 'wheel', 'touchmove', 'keydown'].forEach((event) => addEventListener(event, wake, { passive: true }));
wake();

// Cursor: Originkit Glyph Burst (React), loaded on demand so React stays out of the main bundle. The system cursor is hidden (.js-cursor) only
// while this one follows the mouse, so it stays when the chunk fails to load
if (!reduce && !coarsePointer) {
    whenIdle(() => import('./glyph-cursor.jsx').then(({ mountGlyphCursor }) => {
        const passToCursor = mountGlyphCursor(document.getElementById('cursor'));
        ['pointermove', 'pointerdown'].forEach((type) => addEventListener(type, (event) => {
            if (event.pointerType === 'touch') return;
            passToCursor(event);
            document.documentElement.classList.add('js-cursor');
        }, { passive: true }));
        document.documentElement.addEventListener('mouseleave', () => document.documentElement.classList.remove('js-cursor'));
    }).catch(() => {}), 1500);
}

// Hero name: letters rise like a wave under the mouse, the closer the higher, see #hero-name in app.css
const heroName = document.getElementById('hero-name');
if (!reduce && !coarsePointer) {
    const hero = document.getElementById('top'), letters = heroName.querySelectorAll('.letter');
    hero.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') return;
        const boxes = [...letters].map((letter) => letter.getBoundingClientRect()); // all reads before the writes
        letters.forEach((letter, i) => {
            const { left, top, width, height } = boxes[i];
            const near = Math.max(0, 1 - Math.hypot(event.clientX - left - width / 2, event.clientY - top - height / 2) / (height * 1.5));
            letter.style.setProperty('--near', (near * near * (3 - 2 * near)).toFixed(2));
        });
    }, { passive: true });
    hero.addEventListener('pointerleave', () => letters.forEach((letter) => letter.style.setProperty('--near', 0)));
}

// A click on a letter of the name scrambles that letter for a moment. Clicks on it meanwhile are ignored
if (!reduce) {
    heroName.addEventListener('click', (event) => {
        const letter = event.target.closest('.letter:not(.scrambling)');
        if (!letter) return;
        const text = letter.textContent, end = performance.now() + 600;
        const glyphs = text === 'I' ? '1!/' : 'ABCEFHKLNPRSTUVXYZ023456789#&'; // only narrow ones fit an I
        letter.style.width = `${letter.getBoundingClientRect().width}px`; // the other glyphs are wider or narrower: the line must not shift
        letter.classList.add('scrambling');
        const step = () => {
            if (performance.now() < end) {
                letter.textContent = glyphs[Math.floor(Math.random() * glyphs.length)];
                setTimeout(step, 55);
                return;
            }
            letter.textContent = text;
            letter.style.width = '';
            letter.classList.remove('scrambling');
        };
        step();
    });
}

// "Tentang": the night photo shows in a circle around the mouse or finger, see .about-night in app.css
const aboutPhoto = document.querySelector('.about-photo'), aboutNight = aboutPhoto.querySelector('.about-night');
['pointermove', 'pointerdown'].forEach((type) => aboutPhoto.addEventListener(type, (event) => {
    const { left, top } = aboutNight.getBoundingClientRect();
    aboutNight.style.setProperty('--mx', `${event.clientX - left}px`);
    aboutNight.style.setProperty('--my', `${event.clientY - top}px`);
    aboutNight.classList.add('on');
}, { passive: true }));
aboutPhoto.addEventListener('pointerleave', () => aboutNight.classList.remove('on')); // also when a finger lifts

// "Proyek": hovering a cover turns the pointer into a round "Lihat". A click, tap or Enter opens the detail dialog;
// without JS the card is a plain link.
const detail = document.getElementById('project-detail');
const preview = document.getElementById('project-preview');
const previewRing = preview.querySelector('.preview-ring');
const pr = { x: 0, y: 0 };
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
    image.style.background = `color-mix(in oklab, ${card.dataset.color} 35%, #0d1413)`;
    document.getElementById('detail-title').textContent = text('h3');
    document.getElementById('detail-meta').textContent = card.dataset.meta;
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
document.querySelectorAll('[data-project]').forEach((card) => {
    card.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return; // still a normal link for a new tab
        event.preventDefault();
        if (reelDragged && event.detail) return; // the end of a drag
        if (card.parentElement === reelFront) openDetail(card);
        else showProject(card.parentElement);
    });
    card.addEventListener('focus', () => { if (card.matches(':focus-visible')) showProject(card.parentElement); });
    if (reduce || coarsePointer) return;
    const cover = card.querySelector('[data-cover]');
    cover.addEventListener('pointerenter', (event) => {
        if (event.pointerType !== 'mouse' || reelDrag || card.parentElement !== reelFront) return;
        if (!previewing) { pr.x = event.clientX; pr.y = event.clientY; }
        previewing = true;
        document.documentElement.classList.add('previewing');
        wake();
    });
    cover.addEventListener('pointerleave', hidePreview);
});
const movePreview = () => {
    if (!previewing) return false;
    pr.x = lerp(pr.x, ptr.x, .22); pr.y = lerp(pr.y, ptr.y, .22);
    previewRing.style.translate = `${pr.x}px ${pr.y}px`;
    return true;
};

// "Proyek" carousel: an endless ring of cards. reelAt is the card in front (a fraction while moving), reelGoal where it is heading;
// both keep counting past the last card, so the ring always turns the short way
const reel = document.getElementById('works-reel'), reelNav = document.getElementById('reel-nav');
const reelItems = [...reel.children];
const mod = (value, size) => ((value % size) + size) % size;
let reelAt = 0, reelGoal = 0, reelTime = 0, reelFront = null, reelDrag = null, reelDragged = false;
const fromFront = (i, at) => mod(i - at + reelItems.length / 2, reelItems.length) - reelItems.length / 2; // -1: one to the left
const drawReel = () => {
    reelItems.forEach((item, i) => {
        const offset = fromFront(i, reelAt), away = Math.abs(offset), side = Math.max(-1, Math.min(1, offset));
        item.style.transform = `translateX(${side * 60}%) translateZ(${-Math.min(away, 2) * 190}px) rotateY(${-side * 42}deg)`;
        item.style.opacity = Math.max(0, Math.min(1, 2.4 - away * 1.5)); // the neighbours at .9, the far side of the ring hidden
        item.style.zIndex = Math.round(10 - away * 4);
        item.style.pointerEvents = away > 1.4 ? 'none' : '';
        item.querySelector('.work-text').style.opacity = Math.max(0, 1 - away * 2.5);
    });
    const front = mod(Math.round(reelAt), reelItems.length);
    if (reelItems[front] === reelFront) return;
    reelFront = reelItems[front];
    const [spoken, shown] = reelNav.querySelectorAll('span');
    spoken.textContent = `${reelFront.querySelector('h3').textContent}, proyek ${front + 1} dari ${reelItems.length}`;
    shown.textContent = `${front + 1} / ${reelItems.length}`;
};
const moveReel = (time) => {
    const seconds = Math.min(.05, (time - reelTime) / 1000); // after a pause, continue instead of jumping
    reelTime = time;
    if (reelDrag || reelAt === reelGoal) return false;
    reelAt = reduce || Math.abs(reelGoal - reelAt) < .001 ? reelGoal : lerp(reelAt, reelGoal, 1 - Math.exp(-7 * seconds));
    drawReel();
    return reelAt !== reelGoal;
};
const turnReel = (goal) => { reelGoal = goal; hidePreview(); wake(); };
const showProject = (item) => turnReel(Math.round(reelGoal + fromFront(reelItems.indexOf(item), reelGoal)));
reel.classList.add('reel-ready');
reelNav.hidden = false;
drawReel();
reelNav.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (button) turnReel(reelGoal + Number(button.dataset.step));
});
reel.addEventListener('pointerdown', (event) => {
    if (event.button || reelDrag) return;
    reelDrag = { id: event.pointerId, startX: event.clientX, startAt: reelAt, x: event.clientX, time: event.timeStamp, speed: 0 };
    reelDragged = false;
});
reel.addEventListener('pointermove', (event) => {
    if (event.pointerId !== reelDrag?.id) return;
    const moved = event.clientX - reelDrag.startX;
    if (!reelDragged) {
        if (Math.abs(moved) < 6) return;
        reelDragged = true;
        hidePreview();
        reel.setPointerCapture(event.pointerId); // only now, so a plain click still lands on the card
    }
    reelDrag.speed = lerp(reelDrag.speed, (event.clientX - reelDrag.x) / Math.max(1, event.timeStamp - reelDrag.time), .4); // px per ms
    reelDrag.x = event.clientX; reelDrag.time = event.timeStamp;
    reelAt = reelDrag.startAt - moved / (reelItems[0].offsetWidth * .6);
    drawReel();
});
const endReelDrag = (event) => {
    if (event.pointerId !== reelDrag?.id) return;
    const { speed, time } = reelDrag;
    reelDrag = null;
    // a flick goes on to the next card, a slow drag settles on the nearest
    if (reelDragged) reelGoal = event.timeStamp - time < 100 && Math.abs(speed) > .3 ? (speed < 0 ? Math.ceil(reelAt) : Math.floor(reelAt)) : Math.round(reelAt);
    wake();
};
addEventListener('pointerup', endReelDrag);
addEventListener('pointercancel', endReelDrag);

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
const lanyardFlip = lanyard.querySelector('.lanyard-flip'), lanyardFaces = lanyard.querySelectorAll('.lanyard-face'), flipButton = lanyard.querySelector('button');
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
let grab = null, dragged = false, lanyardAwake = false, lanyardVisible = false, lanyardTime = 0;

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
        const color = `hsl(165 8% ${(5 + 6 * Math.abs(spots[i].face)).toFixed(1)}%)`;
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
    if (!lanyardAwake || !lanyardVisible) return false;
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
    lanyardFaces[Math.abs(Math.round(turn / 180)) % 2].style.setProperty('--tilt', (tilt / 90).toFixed(2)); // moves the shine and darkens the side now showing
    lanyardAwake = !!grab || Math.abs(turnSpeed) > .5 || Math.abs(turn - turnTarget) > .1 || Math.abs(cardTop.y - STRAP) > 1 || chain.some((p) => Math.abs(p.x) > .3 || Math.hypot(p.x - p.px, p.y - p.py) > .02);
    return lanyardAwake;
};
// the hero or the card: pulled down, the card hangs out of the hero, and before its fall it waits outside the screen
const lanyardSeen = new Set();
const lanyardObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => lanyardSeen[entry.isIntersecting ? 'add' : 'delete'](entry.target));
    lanyardVisible = lanyardSeen.size > 0;
    if (lanyardVisible) wake();
});
[document.getElementById('top'), lanyardCard].forEach((el) => lanyardObserver.observe(el));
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
    lanyardFaces.forEach((face, i) => { face.inert = flipped !== (i === 1); });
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
let orbitVisible = false, orbitWidth = 0, orbitHeight = 0, orbitDisc = 0, orbitLinesAt = '', orbitFront = null, orbitDrag = null, orbitDragged = false;
// true only after a real mouse move: a disc that glides under a resting pointer, or stays :hover after a tap, is not chosen
let orbitHover = false;
const orbitChosen = () => orbitItems.find((item) => item.matches(orbitHover ? ':hover, :has(:focus-visible)' : ':has(:focus-visible)'));

const orbitOffset = (i) => (i % PER_ORBIT) * ORBIT_STEP + (i < PER_ORBIT ? 0 : ORBIT_STEP / 2);
const drawOrbit = () => {
    const tilt = (orbitWidth < 1000 ? 3 : 16) * Math.PI / 180; // steeper on a narrow screen makes the discs overlap
    // the largest ellipse that, once tilted, still fits the box; 42: half of the longest name, 32: the name under a disc
    const reachX = orbitWidth / 2 - Math.max(orbitDisc * .6, 42), reachY = orbitHeight / 2 - orbitDisc * .5 - 32;
    const cos2 = Math.cos(tilt) ** 2, sin2 = Math.sin(tilt) ** 2;
    const rx = Math.sqrt((reachX ** 2 * cos2 - reachY ** 2 * sin2) / (cos2 - sin2));
    const ry = Math.sqrt((reachY ** 2 * cos2 - reachX ** 2 * sin2) / (cos2 - sin2));
    const linesAt = `${orbitWidth} ${orbitHeight} ${orbitDisc} ${orbitSpread}`;
    if (linesAt !== orbitLinesAt) { // the lines stand still once spread out: do not repaint them on every frame
        orbitLinesAt = linesAt;
        orbitLines.forEach((line, i) => {
            line.setAttribute('rx', rx * orbitSpread);
            line.setAttribute('ry', ry * orbitSpread);
            line.setAttribute('transform', `translate(${orbitWidth / 2} ${orbitHeight / 2}) rotate(${(i ? -tilt : tilt) * 180 / Math.PI})`);
        });
    }
    let front = null, nearest = -2;
    orbitItems.forEach((item, i) => {
        const angle = (orbitAngle + orbitOffset(i)) * Math.PI / 180, lean = i < PER_ORBIT ? tilt : -tilt;
        const x = rx * Math.cos(angle) * orbitSpread, y = ry * Math.sin(angle) * orbitSpread, depth = Math.sin(angle); // 1 front, -1 back
        item.style.transform = `translate(${x * Math.cos(lean) - y * Math.sin(lean)}px, ${x * Math.sin(lean) + y * Math.cos(lean)}px) scale(${.92 + .13 * depth})`;
        item.style.opacity = .8 + .2 * depth;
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
    orbitSpread = orbitSpread > .999 ? 1 : lerp(orbitSpread, 1, 1 - Math.exp(-3 * seconds));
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
new ResizeObserver(() => { orbitWidth = orbit.clientWidth; orbitHeight = orbit.clientHeight; orbitDisc = orbit.querySelector('.orbit-disc').offsetWidth; drawOrbit(); }).observe(orbit);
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
    pauseSprite?.(motionPaused);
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
