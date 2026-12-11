@extends('layouts.public')

@section('title', 'Manage your sealed letter | DearFuture')

@section('content')
<div class="max-w-2xl mx-auto space-y-8" x-data="{ confirmCancel: false }">
    <div>
        <h1 class="font-serif text-3xl sm:text-4xl text-[#0B192F]">Manage your sealed letter</h1>
        <p class="mt-2.5 text-[16px] text-[#4C4B48] leading-relaxed">
            Update delivery addresses or cancel before arrival day. Your letter stays sealed and unread.
        </p>
    </div>

    @if (session('status_deleted') || $letter === null)
        <div class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-8">
            <x-ui.empty-state
                title="Letter permanently deleted"
                :description="session('status_deleted', 'Your letter and all of its private links have been permanently deleted.')"
                :centered="false"
            >
                <x-ui.button :href="route('write')" variant="primary" size="md">Write a new letter</x-ui.button>
            </x-ui.empty-state>
        </div>
    @else
        @if (session('status_notice'))
            <x-ui.alert variant="success">
                {{ session('status_notice') }}
            </x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert variant="error" title="Please check the email address you entered:">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        <x-manage.status-summary :letter="$letter" />

        @if ($letter['status'] === 'scheduled')
            @if ($letter['recipient_mode'] === 'someone_else')
                <x-manage.email-change-form
                    title="Update recipient email"
                    description="If the letter needs to reach a different inbox on arrival day, update it below."
                    :action="route('manage.recipient', ['code' => $letter['code']])"
                    input-name="recipient_email"
                    input-id="manage_recipient_email"
                    :value="$letter['recipient_email']"
                    button-label="Save recipient email"
                    button-variant="primary"
                />
            @endif

            <x-manage.email-change-form
                :title="$letter['recipient_mode'] === 'myself' ? 'Change your email address' : 'Change your own email address'"
                :description="'Current address: <strong>'.e($letter['sender_email']).'</strong>. We will send a confirmation link to your new address before replacing it.'"
                :action="route('manage.sender', ['code' => $letter['code']])"
                input-name="new_sender_email"
                input-id="manage_sender_email"
                placeholder="new-email@example.com"
                button-label="Send confirmation link"
                button-variant="secondary"
            />

            <x-manage.cancel-letter-box :action="route('manage.cancel', ['code' => $letter['code']])" />
        @else
            <x-ui.alert variant="info">
                This letter has already reached its delivery stage and can no longer be edited or canceled from this page.
            </x-ui.alert>
        @endif
    @endif
</div>
@endsection
