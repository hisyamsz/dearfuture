@extends('layouts.public')

@section('title', 'Report a concern — DearFuture')

@section('content')
<div class="max-w-xl mx-auto">
    @if (session('reported'))
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-5">
            <h1 class="font-serif text-3xl text-[#0B192F]">Thank you for letting us know.</h1>
            <p class="text-[16px] text-[#4C4B48] leading-relaxed">
                Your concern has been recorded for our safety team to review. Your letter&rsquo;s private contents were never copied or shared with anyone during this report.
            </p>
            <div class="flex flex-wrap gap-4 pt-2 text-sm">
                <a href="{{ route('preferences', ['code' => $code]) }}" class="text-[#0B192F] underline">Also opt out of future DearFuture emails</a>
                <a href="/" class="text-[#5C5C54] underline">Return home</a>
            </div>
        </section>
    @else
        <section class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8 sm:p-12 space-y-6">
            <div>
                <h1 class="font-serif text-3xl text-[#0B192F]">Report a concern</h1>
                <p class="mt-3 text-[16px] text-[#4C4B48] leading-relaxed">
                    If you received an unwanted or harmful letter, let us know below. Our team reviews abuse reports using delivery details only — we never read or copy private letter contents.
                </p>
            </div>

            <form method="POST" action="{{ route('report.submit', ['code' => $code]) }}" class="space-y-5">
                @csrf
                <div>
                    <label for="reason" class="block text-sm text-[#142238] mb-1.5">What happened?</label>
                    <select id="reason" name="reason" required class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]">
                        <option value="">Choose a reason...</option>
                        <option value="unwanted_contact">Unwanted personal contact</option>
                        <option value="harassment">Harassment or threatening message</option>
                        <option value="spam">Unsolicited promotion or spam</option>
                        <option value="impersonation">Someone used another person&rsquo;s name</option>
                    </select>
                </div>

                <div>
                    <label for="note" class="block text-sm text-[#142238] mb-1.5">Short note <span class="text-[#767676]">(optional)</span></label>
                    <textarea id="note" name="note" rows="3" maxlength="500" placeholder="Share only what helps us stop unwanted emails..." class="w-full px-3.5 py-2.5 rounded-md bg-[#F4F3E7] border border-[#C9C9BE] text-[#0B192F] text-[15px]"></textarea>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit" class="px-6 py-3 rounded-[7px] bg-[#081838] text-[#F6F6F5] text-[15px] hover:bg-[#132952] cursor-pointer">Submit concern</button>
                    <a href="{{ route('preferences', ['code' => $code]) }}" class="text-sm text-[#5C5C54] underline">Or opt out immediately</a>
                </div>
            </form>
        </section>
    @endif
</div>
@endsection
