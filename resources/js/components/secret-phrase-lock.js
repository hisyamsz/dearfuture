// PBKDF2 runs at 600,000 SHA-256 iterations to raise offline guessing cost on
// browser-locked secret phrase letters without slowing down everyday sealing.
const PBKDF2_ITERATIONS = 600000;
const SALT_BYTE_LENGTH = 16;
const IV_BYTE_LENGTH = 12;
const ALLOWED_IMAGE_MIMES = new Set(['image/jpeg', 'image/png', 'image/webp']);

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

function inferPhotoMime(file) {
    if (file?.type && ALLOWED_IMAGE_MIMES.has(file.type.toLowerCase())) {
        return file.type.toLowerCase();
    }

    const name = String(file?.name || '').toLowerCase();
    if (name.endsWith('.png')) {
        return 'image/png';
    }
    if (name.endsWith('.webp')) {
        return 'image/webp';
    }

    return 'image/jpeg';
}

async function deriveAesKey(secretPhrase, salt, usage) {
    const baseKey = await crypto.subtle.importKey(
        'raw',
        new TextEncoder().encode(secretPhrase),
        'PBKDF2',
        false,
        ['deriveKey']
    );

    return crypto.subtle.deriveKey(
        { name: 'PBKDF2', salt, iterations: PBKDF2_ITERATIONS, hash: 'SHA-256' },
        baseKey,
        { name: 'AES-GCM', length: 256 },
        false,
        [usage]
    );
}

async function decryptJsonBundle(sealedBase64, saltBase64, ivBase64, secretPhrase) {
    const key = await deriveAesKey(secretPhrase, base64ToBytes(saltBase64), 'decrypt');
    const plainBuffer = await crypto.subtle.decrypt(
        { name: 'AES-GCM', iv: base64ToBytes(ivBase64) },
        key,
        base64ToBytes(sealedBase64)
    );

    return {
        key,
        data: JSON.parse(new TextDecoder().decode(plainBuffer)),
    };
}

async function encryptSinglePhoto(entry, index, key) {
    const fileBytes = await entry.file.arrayBuffer();
    const photoIv = crypto.getRandomValues(new Uint8Array(IV_BYTE_LENGTH));
    const cipherBuffer = await crypto.subtle.encrypt({ name: 'AES-GCM', iv: photoIv }, key, fileBytes);

    return {
        file: new File([cipherBuffer], `sealed-photo-${index + 1}.bin`, { type: 'application/octet-stream' }),
        iv: bytesToBase64(photoIv),
    };
}

async function decryptSinglePhoto(entry, meta, key) {
    const response = await fetch(entry.url, { credentials: 'same-origin' });
    if (!response.ok) {
        throw new Error('Could not fetch sealed photo.');
    }

    const plainPhotoBuffer = await crypto.subtle.decrypt(
        { name: 'AES-GCM', iv: base64ToBytes(entry.iv) },
        key,
        await response.arrayBuffer()
    );

    const rawMime = typeof meta?.mimeType === 'string' ? meta.mimeType.toLowerCase() : '';
    const mimeType = ALLOWED_IMAGE_MIMES.has(rawMime) ? rawMime : 'image/jpeg';
    const objectUrl = URL.createObjectURL(new Blob([plainPhotoBuffer], { type: mimeType }));

    return {
        url: objectUrl,
        caption: typeof meta?.caption === 'string' ? meta.caption : '',
        isObjectUrl: true,
    };
}

export async function lockBundle(bundle, secretPhrase) {
    const result = await lockBundleWithPhotos(bundle, [], secretPhrase);

    return { sealedBody: result.sealedBody, salt: result.salt, iv: result.iv };
}

export async function lockBundleWithPhotos(bundle, photoEntries, secretPhrase) {
    const salt = crypto.getRandomValues(new Uint8Array(SALT_BYTE_LENGTH));
    const iv = crypto.getRandomValues(new Uint8Array(IV_BYTE_LENGTH));
    const key = await deriveAesKey(secretPhrase, salt, 'encrypt');
    const safeEntries = Array.isArray(photoEntries) ? photoEntries : [];

    const payloadBundle = {
        ...bundle,
        photoMeta: safeEntries.map((entry) => ({
            caption: (entry.caption || '').trim(),
            mimeType: inferPhotoMime(entry.file),
        })),
    };

    const plainBytes = new TextEncoder().encode(JSON.stringify(payloadBundle));
    const sealedBuffer = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, key, plainBytes);
    const lockedPhotos = await Promise.all(
        safeEntries.map((entry, index) => encryptSinglePhoto(entry, index, key))
    );

    return {
        sealedBody: bytesToBase64(sealedBuffer),
        salt: bytesToBase64(salt),
        iv: bytesToBase64(iv),
        lockedPhotos,
    };
}

export async function unlockBundle(sealedBase64, saltBase64, ivBase64, secretPhrase) {
    const { data } = await decryptJsonBundle(sealedBase64, saltBase64, ivBase64, secretPhrase);

    return data;
}

export async function unlockBundleWithPhotos(
    sealedBase64,
    saltBase64,
    ivBase64,
    lockedPhotos,
    secretPhrase
) {
    const { key, data } = await decryptJsonBundle(sealedBase64, saltBase64, ivBase64, secretPhrase);
    const photoMeta = Array.isArray(data.photoMeta) ? data.photoMeta : [];
    const safeLocked = Array.isArray(lockedPhotos) ? lockedPhotos : [];
    const decryptedPhotos = [];

    try {
        for (let index = 0; index < safeLocked.length; index += 1) {
            decryptedPhotos.push(await decryptSinglePhoto(safeLocked[index], photoMeta[index], key));
        }

        return { letter: data, photos: decryptedPhotos, photoLoadFailed: false };
    } catch {
        decryptedPhotos.forEach((photo) => URL.revokeObjectURL(photo.url));

        return { letter: data, photos: [], photoLoadFailed: true };
    }
}

export const DearFutureLock = {
    lockBundle,
    lockBundleWithPhotos,
    unlockBundle,
    unlockBundleWithPhotos,
};
