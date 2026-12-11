<?php

namespace App\Http\Controllers;

use App\Enums\AbuseReportStatus;
use App\Enums\AccessLinkRole;
use App\Http\Requests\SubmitAbuseReportRequest;
use App\Models\AbuseReport;
use App\Models\OptOutEmail;
use App\Services\AccessLinkService;
use App\Services\EmailPrivacyService;
use App\Services\LetterEncryptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecipientSafetyController extends Controller
{
    public function __construct(
        private readonly AccessLinkService $accessLinks,
        private readonly LetterEncryptionService $encryption,
        private readonly EmailPrivacyService $emailPrivacy,
    ) {}

    public function preferences(string $code): View
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [
            AccessLinkRole::OptOut,
            AccessLinkRole::RecipientOpen,
            AccessLinkRole::Report,
        ], excludeSecretContent: true);

        abort_if($link->letter === null, 404);

        $recipientEmail = $this->encryption->decryptEmail($link->letter->recipient_email_encrypted);

        return view('preferences', [
            'code' => $code,
            'maskedEmail' => $this->emailPrivacy->maskEmailForAdmin($recipientEmail),
        ]);
    }

    public function confirmPreferences(string $code): RedirectResponse
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [
            AccessLinkRole::OptOut,
            AccessLinkRole::RecipientOpen,
            AccessLinkRole::Report,
        ], excludeSecretContent: true);

        abort_if($link->letter === null, 404);

        $letter = $link->letter;
        $recipientEmail = $this->encryption->decryptEmail($letter->recipient_email_encrypted);

        OptOutEmail::query()->updateOrCreate(
            ['email_hash' => $letter->recipient_email_hash],
            [
                'masked_email' => $this->emailPrivacy->maskEmailForAdmin($recipientEmail),
                'opted_out_at' => now('UTC'),
            ],
        );

        return redirect()
            ->route('preferences', ['code' => $code])
            ->with('opted_out', true);
    }

    public function report(string $code): View
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [
            AccessLinkRole::Report,
            AccessLinkRole::RecipientOpen,
        ], excludeSecretContent: true);

        abort_if($link->letter === null, 404);

        return view('report', [
            'code' => $code,
        ]);
    }

    public function submitReport(SubmitAbuseReportRequest $request, string $code): RedirectResponse
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [
            AccessLinkRole::Report,
            AccessLinkRole::RecipientOpen,
        ], excludeSecretContent: true);

        abort_if($link->letter === null, 404);

        $letter = $link->letter;
        $validated = $request->validated();

        AbuseReport::query()->create([
            'letter_id' => $letter->id,
            'letter_reference_code' => $letter->reference_code,
            'reporter_email_hash' => $letter->recipient_email_hash,
            'sender_email_hash' => $letter->sender_email_hash,
            'reason' => (string) $validated['reason'],
            'note' => filled($validated['note'] ?? null) ? trim((string) $validated['note']) : null,
            'status' => AbuseReportStatus::Open,
        ]);

        return redirect()
            ->route('report', ['code' => $code])
            ->with('reported', true);
    }
}
