<x-mail.envelope-shell
    heading="Your letter is sealed and on its way"
    preheader="Keep this private link safe in case you need to update your email or cancel."
>
    <p style="margin:0 0 16px 0;">
        Your letter is now sealed for {{ $deliverySummary }}.
    </p>
    <p style="margin:0 0 16px 0;">
        Keep this private link safe. You can use it anytime before arrival to change your email address or cancel and delete your letter.
    </p>

    <x-mail.primary-button :url="$manageUrl" label="Manage your sealed letter" />

    <p style="margin:0;font-size:14px;color:#6E685F;">
        Nobody can read your letter before it arrives, including DearFuture.
    </p>
</x-mail.envelope-shell>
