import { sanitizeLetterHtml } from './html-sanitizer';
import { unlockBundle } from './secret-phrase-lock';

export function letterOpener(config) {
    return {
        state: config.state || 'ready',
        paperTheme: config.theme || 'classic-ivory',
        role: config.role || 'self',
        breaking: false,
        opened: false,
        needsPhrase: config.state === 'secret_phrase',
        phraseInput: '',
        phraseError: '',
        unlocking: false,
        confirmDelete: false,
        deleted: false,
        countdownText: '',
        targetIso: config.deliverAtIso || null,
        lockedBundle: config.lockedBundle || null,
        decryptedLetter: null,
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
            const durationMs = reducedMotion ? 10 : 680;
            this.breaking = true;

            setTimeout(() => {
                if (this.needsPhrase) {
                    this.state = 'unlock_prompt';
                } else {
                    this.opened = true;
                    this.state = 'opened';
                }
                this.breaking = false;
            }, durationMs);
        },

        async unlockWithPhrase() {
            this.phraseError = '';
            const phrase = this.phraseInput.trim();

            if (!phrase) {
                this.phraseError = 'That phrase did not unlock this letter. Check your hint and try again.';
                return;
            }

            if (this.lockedBundle) {
                this.unlocking = true;
                try {
                    const unlocked = await unlockBundle(
                        this.lockedBundle.sealedBody,
                        this.lockedBundle.salt,
                        this.lockedBundle.iv,
                        phrase
                    );
                    this.decryptedLetter = {
                        ...unlocked,
                        body: sanitizeLetterHtml(unlocked.body || ''),
                    };
                    this.opened = true;
                    this.state = 'opened';
                } catch {
                    this.phraseError = 'That phrase did not unlock this letter. Check your hint and try again.';
                } finally {
                    this.unlocking = false;
                }
                return;
            }

            if (phrase.toLowerCase() === 'cedar rain') {
                this.opened = true;
                this.state = 'opened';
                return;
            }

            this.phraseError = 'That phrase did not unlock this letter. Check your hint and try again.';
        },
    };
}
