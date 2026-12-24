import { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import CoverflowGallery from './components/originkit/ui/coverflowgallery';

const smallScreen = matchMedia('(max-width: 639px)');

function ProjectGallery({ slides, reduce, onActiveChange, exposeSetter }) {
    const [active, setActive] = useState(0);
    const [small, setSmall] = useState(smallScreen.matches);

    useEffect(() => {
        exposeSetter(setActive);
        const update = () => setSmall(smallScreen.matches);
        smallScreen.addEventListener('change', update);
        return () => smallScreen.removeEventListener('change', update);
    }, [exposeSetter]);

    return (
        <CoverflowGallery
            slides={slides}
            activeIndex={active}
            onActiveChange={(index) => {
                setActive(index);
                onActiveChange(index);
            }}
            cardWidth={small ? 250 : 400}
            cardHeight={small ? 250 : 400}
            gap={small ? 4 : 8}
            showTitle={false}
            transition={{ duration: reduce ? 0 : 0.6, delay: 2.5, ease: [0.22, 1, 0.36, 1] }}
        />
    );
}

/**
 * Mounts the Originkit Coverflow Gallery in "Proyek" and makes it drive the page: the active card picks which
 * detail panel is shown and which 01/02/03 button is current; the buttons and a horizontal swipe move the gallery.
 * Without JS the host and buttons stay hidden and every panel shows as a plain list.
 */
export function mountProjectGallery(host, { reduce, dots, panels, list }) {
    const slides = JSON.parse(host.dataset.slides || '[]');
    const count = slides.length;
    let setActive = () => {};
    let current = 0;

    const show = (index) => {
        current = index;
        panels.forEach((panel, i) => {
            panel.hidden = i !== index;
            panel.classList.add('in'); // hidden panels never reached the reveal observer
        });
        dots.forEach((dot, i) => dot.setAttribute('aria-current', i === index ? 'true' : 'false'));
    };
    const go = (index) => setActive(((index % count) + count) % count);

    dots.forEach((dot, i) => dot.addEventListener('click', () => go(i)));
    let touchX = 0;
    let touchY = 0;
    host.addEventListener('touchstart', (event) => {
        touchX = event.touches[0].clientX;
        touchY = event.touches[0].clientY;
    }, { passive: true });
    host.addEventListener('touchend', (event) => {
        const dx = event.changedTouches[0].clientX - touchX;
        const dy = event.changedTouches[0].clientY - touchY;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) go(current + (dx < 0 ? 1 : -1));
    }, { passive: true });

    host.hidden = false;
    dots[0]?.parentElement.removeAttribute('hidden');
    list.setAttribute('aria-live', 'polite');
    show(0);
    const exposeSetter = (setter) => { setActive = setter; };
    createRoot(host).render(<ProjectGallery slides={slides} reduce={reduce} onActiveChange={show} exposeSetter={exposeSetter} />);
}
