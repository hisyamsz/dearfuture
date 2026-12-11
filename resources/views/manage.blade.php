@extends('layouts.public')

@section('title', 'Manage your sealed letter — DearFuture')

@section('content')
<div class="max-w-2xl mx-auto space-y-8" x-data="{ confirmCancel: false }">
    <div>
        <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Manage your sealed letter</h1>
        <p class="mt-2.5 text-[16px] text-[#4C4B48] leading-relaxed">
            This private page lets you update delivery addresses or cancel before arrival day. Your letter itself stays completely sealed and unread.
        </p>
    </div>

    @if (session('status_deleted'))
        <div class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 space-y-4">
            <h2 class="font-serif text-2xl text-[#0B192F]">Letter permanently deleted</h2>
            <p class="text-[15.5px] text-[#4C4B48]">{{ session('status_deleted') }}</p>
            <a href="/write" class="inline-flex px-5 py-2.5 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-sm no-underline">Write a new letter</a>
        </div>
    @else
        @if (session('status_notice'))
            <div class="p-4 rounded-lg bg-[#EFF4EE] border border-[#B5C6B1] text-sm text-[#243822]">
                {{ session('status_notice') }}
            </div>
        @endif

        {{-- Sealed letter summary (strictly zero content shown) --}}
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-7 space-y-5">
            <div class="flex items-center justify-between gap-4 pb-4 border-b border-[#E5E4DC]">
                <div class="flex items-center gap-3.5">
                    <img src="/assets/plates/wax-seal-crimson.png" alt="Sealed wax stamp" class="w-11 h-11 object-contain">
                    <div>
                        <h2 class="font-serif text-xl text-[#0B192F]">Scheduled delivery</h2>
                        <p class="text-sm text-[#5E5E56]">
                            @if ($letter['schedule_mode'] === 'surprise')
                                Surprise window: {{ $letter['surprise_window'] }} (exact date hidden)
                            @else
                                Arriving {{ $letter['deliver_date'] }} at {{ $letter['delivery_hour'] }} ({{ $letter['timezone'] }})
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <p class="text-sm text-[#5C5C54] leading-relaxed">
                This letter is sealed. Its title, words, mood, and reflection cannot be viewed or edited until arrival day.
            </p>
        </section>

        {{-- Update recipient email --}}
        <form method="POST" action="{{ route('manage.update', ['code' => $letter['code']]) }}" class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-7 space-y-4">
            @csrf
            <input type="hidden" name="action" value="update_recipient">
            <h2 class="font-serif text-xl text-[#0B192F]">Update recipient email</h2>
            <p class="text-sm text-[#5C5C54]">If the letter needs to reach a different inbox on arrival day, update it below.</p>
            <div class="flex flex-col sm:flex-row gap-3">
                <input
                    type="email"
                    name="recipient_email"
                    required
                    value="{{ $letter['recipient_email'] }}"
                    class="flex-1 px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                >
                <button type="submit" class="px-5 py-2.5 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-sm hover:bg-[#132952] cursor-pointer">Save recipient email</button>
            </div>
        </form>

        {{-- Update sender email (requires confirmation at new address) --}}
        <form method="POST" action="{{ route('manage.update', ['code' => $letter['code']]) }}" class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-7 space-y-4">
            @csrf
            <input type="hidden" name="action" value="update_sender">
            <h2 class="font-serif text-xl text-[#0B192F]">Change your own email address</h2>
            <p class="text-sm text-[#5C5C54]">
                Current address: <strong>{{ $letter['sender_email'] }}</strong>. We will send a confirmation link to your new address before replacing it.
            </p>
            <div class="flex flex-col sm:flex-row gap-3">
                <input
                    type="email"
                    name="new_sender_email"
                    required
                    placeholder="new-email@example.com"
                    class="flex-1 px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"
                >
                <button type="submit" class="px-5 py-2.5 rounded-[7px] border border-[#4F5765] bg-[#F4F3E7] text-[#142238] text-sm hover:bg-[#EAE7DA] cursor-pointer">Send confirmation link</button>
            </div>
        </form>

        {{-- Cancel and permanently delete --}}
        <section class="rounded-xl bg-[#FDF9F8] border border-[#DFC4C4] p-7 space-y-4">
            <h2 class="font-serif text-xl text-[#7A2022]">Cancel and delete this letter</h2>
            <p class="text-sm text-[#6B4243] leading-relaxed">
                Canceling stops scheduled delivery and permanently removes your saved letter and all private links. This cannot be undone.
            </p>

            <div x-show="!confirmCancel">
                <button type="button" @click="confirmCancel = true" class="px-5 py-2.5 rounded-[7px] border border-[#B97B7D] text-sm text-[#8B292B] hover:bg-[#F9ECEB] cursor-pointer">
                    Cancel and delete forever
                </button>
            </div>

            <form x-show="confirmCancel" x-cloak method="POST" action="{{ route('manage.update', ['code' => $letter['code']]) }}" class="flex flex-wrap items-center gap-3">
                @csrf
                <input type="hidden" name="action" value="cancel">
                <button type="submit" class="px-5 py-2.5 rounded-[7px] bg-[#8B292B] text-white text-sm hover:bg-[#701E20] cursor-pointer">Yes, delete this letter forever</button>
                <button type="button" @click="confirmCancel = false" class="px-4 py-2.5 rounded-[7px] border border-[#C9C9BE] text-sm text-[#4C4B48] cursor-pointer">Keep letter sealed</button>
            </form>
        </section>
    @endif
</div>
@endsection
