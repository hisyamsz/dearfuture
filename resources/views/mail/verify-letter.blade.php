<x-mail.envelope-shell
    heading="Confirm your email to seal your letter"
    preheader="One quick step to seal your future letter."
>
    <p style="margin:0 0 16px 0;">
        Your letter is ready to be sealed for scheduled delivery ({{ $deliverySummary }}).
    </p>
    <p style="margin:0 0 16px 0;">
        Use your confirmation link within 24 hours to seal it and send it on its way.
    </p>

    <x-mail.primary-button :url="$verifyUrl" label="Review and seal my letter" />

    <p style="margin:0;font-size:14px;color:#6E685F;">
        If you did not write this letter, you can safely ignore this email and it will be deleted after 24 hours.
    </p>
</x-mail.envelope-shell>
