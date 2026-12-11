@extends('layouts.public')

@section('title', 'Letter deleted | DearFuture')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-10">
        <x-ui.empty-state
            title="This letter has been deleted forever."
            :description="session('status_deleted', 'We deleted this saved letter and all of its private links.')"
        >
            <x-ui.button :href="route('write')" variant="primary" size="md">Write a new letter</x-ui.button>
        </x-ui.empty-state>
    </div>
</div>
@endsection
