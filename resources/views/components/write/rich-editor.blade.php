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
        class="df-rich-editor min-h-[260px] w-full rounded-lg bg-[#FAF9F1] border border-[#C9C9BE] p-5 font-serif text-[18px] leading-[1.8] text-[#142238] focus:outline-none focus:border-[#081838]"
        data-placeholder="Dear future me,"
    ></div>

    <div class="mt-2 flex items-center justify-between text-xs text-[#6E6E66]">
        <span>Supports paragraphs, bold, italic, quotes, and lists.</span>
        <span class="tabular-nums"><span x-text="charCount.toLocaleString()">0</span> / 20,000 characters</span>
    </div>
</div>
