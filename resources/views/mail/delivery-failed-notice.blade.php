<x-mail.envelope-shell
    heading="We could not deliver your letter"
    preheader="Delivery to the email address did not go through."
>
    <p style="margin:0 0 16px 0;">
        We tried several times to deliver your scheduled letter ({{ $referenceCode }}), but the email could not be delivered.
    </p>
    <p style="margin:0;font-size:14px;color:#6E685F;">
        Your letter remains sealed and protected.
    </p>
</x-mail.envelope-shell>
