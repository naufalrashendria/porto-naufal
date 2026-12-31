import { createRoot } from 'react-dom/client';
import CobaltSprite from './components/originkit/ui/cobalt-sprite';

/**
 * Mounts the Originkit Cobalt Sprite in the hero: a creature in a glass capsule that looks at the mouse, is happy about
 * a click and gets dizzy from four quick ones. The component stops drawing off screen by itself. Returns a function that
 * freezes (true) or resumes (false) it.
 */
export function mountHeroSprite(host, startPaused) {
    const root = createRoot(host);
    const render = (paused) => root.render(
        <CobaltSprite
            scale={125} // fills its box, with room to bob
            spriteColor="#00a386" // the site's mint; without this line it is cobalt blue
            reach={5}
            lean={0} // leaning towards the mouse would tilt the ring
            // maxTurn: turned further, one eye disappears behind the edge. roll and seamAngle: face and ring upright, both are tilted by default
            advanced={{ maxTurn: 24, roll: 0, seamAngle: 90 }}
            follow={paused ? 'off' : 'page'}
            blink={paused ? 0 : 10}
            float={paused ? 0 : 15}
        />,
    );
    render(startPaused);
    return render;
}
