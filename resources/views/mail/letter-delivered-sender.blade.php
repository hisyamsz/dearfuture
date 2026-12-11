<x-mail.envelope-shell
    :heading="$isForSomeoneElse ? 'Your letter has arrived' : 'A letter from your past self has arrived'"
    preheader="Your sealed letter is ready to open."
>
    @if ($isForSomeoneElse)
        <p style="margin:0 0 16px 0;">
            The scheduled day has arrived for the letter you wrote to {{ $recipientLabel ?? 'your recipient' }}.
        </p>
        <p style="margin:0 0 16px 0;">
            You can open your copy anytime using the private link below.
        </p>
    @else
        <p style="margin:0 0 16px 0;">
            The day you chose has arrived. Your sealed letter from the past is ready to open.
        </p>
    @endif

    <x-mail.primary-button :url="$openUrl" label="Open your sealed letter" />

    <p style="margin:0;font-size:14px;color:#6E685F;">
        Keep this private link to revisit or save your letter as an image, or delete it forever whenever you wish.
    </p>
</x-mail.envelope-shell>
