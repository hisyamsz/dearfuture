@extends('layouts.public')

@section('title', 'Page not found | DearFuture')

@section('content')
<div class="max-w-xl mx-auto">
    <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
        <h1 class="font-serif text-3xl text-[#0B192F]">We could not find that letter link</h1>
        <p class="text-[16px] text-[#4C4B48] leading-relaxed">
            This private link may have been canceled, deleted, or typed incorrectly.
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button :href="route('home')" variant="primary" size="md">Return home</x-ui.button>
            <x-ui.button :href="route('write')" variant="secondary" size="md">Write a letter</x-ui.button>
        </div>
    </section>
</div>
@endsection
