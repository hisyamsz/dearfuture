import { sanitizeLetterHtml } from './html-sanitizer';
import { lockBundle } from './secret-phrase-lock';

export function letterComposer(config) {
    const themes = config.themes || [];
    const themeMap = Object.fromEntries(themes.map((item) => [item.id, item]));
    const initialBody = sanitizeLetterHtml(config.letterBody || '');
    const initialTitle = config.letterTitle || '';
    const initialMood = config.mood || '';
    const initialReflection = config.reflectionAnswer || '';
    const initialUseSecret = Boolean(config.useSecretPhrase);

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
        useSecretPhrase: initialUseSecret,
        secretPhrase: '',
        secretHint: config.secretHint || '',
        ackNoRecovery: false,
        secretError: '',
        locking: false,
        openTitle: initialTitle.length > 0,
        openPaper: true,
        openSnapshot: initialMood.length > 0 || initialReflection.length > 0,
        openSecret: initialUseSecret,
        charCount: 0,

        init() {
            if (this.$refs.editor && this.letterBody) {
                this.$refs.editor.innerHTML = this.letterBody;
                this.charCount = (this.$refs.editor.innerText || '').trim().length;
            }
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

        async handleSubmit(event) {
            this.syncEditor();
            this.secretError = '';

            if (!this.useSecretPhrase) {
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
                const locked = await lockBundle(
                    {
                        title: this.letterTitle,
                        body: this.letterBody,
                        mood: this.mood,
                        reflectionPrompt: this.currentPrompt(),
                        reflectionAnswer: this.reflectionAnswer,
                    },
                    this.secretPhrase
                );

                this.$refs.lockedBody.value = locked.sealedBody;
                this.$refs.lockedSalt.value = locked.salt;
                this.$refs.lockedIv.value = locked.iv;

                // Zero-knowledge guarantee: strip all plaintext content fields before HTTP submission
                this.letterTitle = '';
                this.letterBody = '';
                this.mood = '';
                this.reflectionAnswer = '';
                ['letter_title', 'letter_body', 'mood', 'reflection_prompt', 'reflection_answer'].forEach((fieldName) => {
                    const field = this.$refs.form.elements.namedItem(fieldName);
                    if (field && 'value' in field) {
                        field.value = '';
                    }
                });

                this.$refs.form.submit();
            } catch {
                this.locking = false;
                this.secretError = 'We could not lock your letter in this browser. Please try again.';
            }
        },
    };
}
