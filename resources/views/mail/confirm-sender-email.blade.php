<x-mail.envelope-shell
    heading="Confirm your new email address"
    preheader="Confirm your updated email address for your sealed letter."
>
    <p style="margin:0 0 16px 0;">
        You asked to update your email address for a sealed DearFuture letter.
        @if ($alsoUpdatesRecipient)
            Because this letter is addressed to yourself, confirming this change will also update where the letter is delivered.
        @endif
    </p>
    <p style="margin:0 0 16px 0;">
        This confirmation link stays active for 24 hours. Until you confirm, your previous email address stays active.
    </p>

    <x-mail.primary-button :url="$confirmUrl" label="Confirm new email address" />

    <p style="margin:0;font-size:14px;color:#6E685F;">
        If you did not request this change, you can ignore this email and nothing will change.
    </p>
</x-mail.envelope-shell>
