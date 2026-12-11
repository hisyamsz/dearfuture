<fieldset class="space-y-5 pb-8 border-b border-[#DFDFD7]">
    <legend class="font-serif text-xl text-[#0B192F] mb-3">Who is this letter for?</legend>

    <div class="inline-flex rounded-lg border border-[#C9C9BE] bg-[#FAF9F1] p-1" role="group" aria-label="Recipient type">
        <button
            type="button"
            @click="recipientMode = 'myself'"
            :aria-pressed="recipientMode === 'myself'"
            :class="recipientMode === 'myself' ? 'bg-[#081838] text-[#F6F6F5]' : 'text-[#4C4B48] hover:text-[#0B192F]'"
            class="px-4 py-2 rounded-md text-sm transition-colors cursor-pointer"
        >Myself</button>
        <button
            type="button"
            @click="recipientMode = 'someone_else'"
            :aria-pressed="recipientMode === 'someone_else'"
            :class="recipientMode === 'someone_else' ? 'bg-[#081838] text-[#F6F6F5]' : 'text-[#4C4B48] hover:text-[#0B192F]'"
            class="px-4 py-2 rounded-md text-sm transition-colors cursor-pointer"
        >Someone else</button>
        <input type="hidden" name="recipient_mode" :value="recipientMode">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="sender_email" class="block text-sm text-[#142238] mb-1.5">Your email</label>
            <x-ui.input
                id="sender_email"
                name="sender_email"
                type="email"
                required
                x-model="senderEmail"
                placeholder="you@example.com"
            />
            <p class="mt-1 text-xs text-[#6E6E66]">We send one confirmation link here to seal your letter.</p>
        </div>

        <div>
            <label for="sender_name" class="block text-sm text-[#142238] mb-1.5">
                Your name
                <span x-show="recipientMode === 'myself'" class="text-[#767676]">(optional)</span>
                <span x-show="recipientMode === 'someone_else'" x-cloak class="text-[#8B292B]">(required)</span>
            </label>
            <x-ui.input
                id="sender_name"
                name="sender_name"
                type="text"
                x-bind:required="recipientMode === 'someone_else'"
                x-model="senderName"
                placeholder="Alex"
            />
            <p x-show="recipientMode === 'someone_else'" x-cloak class="mt-1 text-xs text-[#6E6E66]">
                Shown on arrival day so they know who wrote to them.
            </p>
        </div>
    </div>

    <div x-show="recipientMode === 'someone_else'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
        <div>
            <label for="recipient_email" class="block text-sm text-[#142238] mb-1.5">Their email</label>
            <x-ui.input
                id="recipient_email"
                name="recipient_email"
                type="email"
                x-bind:required="recipientMode === 'someone_else'"
                x-model="recipientEmail"
                placeholder="friend@example.com"
            />
            <p class="mt-1 text-xs text-[#6E6E66]">They receive zero emails until delivery day.</p>
        </div>

        <div>
            <label for="recipient_name" class="block text-sm text-[#142238] mb-1.5">
                Their name <span class="text-[#767676]">(optional)</span>
            </label>
            <x-ui.input
                id="recipient_name"
                name="recipient_name"
                type="text"
                x-model="recipientName"
                placeholder="Maya"
            />
        </div>
    </div>
</fieldset>
