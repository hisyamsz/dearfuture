<x-ui.collapsible-panel
    title="Add a secret phrase"
    subtitle="Optional extra private lock"
    open-expr="openSecret"
    action-closed="Set up"
    action-open="Hide"
>
    <div class="space-y-4">
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" x-model="useSecretPhrase" class="mt-1 accent-[#081838]">
            <span class="text-sm text-[#142238] leading-relaxed">
                Lock this letter with a secret phrase on my device before sending. DearFuture never sees or saves your phrase.
            </span>
        </label>

        <div x-show="useSecretPhrase" x-cloak class="space-y-4 pt-1">
            <div>
                <label for="secret_phrase" class="block text-sm text-[#142238] mb-1.5">Your secret phrase</label>
                <x-ui.input
                    id="secret_phrase"
                    type="password"
                    surface="nested"
                    x-model="secretPhrase"
                    placeholder="A phrase only you (or your recipient) will remember"
                />
            </div>

            <div>
                <label for="secret_phrase_hint" class="block text-sm text-[#142238] mb-1.5">
                    Hint <span class="text-[#767676]">(optional)</span>
                </label>
                <x-ui.input
                    id="secret_phrase_hint"
                    name="secret_phrase_hint"
                    type="text"
                    surface="nested"
                    x-model="secretHint"
                    placeholder="e.g. The street we lived on in 2026"
                />
            </div>

            <label class="flex items-start gap-3 p-3.5 rounded-md bg-[#FBF4E9] border border-[#DFC9A6] cursor-pointer">
                <input type="checkbox" x-model="ackNoRecovery" class="mt-1 accent-[#8B292B]">
                <span class="text-xs text-[#543F24] leading-relaxed">
                    I understand that nobody, including DearFuture, can recover or reset a lost secret phrase.
                </span>
            </label>

            <x-ui.alert x-show="secretError" x-cloak variant="error">
                <span x-text="secretError"></span>
            </x-ui.alert>
        </div>
    </div>
</x-ui.collapsible-panel>
