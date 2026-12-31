import { flushSync } from 'react-dom';
import { createRoot } from 'react-dom/client';
import GlyphBurst from './components/originkit/ui/glyph-burst';

/**
 * Mounts the Originkit Glyph Burst over the whole page as the mouse cursor. The component listens on its own
 * canvas, but here that canvas lets clicks through to the page, so it never sees the mouse itself: pass every
 * pointermove and pointerdown to the returned function. It is never told the pointer left, because it would then
 * play its demo and move the cursor by itself; the page hides it instead (.js-cursor in app.js).
 */
export function mountGlyphCursor(host) {
    // flushSync: the component is listening before the first event is passed on
    flushSync(() => createRoot(host).render(
        <GlyphBurst
            color="#14e0b8"
            burstCount={12}
            burstReach={12}
            advanced={{ pink: '#14e0b8', cyan: '#8fe3d2', white: '#eff6f4', accentShare: 0, cursorScale: 50 }} // site colours; 0: only these colours
            style={{ minWidth: 0, minHeight: 0, height: '100%', background: 'transparent' }}
        />,
    ));
    const canvas = host.querySelector('canvas');
    const pass = ({ type, clientX, clientY }) => canvas.dispatchEvent(Object.defineProperties(new PointerEvent(type), {
        offsetX: { value: clientX }, // the canvas starts at the window's top left corner
        offsetY: { value: clientY },
    }));
    pass({ type: 'pointermove', clientX: -9999, clientY: -9999 }); // parked far outside: without a mouse it would play its demo, unseen
    return pass;
}
