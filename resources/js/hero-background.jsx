import { createRoot } from 'react-dom/client';
import GlimmerVale from './components/originkit/ui/glimmer-vale';

/**
 * Mounts the Originkit Glimmer Vale behind the hero, the first time the hero is near the screen. It stays mounted
 * after that: the component stops drawing off screen, and building it again would freeze the page for a moment.
 * Returns a function that freezes (true) or resumes (false) the scene.
 */
export function mountHeroBackground(host, startPaused) {
    let root = null;
    let paused = startPaused;
    const render = () => root?.render(
        <GlimmerVale
            background="#0c0d11"
            speed={paused ? 0 : 50}
            density={40} // lighter to draw than the default 60
            advanced={{ grain: 0 }} // barely visible, but blended over the whole hero every frame
            style={{ minWidth: 0, minHeight: 0 }}
        />,
    );
    new IntersectionObserver(([entry], observer) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        root = createRoot(host);
        render();
    }, { rootMargin: '25% 0px' }).observe(host);
    // the scene shifts with the mouse, but the text and card lie over it: pass on what happens anywhere in the hero
    const passOn = (type) => (event) => {
        if (event.pointerType === 'touch') return;
        const box = host.getBoundingClientRect();
        host.querySelector('canvas')?.dispatchEvent(Object.defineProperties(new PointerEvent(type, { bubbles: true }), {
            offsetX: { value: event.clientX - box.left },
            offsetY: { value: event.clientY - box.top },
        }));
    };
    const hero = host.parentElement;
    hero.addEventListener('pointermove', passOn('pointermove'), { passive: true });
    hero.addEventListener('pointerdown', passOn('pointerdown'), { passive: true });
    hero.addEventListener('pointerleave', passOn('pointerout')); // React makes its onPointerLeave from pointerout
    // React listens on the host, so the copies bubble up to there and no further, or they would be passed on again
    ['pointermove', 'pointerdown', 'pointerout'].forEach((type) => host.addEventListener(type, (event) => event.stopPropagation()));
    return (value) => { paused = value; render(); };
}
