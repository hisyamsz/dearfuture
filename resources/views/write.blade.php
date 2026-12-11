@extends('layouts.public')

@section('title', 'Write a letter — DearFuture')

@section('content')
<div
    class="max-w-6xl mx-auto"
    x-data="{
        recipientMode: '{{ old('recipient_mode', 'myself') }}',
        senderEmail: @js(old('sender_email', '')),
        senderName: @js(old('sender_name', '')),
        recipientEmail: @js(old('recipient_email', '')),
        recipientName: @js(old('recipient_name', '')),
        letterTitle: @js(old('letter_title', '')),
        letterBody: @js(old('letter_body', '')),
        paperTheme: '{{ old('paper_theme', $selectedTheme) }}',
        scheduleMode: '{{ old('schedule_mode', 'exact') }}',
        deliverDate: '{{ old('deliver_date', $defaultDate) }}',
        surpriseWindow: '{{ old('surprise_window', 'Between 6 and 12 months from today') }}',
        deliveryHour: '{{ old('delivery_hour', '08:00') }}',
        timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC',
        mood: '{{ old('mood', '') }}',
        prompts: [
            'What is one thing you hope you never forget about today?',
            'Who made this week feel a little lighter?',
            'What quiet promise do you want to keep for yourself?',
            'Where are you sitting right now, and what can you hear?'
        ],
        promptIndex: 0,
        reflectionAnswer: @js(old('reflection_answer', '')),
        useSecretPhrase: false,
        secretPhrase: '',
        secretHint: '',
        ackNoRecovery: false,
        locking: false,
        openTitle: false,
        openPaper: true,
        openSnapshot: false,
        openSecret: false,
        charCount: 0,
        applyPreset(months) {
            this.scheduleMode = 'exact';
            const d = new Date();
            d.setMonth(d.getMonth() + months);
            this.deliverDate = d.toISOString().slice(0, 10);
        },
        formatCmd(cmd) {
            document.execCommand(cmd, false, null);
            this.syncEditor();
        },
        formatQuote() {
            document.execCommand('formatBlock', false, 'blockquote');
            this.syncEditor();
        },
        syncEditor() {
            const el = this.$refs.editor;
            if (!el) return;
            this.letterBody = el.innerHTML;
            this.charCount = (el.innerText || '').trim().length;
        },
        previewDateLabel() {
            if (this.scheduleMode === 'surprise') return this.surpriseWindow;
            if (!this.deliverDate) return 'Future arrival date';
            const d = new Date(this.deliverDate + 'T00:00:00');
            return 'Opens ' + d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        },
        async handleSubmit(e) {
            this.syncEditor();
            if (this.useSecretPhrase) {
                if (!this.secretPhrase.trim() || !this.ackNoRecovery) {
                    e.preventDefault();
                    alert('Please enter your secret phrase and confirm that nobody can recover it if lost.');
                    return;
                }
                e.preventDefault();
                this.locking = true;
                try {
                    const locked = await window.DearFutureLock.lockBundle({
                        title: this.letterTitle,
                        body: this.letterBody,
                        mood: this.mood,
                        reflectionPrompt: this.prompts[this.promptIndex],
                        reflectionAnswer: this.reflectionAnswer
                    }, this.secretPhrase);
                    this.$refs.lockedBody.value = locked.sealedBody;
                    this.$refs.lockedSalt.value = locked.salt;
                    this.$refs.lockedIv.value = locked.iv;
                    this.$refs.plainBodyInput.value = '[Locked with your secret phrase]';
                    this.$refs.form.submit();
                } catch (err) {
                    this.locking = false;
                    alert('We could not lock your letter in this browser. Please try again.');
                }
            }
        }
    }"
