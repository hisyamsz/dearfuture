/**
 * Gentle pointer-responsive ink drift on the flagship suminagashi plate.
 * Collapses cleanly under prefers-reduced-motion.
 */
export function initSuminagashiDrift() {
    const stage = document.querySelector('[data-ink-stage]');
    const inkPlate = document.querySelector('[data-ink-plate]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!stage || !inkPlate || reducedMotion) {
        return;
    }

    let rafId = null;
    let targetX = 0;
    let targetY = 0;

    stage.addEventListener('pointermove', (event) => {
        const rect = stage.getBoundingClientRect();
        const relX = (event.clientX - rect.left) / rect.width - 0.5;
        const relY = (event.clientY - rect.top) / rect.height - 0.5;
        targetX = relX * -10;
        targetY = relY * -6;

        if (!rafId) {
            rafId = requestAnimationFrame(() => {
                inkPlate.style.transform = `translate3d(${targetX.toFixed(1)}px, ${targetY.toFixed(1)}px, 0) scale(1.015)`;
                rafId = null;
            });
        }
    });

    stage.addEventListener('pointerleave', () => {
        inkPlate.style.transform = 'translate3d(0, 0, 0) scale(1)';
    });
}
