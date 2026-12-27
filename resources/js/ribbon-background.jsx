import { createRoot } from 'react-dom/client';
import RibbonGlow from './components/originkit/ui/ribbon-glow';

/**
 * Mounts the Originkit Ribbon Glow behind the hero. The component renders every frame for as long as it is
 * mounted, so it is mounted only while the hero is on screen, and its WebGL context is released on the way out
 * (otherwise repeated scrolling would pile up contexts until the browser drops the oldest).
 * Returns a function that freezes (true) or resumes (false) the ribbon.
 */
export function mountRibbonGlow(host, startPaused) {
    let root = null;
    let paused = startPaused;
    const render = () => root?.render(
        <RibbonGlow
            background="#0e0f0c"
            color1="#c9ec22"
            color2="#1fa7b8"
            speed={paused ? 0 : 50}
            style={{ minWidth: 0, minHeight: 0, background: 'transparent' }} // the CSS glow shows until the first frame
        />,
    );
    new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting && !root) {
            root = createRoot(host);
            render();
        } else if (!entry.isIntersecting && root) {
            host.querySelector('canvas')?.getContext('webgl2')?.getExtension('WEBGL_lose_context')?.loseContext();
            root.unmount();
            root = null;
        }
    }, { rootMargin: '25% 0px' }).observe(host); // margin: hovering at the hero's edge must not remount (shader recompile) over and over
    return (value) => { paused = value; render(); };
}