>
    <div class="mb-10 max-w-2xl">
        <h1 class="font-serif text-3xl sm:text-[2.6rem] leading-[1.15] text-[#0B192F]">Write a letter</h1>
        <p class="mt-3 text-[16px] text-[#4C4B48] leading-relaxed">
            Take your time. Once you confirm your email, your letter stays sealed and unread until the day you choose.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-8 p-5 rounded-lg bg-[#FDF5F4] border border-[#D8A8A8] text-sm text-[#6E1F21]" role="alert">
            <p class="font-medium mb-1">Please check a few details before sealing your letter:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-10 items-start">
        {{-- Single-column writing form --}}
        <form
            x-ref="form"
            method="POST"
            action="{{ route('write.store') }}"
            @submit="handleSubmit"
            class="xl:col-span-7 space-y-8"
        >
            @csrf
            {{-- Local anti-spam honeypot --}}
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
            <input type="hidden" name="locked_body" x-ref="lockedBody">
            <input type="hidden" name="locked_salt" x-ref="lockedSalt">
            <input type="hidden" name="locked_iv" x-ref="lockedIv">
            <input type="hidden" name="paper_theme" :value="paperTheme">
            <input type="hidden" name="schedule_mode" :value="scheduleMode">
            <input type="hidden" name="mood" :value="mood">
            <input type="hidden" name="reflection_prompt" :value="prompts[promptIndex]">
            <input type="hidden" name="use_secret_phrase" :value="useSecretPhrase ? 1 : 0">
            <textarea name="letter_body" x-ref="plainBodyInput" x-model="letterBody" class="hidden"></textarea>

            {{-- Recipient toggle & email fields --}}
            <fieldset class="space-y-5 pb-8 border-b border-[#DFDFD7]">
                <legend class="font-serif text-xl text-[#0B192F] mb-3">Who is this letter for?</legend>

                <div class="inline-flex rounded-lg border border-[#C9C9BE] bg-[#FAF9F1] p-1">
                    <button
                        type="button"
                        @click="recipientMode = 'myself'"
                        :class="recipientMode === 'myself' ? 'bg-[#081838] text-[#F6F6F5]' : 'text-[#4C4B48] hover:text-[#0B192F]'"
                        class="px-4 py-2 rounded-md text-sm transition-colors cursor-pointer"
                    >Myself</button>
                    <button
                        type="button"
                        @click="recipientMode = 'someone_else'"
                        :class="recipientMode === 'someone_else' ? 'bg-[#081838] text-[#F6F6F5]' : 'text-[#4C4B48] hover:text-[#0B192F]'"
                        class="px-4 py-2 rounded-md text-sm transition-colors cursor-pointer"
                    >Someone else</button>
                    <input type="hidden" name="recipient_mode" :value="recipientMode">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sender_email" class="block text-sm text-[#142238] mb-1.5">Your email</label>
                        <input
                            id="sender_email"
                            name="sender_email"
                            type="email"
                            required
                            x-model="senderEmail"
                            placeholder="you@example.com"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px] placeholder:text-[#8E8E85]"
                        >
                        <p class="mt-1 text-xs text-[#6E6E66]">We send one confirmation link here to seal your letter.</p>
                    </div>

                    <div>
                        <label for="sender_name" class="block text-sm text-[#142238] mb-1.5">
                            Your name
                            <span x-show="recipientMode === 'myself'" class="text-[#767676]">(optional)</span>
                            <span x-show="recipientMode === 'someone_else'" class="text-[#8B292B]">(required)</span>
                        </label>
                        <input
                            id="sender_name"
                            name="sender_name"
                            type="text"
                            :required="recipientMode === 'someone_else'"
                            x-model="senderName"
                            placeholder="Alex"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px] placeholder:text-[#8E8E85]"
                        >
                        <p x-show="recipientMode === 'someone_else'" class="mt-1 text-xs text-[#6E6E66]">Shown on arrival day so they know who wrote to them.</p>
                    </div>
                </div>

                <div x-show="recipientMode === 'someone_else'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label for="recipient_email" class="block text-sm text-[#142238] mb-1.5">Their email</label>
                        <input
                            id="recipient_email"
                            name="recipient_email"
                            type="email"
                            :required="recipientMode === 'someone_else'"
                            x-model="recipientEmail"
                            placeholder="friend@example.com"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px] placeholder:text-[#8E8E85]"
                        >
                        <p class="mt-1 text-xs text-[#6E6E66]">They receive zero emails until delivery day.</p>
                    </div>

                    <div>
                        <label for="recipient_name" class="block text-sm text-[#142238] mb-1.5">Their name <span class="text-[#767676]">(optional)</span></label>
                        <input
                            id="recipient_name"
                            name="recipient_name"
                            type="text"
                            x-model="recipientName"
                            placeholder="Maya"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px] placeholder:text-[#8E8E85]"
                        >
                    </div>
                </div>
            </fieldset>

            {{-- Rich text letter editor --}}
            <div class="pb-8 border-b border-[#DFDFD7]">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-2.5">
                    <label for="letter-editor" class="font-serif text-xl text-[#0B192F]">Your letter</label>
                    <div class="flex items-center gap-1 bg-[#FAF9F1] border border-[#D4D3C8] rounded-md p-1" role="toolbar" aria-label="Text formatting">
                        <button type="button" @click="formatCmd('bold')" class="px-2.5 py-1 text-xs font-semibold text-[#142238] hover:bg-[#ECEBE1] rounded cursor-pointer" title="Bold">B</button>
                        <button type="button" @click="formatCmd('italic')" class="px-2.5 py-1 text-xs italic font-serif text-[#142238] hover:bg-[#ECEBE1] rounded cursor-pointer" title="Italic">I</button>
                        <button type="button" @click="formatQuote()" class="px-2.5 py-1 text-xs text-[#142238] hover:bg-[#ECEBE1] rounded cursor-pointer" title="Quote">Quote</button>
                        <button type="button" @click="formatCmd('insertUnorderedList')" class="px-2.5 py-1 text-xs text-[#142238] hover:bg-[#ECEBE1] rounded cursor-pointer" title="Bullet list">List</button>
                    </div>
                </div>

                <div
                    id="letter-editor"
                    x-ref="editor"
                    contenteditable="true"
                    role="textbox"
                    aria-multiline="true"
                    aria-label="Your letter"
                    @input="syncEditor()"
                    class="min-h-[260px] w-full rounded-lg bg-[#FAF9F1] border border-[#C9C9BE] p-5 font-serif text-[18px] leading-[1.8] text-[#142238] focus:outline-none focus:border-[#081838]"
                    data-placeholder="Dear future me,"
                ></div>

                <div class="mt-2 flex items-center justify-between text-xs text-[#6E6E66]">
                    <span>Supports paragraphs, bold, italic, quotes, and lists.</span>
                    <span class="tabular-nums"><span x-text="charCount.toLocaleString()">0</span> / 20,000 characters</span>
                </div>
            </div>

            {{-- Arrival date, presets, Surprise Date, timezone & hour --}}
            <fieldset class="space-y-5 pb-8 border-b border-[#DFDFD7]">
                <legend class="font-serif text-xl text-[#0B192F] mb-3">When should it arrive?</legend>

                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="applyPreset(6)" class="px-3.5 py-2 rounded-md text-sm border border-[#C9C9BE] bg-[#FAF9F1] text-[#142238] hover:border-[#081838] cursor-pointer">6 months</button>
                    <button type="button" @click="applyPreset(12)" class="px-3.5 py-2 rounded-md text-sm border border-[#C9C9BE] bg-[#FAF9F1] text-[#142238] hover:border-[#081838] cursor-pointer">1 year</button>
                    <button type="button" @click="applyPreset(36)" class="px-3.5 py-2 rounded-md text-sm border border-[#C9C9BE] bg-[#FAF9F1] text-[#142238] hover:border-[#081838] cursor-pointer">3 years</button>
                    <button type="button" @click="applyPreset(60)" class="px-3.5 py-2 rounded-md text-sm border border-[#C9C9BE] bg-[#FAF9F1] text-[#142238] hover:border-[#081838] cursor-pointer">5 years</button>
                    <button
                        type="button"
                        @click="scheduleMode = (scheduleMode === 'surprise' ? 'exact' : 'surprise')"
                        :class="scheduleMode === 'surprise' ? 'bg-[#081838] text-[#F6F6F5] border-[#081838]' : 'bg-[#FAF9F1] text-[#142238] border-[#C9C9BE] hover:border-[#081838]'"
                        class="px-3.5 py-2 rounded-md text-sm border transition-colors cursor-pointer"
                    >Surprise Date</button>
                </div>

                <div x-show="scheduleMode === 'exact'" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="deliver_date" class="block text-sm text-[#142238] mb-1.5">Delivery date</label>
                        <input
                            id="deliver_date"
                            name="deliver_date"
                            type="date"
                            min="{{ $minDate }}"
                            max="{{ $maxDate }}"
                            x-model="deliverDate"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px] tabular-nums"
                        >
                    </div>

                    <div>
                        <label for="delivery_hour" class="block text-sm text-[#142238] mb-1.5">Arrival hour</label>
                        <select
                            id="delivery_hour"
                            name="delivery_hour"
                            x-model="deliveryHour"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                        >
                            @for ($h = 0; $h < 24; $h++)
                                @php $val = sprintf('%02d:00', $h); @endphp
                                <option value="{{ $val }}">{{ $val }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label for="timezone" class="block text-sm text-[#142238] mb-1.5">Time zone</label>
                        <input
                            id="timezone"
                            name="timezone"
                            type="text"
                            x-model="timezone"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#FAF9F1] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                        >
                    </div>
                </div>

                <div x-show="scheduleMode === 'surprise'" x-cloak class="p-5 rounded-lg bg-[#FAF9F1] border border-[#D4D3C8] space-y-3">
                    <label for="surprise_window" class="block text-sm text-[#142238]">Choose a surprise window</label>
                    <select
                        id="surprise_window"
                        name="surprise_window"
                        x-model="surpriseWindow"
                        class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                    >
                        <option value="Between 3 and 6 months from today">Between 3 and 6 months from today</option>
                        <option value="Between 6 and 12 months from today">Between 6 and 12 months from today</option>
                        <option value="Between 1 and 2 years from today">Between 1 and 2 years from today</option>
                        <option value="Between 2 and 5 years from today">Between 2 and 5 years from today</option>
                    </select>
                    <p class="text-sm text-[#5C5C54]">
                        DearFuture picks one surprise day inside this window when you confirm your email, and keeps that exact date hidden even from you until arrival day.
                    </p>
                </div>
            </fieldset>

            {{-- Collapsible Optional Sections --}}
            <div class="space-y-3">
                {{-- Optional: Letter title --}}
                <div class="rounded-lg border border-[#D8D7CD] bg-[#FAF9F1]/80">
                    <button type="button" @click="openTitle = !openTitle" class="w-full flex items-center justify-between px-5 py-4 text-left cursor-pointer">
                        <div>
                            <span class="font-serif text-lg text-[#0B192F]">Letter title</span>
                            <span class="ml-2 text-xs text-[#767676]">Optional</span>
                        </div>
                        <span class="text-sm text-[#5A5E66]" x-text="openTitle ? 'Hide' : 'Add'"></span>
                    </button>
                    <div x-show="openTitle" x-cloak class="px-5 pb-5 border-t border-[#E6E5DC] pt-4">
                        <label for="letter_title" class="block text-sm text-[#142238] mb-1.5">Short heading</label>
                        <input
                            id="letter_title"
                            name="letter_title"
                            type="text"
                            x-model="letterTitle"
                            placeholder="To me on my 30th birthday"
                            class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                        >
                    </div>
                </div>

                {{-- Optional: Paper style --}}
                <div class="rounded-lg border border-[#D8D7CD] bg-[#FAF9F1]/80">
                    <button type="button" @click="openPaper = !openPaper" class="w-full flex items-center justify-between px-5 py-4 text-left cursor-pointer">
                        <div>
                            <span class="font-serif text-lg text-[#0B192F]">Paper style</span>
                            <span class="ml-2 text-xs text-[#767676]" x-text="paperTheme.replace('-', ' ')"></span>
                        </div>
                        <span class="text-sm text-[#5A5E66]" x-text="openPaper ? 'Hide' : 'Change'"></span>
                    </button>
                    <div x-show="openPaper" class="px-5 pb-5 border-t border-[#E6E5DC] pt-4 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <template x-for="item in [
                            { id: 'classic-ivory', name: 'Classic Ivory', bg: '#F6F5E6', fg: '#1C2634', bd: '#DDD9C8' },
                            { id: 'midnight-ink', name: 'Midnight Ink', bg: '#243547', fg: '#F2F4F4', bd: '#42586E' },
                            { id: 'botanical-sage', name: 'Botanical Sage', bg: '#D7DCCC', fg: '#1F2D1D', bd: '#A5B29B' },
                            { id: 'vintage-postcard', name: 'Vintage Postcard', bg: '#F1E5D1', fg: '#27271D', bd: '#C9B89C' }
                        ]" :key="item.id">
                            <button
                                type="button"
                                @click="paperTheme = item.id"
                                :style="`background:${item.bg}; color:${item.fg}; border-color:${paperTheme === item.id ? '#081838' : item.bd}`"
                                :class="paperTheme === item.id ? 'ring-2 ring-[#081838] ring-offset-2 ring-offset-[#FAF9F1]' : ''"
                                class="rounded-md border p-3.5 text-center transition-all cursor-pointer"
                            >
                                <span class="block font-serif text-base" x-text="item.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Optional: Today's snapshot --}}
                <div class="rounded-lg border border-[#D8D7CD] bg-[#FAF9F1]/80">
                    <button type="button" @click="openSnapshot = !openSnapshot" class="w-full flex items-center justify-between px-5 py-4 text-left cursor-pointer">
                        <div>
                            <span class="font-serif text-lg text-[#0B192F]">Today&rsquo;s snapshot</span>
                            <span class="ml-2 text-xs text-[#767676]">Optional mood &amp; reflection</span>
                        </div>
                        <span class="text-sm text-[#5A5E66]" x-text="openSnapshot ? 'Hide' : 'Add'"></span>
                    </button>
                    <div x-show="openSnapshot" x-cloak class="px-5 pb-5 border-t border-[#E6E5DC] pt-4 space-y-5">
                        <div>
                            <span class="block text-sm text-[#142238] mb-2">How does today feel?</span>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="m in ['Hopeful', 'Grateful', 'Restless', 'Reflective', 'Joyful', 'Determined']" :key="m">
                                    <button
                                        type="button"
                                        @click="mood = (mood === m ? '' : m)"
                                        :class="mood === m ? 'bg-[#081838] text-[#F6F6F5] border-[#081838]' : 'bg-[#F4F3E7] text-[#3B3F46] border-[#C9C9BE]'"
                                        class="px-3.5 py-1.5 rounded-full text-sm border transition-colors cursor-pointer"
                                        x-text="m"
                                    ></button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-3 mb-1.5">
                                <label for="reflection_answer" class="text-sm text-[#142238]" x-text="prompts[promptIndex]"></label>
                                <button
                                    type="button"
                                    @click="promptIndex = (promptIndex + 1) % prompts.length"
                                    class="text-xs text-[#5A5E66] underline hover:text-[#0B192F] shrink-0 cursor-pointer"
                                >Try another prompt</button>
                            </div>
                            <textarea
                                id="reflection_answer"
                                name="reflection_answer"
                                rows="2"
                                x-model="reflectionAnswer"
                                placeholder="Write a quick memory from today..."
                                class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                            ></textarea>
                        </div>
                    </div>
                </div>

                {{-- Optional: Add a secret phrase --}}
                <div class="rounded-lg border border-[#D8D7CD] bg-[#FAF9F1]/80">
                    <button type="button" @click="openSecret = !openSecret" class="w-full flex items-center justify-between px-5 py-4 text-left cursor-pointer">
                        <div>
                            <span class="font-serif text-lg text-[#0B192F]">Add a secret phrase</span>
                            <span class="ml-2 text-xs text-[#767676]">Optional extra private lock</span>
                        </div>
                        <span class="text-sm text-[#5A5E66]" x-text="openSecret ? 'Hide' : 'Set up'"></span>
                    </button>
                    <div x-show="openSecret" x-cloak class="px-5 pb-5 border-t border-[#E6E5DC] pt-4 space-y-4">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" x-model="useSecretPhrase" class="mt-1 accent-[#081838]">
                            <span class="text-sm text-[#142238] leading-relaxed">
                                Lock this letter with a secret phrase on my device before sending. DearFuture never sees or saves your phrase.
                            </span>
                        </label>

                        <div x-show="useSecretPhrase" x-cloak class="space-y-4 pt-1">
                            <div>
                                <label for="secret_phrase" class="block text-sm text-[#142238] mb-1.5">Your secret phrase</label>
                                <input
                                    id="secret_phrase"
                                    type="password"
                                    x-model="secretPhrase"
                                    placeholder="A phrase only you (or your recipient) will remember"
                                    class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                                >
                            </div>

                            <div>
                                <label for="secret_phrase_hint" class="block text-sm text-[#142238] mb-1.5">Gentle hint <span class="text-[#767676]">(optional)</span></label>
                                <input
                                    id="secret_phrase_hint"
                                    name="secret_phrase_hint"
                                    type="text"
                                    x-model="secretHint"
                                    placeholder="e.g. The street we lived on in 2026"
                                    class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                                >
                            </div>

                            <label class="flex items-start gap-3 p-3.5 rounded-md bg-[#FBF4E9] border border-[#DFC9A6] cursor-pointer">
                                <input type="checkbox" x-model="ackNoRecovery" class="mt-1 accent-[#8B292B]">
                                <span class="text-xs text-[#543F24] leading-relaxed">
                                    I understand that nobody — not even DearFuture — can recover or reset a lost secret phrase.
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Primary Seal Submit --}}
            <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-xs text-[#6E6E66] max-w-sm leading-relaxed">
                    Next step: we email a confirmation link to your address. Your letter is sealed only after you click it.
                </p>
                <button
                    type="submit"
                    :disabled="locking"
                    class="inline-flex items-center justify-center px-7 py-3.5 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15.5px] hover:bg-[#132952] disabled:opacity-60 transition-colors cursor-pointer shrink-0"
                    x-text="locking ? 'Sealing your letter...' : 'Send confirmation link'"
                ></button>
            </div>
        </form>

        {{-- Live Sticky Paper Preview --}}
        <aside class="xl:col-span-5 xl:sticky xl:top-10" aria-label="Live letter preview">
            <div class="mb-3 flex items-center justify-between text-xs uppercase tracking-[0.12em] text-[#6E6E66]">
                <span>Live paper preview</span>
                <span x-text="previewDateLabel()"></span>
            </div>

            <article
                class="rounded-xl p-7 sm:p-9 transition-all duration-300 relative overflow-hidden shadow-[0_14px_38px_rgba(14,25,44,0.10)] min-h-[460px] flex flex-col justify-between"
                :class="{
                    'bg-[#F6F5E6] text-[#1C2634] border border-[#DDD9C8]': paperTheme === 'classic-ivory',
                    'bg-[#243547] text-[#F2F4F4] border border-[#3E5369]': paperTheme === 'midnight-ink',
                    'bg-[#D7DCCC] text-[#1F2D1D] border border-[#B0BCAA]': paperTheme === 'botanical-sage',
                    'bg-[#F1E5D1] text-[#27271D] border border-[#D4C4A8]': paperTheme === 'vintage-postcard'
                }"
            >
                <div x-show="paperTheme === 'midnight-ink'" class="pointer-events-none absolute inset-3 border border-[#C7B27B]/45 rounded-md"></div>
                <img x-show="paperTheme === 'botanical-sage'" src="/assets/plates/sage-botanical-frame.png" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-50">
                <div x-show="paperTheme === 'vintage-postcard'" class="pointer-events-none absolute inset-3 border border-[#B8A78B]/70 rounded-sm"></div>

                <div class="relative z-10">
                    <div class="flex items-start justify-between gap-4 pb-4 border-b"
                        :class="paperTheme === 'midnight-ink' ? 'border-[#C7B27B]/30' : 'border-current/15'">
                        <div>
                            <h2 class="font-serif text-2xl leading-snug" x-text="letterTitle || 'Untitled letter'"></h2>
                            <span
                                class="mt-1 text-[11px] uppercase tracking-[0.12em] block"
                                :class="paperTheme === 'vintage-postcard' ? 'font-mono' : 'font-sans'"
                                :style="paperTheme === 'midnight-ink' ? 'color:#C7B27B' : 'opacity:0.7'"
                                x-text="recipientMode === 'someone_else' ? ('For ' + (recipientName || 'someone special')) : 'For your future self'"
                            ></span>
                        </div>

                        <img x-show="paperTheme === 'classic-ivory' || paperTheme === 'midnight-ink'" src="/assets/plates/wax-seal-crimson.png" alt="" class="w-12 h-12 object-contain shrink-0">
                        <img x-show="paperTheme === 'botanical-sage'" src="/assets/plates/wax-seal-olive.png" alt="" class="w-12 h-12 object-contain shrink-0">
                        <img x-show="paperTheme === 'vintage-postcard'" src="/assets/plates/postcard-stamp.png" alt="" class="w-24 h-14 object-contain shrink-0">
                    </div>

                    <div class="mt-6 font-serif text-[17px] leading-[1.82] space-y-3 min-h-[210px]">
                        <div x-show="letterBody.trim().length > 0" x-html="letterBody"></div>
                        <p x-show="letterBody.trim().length === 0" class="italic opacity-55">
                            Your words will appear here on your chosen paper as you write...
                        </p>
                    </div>
                </div>

                <div class="relative z-10 mt-6 pt-4 border-t text-xs flex flex-wrap items-center justify-between gap-2"
                    :class="paperTheme === 'midnight-ink' ? 'border-[#C7B27B]/30 text-[#CBD4DF]' : 'border-current/15 opacity-75'">
                    <span x-show="mood" x-text="'Mood: ' + mood"></span>
                    <span x-show="!mood">Sealed with DearFuture</span>
                    <span x-show="useSecretPhrase">Protected with a secret phrase</span>
                </div>
            </article>
        </aside>
    </div>
</div>
@endsection
