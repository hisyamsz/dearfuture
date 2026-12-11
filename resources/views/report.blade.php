@extends('layouts.public')

@section('title', 'Report a concern | DearFuture')

@section('content')
<div class="max-w-xl mx-auto">
    @if (session('reported'))
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">Thank you for letting us know.</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Our safety team received your concern for review. We did not copy or share any text from the letter.
            </p>
            <div class="flex flex-wrap gap-4 pt-2 text-sm">
                <a href="{{ route('preferences', ['code' => $code]) }}" class="text-[#0B192F] underline hover:text-[#8B292B]">Also opt out of future DearFuture emails</a>
                <a href="{{ route('home') }}" class="text-[#5C5C54] underline hover:text-[#0B192F]">Return home</a>
            </div>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6">
            <div>
                <h1 class="font-serif text-3xl text-[#0B192F]">Report a concern</h1>
                <p class="mt-3 text-[16px] text-[#4C4B48] leading-relaxed">
                    If you received an unwanted or harmful letter, tell us below. Our team checks delivery details only. We never read or copy letter text.
                </p>
            </div>

            @if ($errors->any())
                <x-ui.alert variant="error">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-ui.alert>
            @endif

            <form method="POST" action="{{ route('report.submit', ['code' => $code]) }}" class="space-y-5">
                @csrf
                <div>
                    <label for="reason" class="block text-sm text-[#142238] mb-1.5">What happened?</label>
                    <select id="reason" name="reason" required class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]">
                        <option value="">Choose a reason...</option>
                        <option value="unwanted_contact" @selected(old('reason') === 'unwanted_contact')>Unwanted personal contact</option>
                        <option value="harassment" @selected(old('reason') === 'harassment')>Harassment or threatening message</option>
                        <option value="spam" @selected(old('reason') === 'spam')>Unsolicited promotion or spam</option>
                        <option value="impersonation" @selected(old('reason') === 'impersonation')>Someone used another person's name</option>
                    </select>
                </div>

                <div>
                    <label for="note" class="block text-sm text-[#142238] mb-1.5">
                        Short note <span class="text-[#767676]">(optional)</span>
                    </label>
                    <textarea
                        id="note"
                        name="note"
                        rows="3"
                        maxlength="500"
                        placeholder="Share only what helps us stop unwanted emails..."
                        class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px] placeholder:text-[#8E8E85]"
                    >{{ old('note') }}</textarea>
                </div>

                <div class="flex flex-wrap items-center gap-4 pt-1">
                    <x-ui.button type="submit" variant="primary" size="lg">Submit concern</x-ui.button>
                    <a href="{{ route('preferences', ['code' => $code]) }}" class="text-sm text-[#5C5C54] underline hover:text-[#0B192F]">Or opt out immediately</a>
                </div>
            </form>
        </section>
    @endif
</div>
@endsection
