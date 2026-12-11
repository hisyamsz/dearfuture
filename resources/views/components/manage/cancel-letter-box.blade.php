@props([
    'action',
])

<section class="rounded-xl bg-[#FDF9F8] border border-[#DFC4C4] p-7 space-y-4">
    <h2 class="font-serif text-xl text-[#7A2022]">Cancel and delete this letter</h2>
    <p class="text-sm text-[#6B4243] leading-relaxed">
        Canceling stops scheduled delivery and permanently removes your saved letter and all private links. This cannot be undone.
    </p>

    <x-ui.confirm-delete
        open-expr="confirmCancel"
        trigger-label="Cancel and delete forever"
        confirm-label="Yes, delete this letter forever"
        cancel-label="Keep letter sealed"
        :action="$action"
        size="md"
    />
</section>
