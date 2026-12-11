import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Gentle pointer-responsive ink drift on the flagship suminagashi plate
document.addEventListener('DOMContentLoaded', () => {
    const stage = document.querySelector('[data-ink-stage]');
    const inkPlate = document.querySelector('[data-ink-plate]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (stage && inkPlate && !reducedMotion) {
        let rafId = null;
        let targetX = 0;
        let targetY = 0;

        stage.addEventListener('pointermove', (e) => {
            const rect = stage.getBoundingClientRect();
            const relX = (e.clientX - rect.left) / rect.width - 0.5;
            const relY = (e.clientY - rect.top) / rect.height - 0.5;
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
});

// Client-side secret-phrase lock helper (Web Crypto PBKDF2 + AES-GCM, 600,000 iterations)
window.DearFutureLock = {
    async lockBundle(payloadObj, secretPhrase) {
        const enc = new TextEncoder();
        const salt = crypto.getRandomValues(new Uint8Array(16));
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const baseKey = await crypto.subtle.importKey(
            'raw',
            enc.encode(secretPhrase),
            'PBKDF2',
            false,
            ['deriveKey']
        );
        const key = await crypto.subtle.deriveKey(
            { name: 'PBKDF2', salt, iterations: 600000, hash: 'SHA-256' },
            baseKey,
            { name: 'AES-GCM', length: 256 },
            false,
            ['encrypt']
        );
        const plain = enc.encode(JSON.stringify(payloadObj));
        const cipherBuf = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, key, plain);
        const toB64 = (bytes) => btoa(String.fromCharCode(...new Uint8Array(bytes)));
        return {
            sealedBody: toB64(cipherBuf),
            salt: toB64(salt),
            iv: toB64(iv),
        };
    },
    async unlockBundle(sealedB64, saltB64, ivB64, secretPhrase) {
        const enc = new TextEncoder();
        const fromB64 = (str) => Uint8Array.from(atob(str), (c) => c.charCodeAt(0));
        const salt = fromB64(saltB64);
        const iv = fromB64(ivB64);
        const cipher = fromB64(sealedB64);
        const baseKey = await crypto.subtle.importKey(
            'raw',
            enc.encode(secretPhrase),
            'PBKDF2',
            false,
            ['deriveKey']
        );
        const key = await crypto.subtle.deriveKey(
            { name: 'PBKDF2', salt, iterations: 600000, hash: 'SHA-256' },
            baseKey,
            { name: 'AES-GCM', length: 256 },
            false,
            ['decrypt']
        );
        const plainBuf = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, key, cipher);
        return JSON.parse(new TextDecoder().decode(plainBuf));
    },
};

Alpine.start();
