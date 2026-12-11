import { sanitizeLetterHtml } from './html-sanitizer';
import { exportLetterAsImage } from './letter-image-exporter';
import { unlockBundleWithPhotos } from './secret-phrase-lock';

export function letterOpener(config) {
    const initialPhotos = Array.isArray(config.photos) ? config.photos : [];
    const lockedPhotos = Array.isArray(config.lockedPhotos) ? config.lockedPhotos : [];
    const themePalettes = Object.fromEntries(
        (config.themes || [])
            .filter((item) => item && item.id && item.exportPalette)
            .map((item) => [item.id, item.exportPalette])
    );

    return {
        state: config.state || 'ready',
        paperTheme: config.theme || 'classic-ivory',
        role: config.role || 'self',
        breaking: false,
        opened: false,
        needsPhrase: config.state === 'secret_phrase',
        phraseInput: '',
        phraseError: '',
        photoLoadError: '',
        unlocking: false,
        confirmDelete: false,
        deleted: false,
        countdownText: '',
        targetIso: config.deliverAtIso || null,
        lockedBundle: config.lockedBundle || null,
        lockedPhotos,
        photos: initialPhotos,
        decryptedLetter: null,
        decryptedPhotos: [],
        activePhotoIndex: 0,
        lightboxOpen: false,
        lightboxIndex: 0,
        exportMenuOpen: false,
        exportingImage: false,
        exportError: '',
        exportSource: config.exportSource || null,
        senderIdentity: config.senderIdentity || null,
        countdownTimer: null,

        init() {
            if (this.state === 'countdown' && this.targetIso) {
                this.updateCountdown();
                this.countdownTimer = setInterval(() => this.updateCountdown(), 1000);
            }
        },

        destroy() {
            if (this.countdownTimer) {
                clearInterval(this.countdownTimer);
                this.countdownTimer = null;
            }
            this.decryptedPhotos.forEach((photo) => {
                if (photo.isObjectUrl && photo.url) {
                    URL.revokeObjectURL(photo.url);
                }
            });
        },

        activePhotos() {
            return this.decryptedPhotos.length > 0 ? this.decryptedPhotos : this.photos;
        },

        stackedCardStyle(index, total) {
            if (total <= 1) {
                return 'z-index: 30; transform: translate(0px, 0px) rotate(-1.2deg) scale(1); opacity: 1;';
            }

            const position = (index - this.activePhotoIndex + total) % total;
            if (position === 0) {
                return 'z-index: 30; transform: translate(0px, 0px) rotate(-1.2deg) scale(1); opacity: 1;';
            }
            if (position === 1) {
                return 'z-index: 20; transform: translate(22px, 12px) rotate(4.2deg) scale(0.96); opacity: 0.96;';
            }

            return 'z-index: 10; transform: translate(-20px, 18px) rotate(-4.8deg) scale(0.92); opacity: 0.92;';
        },

        selectStackedPhoto(index) {
            if (index === this.activePhotoIndex) {
                this.openPhotoLightbox(index);
                return;
            }
            this.activePhotoIndex = index;
        },

        stepStackedPhoto(delta) {
            const total = this.activePhotos().length;
            if (total <= 1) {
                return;
            }
            this.activePhotoIndex = (this.activePhotoIndex + delta + total) % total;
        },

        openPhotoLightbox(index) {
            const total = this.activePhotos().length;
            if (total === 0) {
                return;
            }
            this.lightboxIndex = Math.max(0, Math.min(index, total - 1));
            this.lightboxOpen = true;
        },

        closePhotoLightbox() {
            this.lightboxOpen = false;
        },

        stepLightbox(delta) {
            const total = this.activePhotos().length;
            if (total <= 1) {
                return;
            }
            this.lightboxIndex = (this.lightboxIndex + delta + total) % total;
            this.activePhotoIndex = this.lightboxIndex;
        },

        currentLightboxPhoto() {
            return this.activePhotos()[this.lightboxIndex] || null;
        },

        updateCountdown() {
            if (!this.targetIso) {
                return;
            }
            const diff = Math.max(0, new Date(this.targetIso).getTime() - Date.now());
            const totalDays = Math.floor(diff / 86400000);
            const years = Math.floor(totalDays / 365);
            const remainingDays = totalDays % 365;
            const hours = Math.floor((diff % 86400000) / 3600000);
            const minutes = Math.floor((diff % 3600000) / 60000);
            this.countdownText = `${years} years, ${remainingDays} days, ${hours} hours, ${minutes} minutes`;
        },

        breakSeal() {
            if (this.breaking) {
                return;
            }

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            this.breaking = true;

            setTimeout(() => {
                if (this.needsPhrase) {
                    this.state = 'unlock_prompt';
                } else {
                    this.opened = true;
                    this.state = 'opened';
                }
                this.breaking = false;
            }, reducedMotion ? 10 : 680);
        },

        async unlockRealLetter(phrase) {
            this.unlocking = true;
            try {
                const result = await unlockBundleWithPhotos(
                    this.lockedBundle.sealedBody,
                    this.lockedBundle.salt,
                    this.lockedBundle.iv,
                    this.lockedPhotos,
                    phrase
                );
                this.decryptedLetter = {
                    ...result.letter,
                    body: sanitizeLetterHtml(result.letter.body || ''),
                };
                this.decryptedPhotos = result.photos;
                this.activePhotoIndex = 0;
                this.photoLoadError = result.photoLoadFailed
                    ? 'Your letter opened, but one or more photos could not be loaded right now.'
                    : '';
                this.opened = true;
                this.state = 'opened';
            } catch {
                this.phraseError = 'That phrase did not unlock this letter. Check your hint and try again.';
            } finally {
                this.unlocking = false;
            }
        },

        async unlockWithPhrase() {
            this.phraseError = '';
            this.photoLoadError = '';
            const phrase = this.phraseInput.trim();

            if (!phrase) {
                this.phraseError = 'That phrase did not unlock this letter. Check your hint and try again.';
                return;
            }

            if (this.lockedBundle) {
                await this.unlockRealLetter(phrase);
                return;
            }

            if (phrase.toLowerCase() === 'cedar rain') {
                this.opened = true;
                this.state = 'opened';
                return;
            }

            this.phraseError = 'That phrase did not unlock this letter. Check your hint and try again.';
        },

        buildExportPayload() {
            const palette = themePalettes[this.paperTheme] || themePalettes['classic-ivory'];

            if (this.decryptedLetter) {
                return {
                    theme: this.paperTheme,
                    palette,
                    title: this.decryptedLetter.title || 'A sealed letter',
                    meta: 'Unlocked privately in your browser',
                    bodyHtml: this.decryptedLetter.body || '',
                    mood: this.decryptedLetter.mood || '',
                    prompt: this.decryptedLetter.reflectionPrompt || '',
                    answer: this.decryptedLetter.reflectionAnswer || '',
                    photos: this.activePhotos(),
                    senderIdentity: this.senderIdentity,
                };
            }

            if (!this.exportSource) {
                return null;
            }

            return {
                ...this.exportSource,
                theme: this.paperTheme,
                palette,
                photos: this.activePhotos(),
                senderIdentity: this.senderIdentity,
            };
        },

        async downloadLetterImage(format) {
            this.exportMenuOpen = false;
            this.exportError = '';
            const payload = this.buildExportPayload();
            if (!payload) {
                this.exportError = 'We could not prepare your letter image right now.';
                return;
            }

            this.exportingImage = true;
            try {
                await exportLetterAsImage(payload, format);
            } catch {
                this.exportError = 'We could not save the image right now. Please try again.';
            } finally {
                this.exportingImage = false;
            }
        },
    };
}
