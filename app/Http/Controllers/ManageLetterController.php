<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateRecipientEmailRequest;
use App\Http\Requests\UpdateSenderEmailRequest;
use App\Services\PreviewLetterStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManageLetterController extends Controller
{
    public function __construct(
        private readonly PreviewLetterStore $previewStore,
    ) {}

    public function show(Request $request, string $code): View
    {
        $letter = $this->previewStore->findForManage(
            code: $code,
            modeOverride: $request->query('mode'),
            surpriseOverride: $request->boolean('surprise'),
        );

        return view('manage', ['letter' => $letter]);
    }

    public function updateRecipient(UpdateRecipientEmailRequest $request, string $code): RedirectResponse
    {
        $recipientEmail = (string) $request->validated('recipient_email');
        $this->previewStore->updateRecipientEmail($code, $recipientEmail);

        return back()->with(
            'status_notice',
            'Recipient email updated. The sealed letter will arrive at '.$recipientEmail.'.'
        );
    }

    public function updateSender(UpdateSenderEmailRequest $request, string $code): RedirectResponse
    {
        $newSenderEmail = (string) $request->validated('new_sender_email');

        return back()->with(
            'status_notice',
            'We sent a confirmation link to '.$newSenderEmail.'. Your current email stays active until you confirm the new one.'
        );
    }

    public function cancel(string $code): RedirectResponse
    {
        $this->previewStore->delete($code);

        return redirect()->route('manage', ['code' => $code])
            ->with('status_deleted', 'Your letter and all of its private links have been permanently deleted.');
    }
}
