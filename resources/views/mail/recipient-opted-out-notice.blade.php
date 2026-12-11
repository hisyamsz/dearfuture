<x-mail.envelope-shell
    heading="Your letter could not be delivered to the recipient"
    preheader="The recipient chose not to receive DearFuture letters."
>
    <p style="margin:0 0 16px 0;">
        We held back delivery of your scheduled letter ({{ $referenceCode }}) to its recipient because that email address has asked not to receive letters from DearFuture.
    </p>
    <p style="margin:0;font-size:14px;color:#6E685F;">
        If you also wrote a copy to yourself, your own letter link is sent separately.
    </p>
</x-mail.envelope-shell>
