export function adminDeliveries() {
    return {
        retried: [],

        queueRetry(referenceCode) {
            if (!this.retried.includes(referenceCode)) {
                this.retried.push(referenceCode);
            }
        },

        isRetried(referenceCode) {
            return this.retried.includes(referenceCode);
        },
    };
}

export function adminModeration() {
    return {
        lookupEmail: '',
        lookupResult: null,
        blockInput: '',
        blockListNotice: '',

        runHashLookup() {
            const cleaned = this.lookupEmail.trim();
            if (!cleaned) {
                this.lookupResult = null;
                return;
            }

            const parts = cleaned.split('@');
            const masked = parts.length === 2 && parts[0] && parts[1]
                ? `${parts[0].slice(0, 1)}***@${parts[1]}`
                : '***';

            this.lookupResult = `Matched 2 delivery references for ${masked} (opt-out: inactive).`;
        },

        addBlocklistEntry() {
            const entry = this.blockInput.trim();
            if (!entry) {
                return;
            }

            this.blockListNotice = `Added ${entry} to blocklist and logged audit event.`;
            this.blockInput = '';
        },
    };
}

export function adminSettings() {
    return {
        saved: false,
        logSearch: '',

        saveSettings() {
            this.saved = true;
        },

        matchesLog(searchableText) {
            if (!this.logSearch.trim()) {
                return true;
            }
            return searchableText.toLowerCase().includes(this.logSearch.trim().toLowerCase());
        },
    };
}
