// PBKDF2 runs at 600,000 SHA-256 iterations to raise offline guessing cost on
// browser-locked secret phrase letters without slowing down everyday sealing.
const PBKDF2_ITERATIONS = 600000;
const SALT_BYTE_LENGTH = 16;
const IV_BYTE_LENGTH = 12;

function bytesToBase64(bufferOrBytes) {
    const bytes = bufferOrBytes instanceof Uint8Array
        ? bufferOrBytes
        : new Uint8Array(bufferOrBytes);
    const chunkSize = 8192;
    const chunks = [];

    for (let offset = 0; offset < bytes.length; offset += chunkSize) {
        chunks.push(String.fromCharCode(...bytes.subarray(offset, offset + chunkSize)));
    }

    return btoa(chunks.join(''));
}

function base64ToBytes(encoded) {
    return Uint8Array.from(atob(encoded), (char) => char.charCodeAt(0));
}

async function deriveAesKey(secretPhrase, salt, usage) {
    const encoder = new TextEncoder();
    const baseKey = await crypto.subtle.importKey(
        'raw',
        encoder.encode(secretPhrase),
        'PBKDF2',
        false,
        ['deriveKey']
    );

    return crypto.subtle.deriveKey(
        {
            name: 'PBKDF2',
            salt,
            iterations: PBKDF2_ITERATIONS,
            hash: 'SHA-256',
        },
        baseKey,
        { name: 'AES-GCM', length: 256 },
        false,
        [usage]
    );
}

export async function lockBundle(bundle, secretPhrase) {
    const encoder = new TextEncoder();
    const salt = crypto.getRandomValues(new Uint8Array(SALT_BYTE_LENGTH));
    const iv = crypto.getRandomValues(new Uint8Array(IV_BYTE_LENGTH));
    const key = await deriveAesKey(secretPhrase, salt, 'encrypt');
    const plainBytes = encoder.encode(JSON.stringify(bundle));
    const sealedBuffer = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, key, plainBytes);

    return {
        sealedBody: bytesToBase64(sealedBuffer),
        salt: bytesToBase64(salt),
        iv: bytesToBase64(iv),
    };
}

export async function unlockBundle(sealedBase64, saltBase64, ivBase64, secretPhrase) {
    const salt = base64ToBytes(saltBase64);
    const iv = base64ToBytes(ivBase64);
    const sealedBytes = base64ToBytes(sealedBase64);
    const key = await deriveAesKey(secretPhrase, salt, 'decrypt');
    const plainBuffer = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, key, sealedBytes);

    return JSON.parse(new TextDecoder().decode(plainBuffer));
}

export const DearFutureLock = {
    lockBundle,
    unlockBundle,
};
