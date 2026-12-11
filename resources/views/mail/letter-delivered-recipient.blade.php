<x-mail.envelope-shell
    :heading="'A letter for you from ' . $senderName"
    :preheader="$senderName . ' scheduled a sealed letter to arrive today.'"
>
    <p style="margin:0 0 16px 0;">
        {{ $recipientName ? 'Hello ' . $recipientName . ',' : 'Hello,' }}
    </p>
    <p style="margin:0 0 16px 0;">
        <strong>{{ $senderName }}</strong> ({{ $senderEmail }}) wrote a sealed letter for you and scheduled it to arrive today.
    </p>

    <x-mail.primary-button :url="$openUrl" label="Break the seal and read" />

    <p style="margin:0;font-size:14px;color:#6E685F;">
        If you were not expecting a letter or prefer not to receive future emails from DearFuture, you can use the links below.
    </p>

    <x-slot:footer>
        <x-mail.recipient-safety-footer :opt-out-url="$optOutUrl" :report-url="$reportUrl" />
    </x-slot:footer>
</x-mail.envelope-shell>
