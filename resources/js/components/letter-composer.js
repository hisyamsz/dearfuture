import { sanitizeLetterHtml } from './html-sanitizer';
import { lockBundleWithPhotos } from './secret-phrase-lock';

const ALLOWED_PHOTO_TYPES = new Set(['image/jpeg', 'image/png', 'image/webp']);
const ALLOWED_PHOTO_EXT = /\.(jpe?g|png|webp)$/i;

export function letterComposer(config) {
    const themes = config.themes || [];
    const themeMap = Object.fromEntries(themes.map((item) => [item.id, item]));
    const initialBody = sanitizeLetterHtml(config.letterBody || '');
    const initialTitle = config.letterTitle || '';
    const initialMood = config.mood || '';
    const initialReflection = config.reflectionAnswer || '';
    const initialUseSecret = Boolean(config.useSecretPhrase);
    const maxPhotos = Number(config.photoMaxCount) || 3;
    const maxTotalBytes = Number(config.photoMaxTotalBytes) || (10 * 1024 * 1024);
    let nextPhotoId = 1;

    return {
        recipientMode: config.recipientMode || 'myself',
        senderEmail: config.senderEmail || '',
        senderName: config.senderName || '',
        recipientEmail: config.recipientEmail || '',
        recipientName: config.recipientName || '',
        letterTitle: initialTitle,
        letterBody: initialBody,
        sanitizedPreviewHtml: initialBody,
        paperTheme: config.paperTheme || 'classic-ivory',
        themes,
        scheduleMode: config.scheduleMode || 'exact',
        deliverDate: config.deliverDate || '',
        surpriseWindow: config.surpriseWindow || 'Between 6 and 12 months from today',
        deliveryHour: config.deliveryHour || '08:00',
        timezone: config.timezone || Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC',
        mood: initialMood,
        prompts: config.prompts || [],
        promptIndex: 0,
        reflectionAnswer: initialReflection,
        photos: [],
        photoError: '',
        maxPhotos,
        maxTotalBytes,
        lockedPhotoIvs: [],
        useSecretPhrase: initialUseSecret,
        secretPhrase: '',
        secretHint: config.secretHint || '',
        ackNoRecovery: false,
        secretError: '',
        locking: false,
        openTitle: initialTitle.length > 0,
        openPaper: true,
        openSnapshot: initialMood.length > 0 || initialReflection.length > 0,
        openPhotos: false,
        openSecret: initialUseSecret,
        charCount: 0,

        init() {
            if (this.$refs.editor && this.letterBody) {
                this.$refs.editor.innerHTML = this.letterBody;
                this.charCount = (this.$refs.editor.innerText || '').trim().length;
            }
        },

        destroy() {
            this.photos.forEach((item) => {
                if (item.previewUrl) {
                    URL.revokeObjectURL(item.previewUrl);
                }
            });
        },

        currentThemeLabel() {
            return themeMap[this.paperTheme]?.label || 'Classic Ivory';
        },

        currentPrompt() {
            return this.prompts[this.promptIndex] || '';
        },

        nextPrompt() {
            if (!this.prompts.length) {
                return;
            }
            this.promptIndex = (this.promptIndex + 1) % this.prompts.length;
        },

        applyPreset(months) {
            this.scheduleMode = 'exact';
            const target = new Date();
            target.setMonth(target.getMonth() + months);
            this.deliverDate = target.toISOString().slice(0, 10);
        },

        formatCmd(command) {
            if (this.$refs.editor) {
                this.$refs.editor.focus();
            }
            document.execCommand(command, false, null);
            this.syncEditor();
        },

        formatQuote() {
            if (this.$refs.editor) {
                this.$refs.editor.focus();
            }
            document.execCommand('formatBlock', false, 'blockquote');
            this.syncEditor();
        },

        syncEditor() {
            const editor = this.$refs.editor;
            if (!editor) {
                return;
            }
            const cleanHtml = sanitizeLetterHtml(editor.innerHTML);
            this.letterBody = cleanHtml;
            this.sanitizedPreviewHtml = cleanHtml;
            this.charCount = (editor.innerText || '').trim().length;
        },

        totalPhotoBytes() {
            return this.photos.reduce((sum, item) => sum + (item.size || 0), 0);
        },

        formatBytes(bytes) {
            if (bytes >= 1024 * 1024) {
                return `${(bytes / (1024 * 1024)).toFixed(2).replace(/\.00$/, '')} MB`;
            }
            if (bytes >= 1024) {
                return `${Math.round(bytes / 1024)} KB`;
            }
            return `${bytes} B`;
        },

        photoSummaryLabel() {
            if (this.photos.length === 0) {
                return `Optional · Up to ${this.maxPhotos} photos, ${this.formatBytes(this.maxTotalBytes)} total`;
            }
            const noun = this.photos.length === 1 ? 'photo' : 'photos';
            return `${this.photos.length} ${noun} · ${this.formatBytes(this.totalPhotoBytes())}`;
        },

        previewPhotos() {
            return this.photos.map((item) => ({ url: item.previewUrl, caption: item.caption || '' }));
        },

        async tryAppendPhotoFile(file, runningTotal) {
            if (this.photos.length >= this.maxPhotos) {
                return { error: `You can add up to ${this.maxPhotos} photos per letter.`, addedBytes: 0 };
            }

            const validType = ALLOWED_PHOTO_TYPES.has(file.type) || ALLOWED_PHOTO_EXT.test(file.name);
            if (!validType) {
                return { error: 'Please choose JPG, PNG, or WebP photos only.', addedBytes: 0 };
            }

            if (runningTotal + file.size > this.maxTotalBytes) {
                return { error: `Your photos together must be ${this.formatBytes(this.maxTotalBytes)} or smaller.`, addedBytes: 0 };
            }

            // Snapshot bytes into memory on selection so OS/cloud sync or mobile temp URIs
            // cannot trigger ERR_UPLOAD_FILE_CHANGED when the user submits minutes later.
            let snapshot = file;
            try {
                const bytes = await file.arrayBuffer();
                snapshot = new File([bytes], file.name, {
                    type: file.type,
                    lastModified: file.lastModified,
                });
            } catch {
                return { error: 'One of your photos could not be read. Please choose it again.', addedBytes: 0 };
            }

            this.photos.push({
                id: nextPhotoId++,
                file: snapshot,
                name: snapshot.name,
                size: snapshot.size,
                caption: '',
                previewUrl: URL.createObjectURL(snapshot),
            });

            return { error: null, addedBytes: snapshot.size };
        },

        async addPhotos(event) {
            this.photoError = '';
            const incoming = Array.from(event?.target?.files || []);
            if (event?.target) {
                event.target.value = '';
            }
            if (incoming.length === 0) {
                return;
            }

            let runningTotal = this.totalPhotoBytes();
            for (const file of incoming) {
                const outcome = await this.tryAppendPhotoFile(file, runningTotal);
                runningTotal += outcome.addedBytes;
                if (outcome.error && !this.photoError) {
                    this.photoError = outcome.error;
                }
            }

            this.syncStandardPhotoInput();
        },

        removePhoto(index) {
            this.photoError = '';
            const [removed] = this.photos.splice(index, 1);
            if (removed?.previewUrl) {
                URL.revokeObjectURL(removed.previewUrl);
            }
            this.syncStandardPhotoInput();
        },

        movePhoto(index, direction) {
            const target = index + direction;
            if (target < 0 || target >= this.photos.length) {
                return;
            }
            const updated = [...this.photos];
            const [moved] = updated.splice(index, 1);
            updated.splice(target, 0, moved);
            this.photos = updated;
            this.syncStandardPhotoInput();
        },

        syncFileInput(input, files) {
            if (!input) {
                return;
            }
            if (typeof DataTransfer === 'undefined') {
                if (files.length === 0) {
                    input.value = '';
                }
                return;
            }
            const dt = new DataTransfer();
            files.forEach((file) => dt.items.add(file));
            input.files = dt.files;
        },

        syncStandardPhotoInput() {
            this.syncFileInput(this.$refs.photoInput, this.photos.map((item) => item.file));
        },

        previewDateLabel() {
            if (this.scheduleMode === 'surprise') {
                return this.surpriseWindow;
            }
            if (!this.deliverDate) {
                return 'Future arrival date';
            }
            const parsed = new Date(`${this.deliverDate}T00:00:00`);
            if (Number.isNaN(parsed.getTime())) {
                return 'Future arrival date';
            }
            return `Opens ${parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}`;
        },

        recipientPreviewLabel() {
            if (this.recipientMode === 'someone_else') {
                return `For ${this.recipientName.trim() || 'someone special'}`;
            }
            return 'For your future self';
        },

        validatePhotosBeforeSubmit() {
            if (this.photos.length > this.maxPhotos) {
                this.openPhotos = true;
                this.photoError = `You can add up to ${this.maxPhotos} photos per letter.`;
                return false;
            }
            if (this.totalPhotoBytes() > this.maxTotalBytes) {
                this.openPhotos = true;
                this.photoError = `Your photos together must be ${this.formatBytes(this.maxTotalBytes)} or smaller.`;
                return false;
            }
            return true;
        },

        applyLockedSubmission(locked) {
            this.$refs.lockedBody.value = locked.sealedBody;
            this.$refs.lockedSalt.value = locked.salt;
            this.$refs.lockedIv.value = locked.iv;
            this.syncFileInput(this.$refs.lockedPhotosInput, locked.lockedPhotos.map((entry) => entry.file));
            this.lockedPhotoIvs = locked.lockedPhotos.map((entry) => entry.iv);
        },

        scrubPlaintextFields() {
            // Zero-knowledge guarantee: strip all plaintext content, photos, and captions before HTTP submission
            this.syncFileInput(this.$refs.photoInput, []);
            this.letterTitle = '';
            this.letterBody = '';
            this.mood = '';
            this.reflectionAnswer = '';
            this.photos.forEach((item) => {
                item.caption = '';
            });
            ['letter_title', 'letter_body', 'mood', 'reflection_prompt', 'reflection_answer'].forEach((name) => {
                const field = this.$refs.form.elements.namedItem(name);
                if (field && 'value' in field) {
                    field.value = '';
                }
            });
            this.$refs.form.querySelectorAll('input[name="photo_captions[]"]').forEach((el) => {
                el.value = '';
            });
        },

        async handleSubmit(event) {
            this.syncEditor();
            this.secretError = '';
            this.photoError = '';

            if (!this.validatePhotosBeforeSubmit()) {
                event.preventDefault();
                return;
            }

            if (!this.useSecretPhrase) {
                this.syncStandardPhotoInput();
                this.syncFileInput(this.$refs.lockedPhotosInput, []);
                this.lockedPhotoIvs = [];
                return;
            }

            event.preventDefault();
            if (!this.secretPhrase.trim() || !this.ackNoRecovery) {
                this.openSecret = true;
                this.secretError = 'Please enter your secret phrase and confirm that nobody can recover it if lost.';
                return;
            }

            this.locking = true;
            try {
                const locked = await lockBundleWithPhotos(
                    {
                        title: this.letterTitle,
                        body: this.letterBody,
                        mood: this.mood,
                        reflectionPrompt: this.currentPrompt(),
                        reflectionAnswer: this.reflectionAnswer,
                    },
                    this.photos,
                    this.secretPhrase
                );
                this.applyLockedSubmission(locked);
                this.scrubPlaintextFields();
                await this.$nextTick();
                this.$refs.form.submit();
            } catch {
                this.locking = false;
                this.secretError = 'We could not lock your letter in this browser. Please try again.';
            }
        },
    };
}
