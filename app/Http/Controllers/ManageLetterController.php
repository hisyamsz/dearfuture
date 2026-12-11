<?php

namespace App\Http\Controllers;

use App\Enums\AccessLinkRole;
use App\Enums\RecipientMode;
use App\Http\Requests\UpdateRecipientEmailRequest;
use App\Http\Requests\UpdateSenderEmailRequest;
use App\Policies\LetterAccessPolicy;
use App\Services\AccessLinkService;
use App\Services\LetterLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ManageLetterController extends Controller
{
    public function __construct(
        private readonly AccessLinkService $accessLinks,
        private readonly LetterLifecycleService $lifecycle,
        private readonly LetterAccessPolicy $policy,
    ) {}

    public function show(string $code): View
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [AccessLinkRole::Manage], excludeSecretContent: true);
        abort_unless($link->letter !== null && $this->policy->manage($link), 403);

        return view('manage', [
            'letter' => $this->lifecycle->buildManageViewData($link->letter, $code),
        ]);
    }

    public function countdown(string $code): View|RedirectResponse
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [AccessLinkRole::Manage], excludeSecretContent: true);
        abort_unless($link->letter !== null && $this->policy->manage($link), 403);

        if ($link->letter->isReadyToOpen()) {
            return redirect()->route('manage', ['code' => $code]);
        }

        return view('open', $this->lifecycle->buildCountdownViewData($link->letter));
    }

    public function canceled(): View
    {
        return view('manage', [
            'letter' => null,
        ]);
    }

    public function updateRecipient(UpdateRecipientEmailRequest $request, string $code): RedirectResponse
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [AccessLinkRole::Manage], excludeSecretContent: true);
        abort_unless(
            $link->letter !== null
                && $this->policy->mutateScheduled($link)
                && $link->letter->recipient_mode === RecipientMode::SomeoneElse,
            403,
        );

        $rawEmail = (string) $request->validated('recipient_email');
        $error = $this->lifecycle->updateRecipientEmail($link->letter, $rawEmail);

        if ($error !== null) {
            return back()->withInput()->withErrors(['recipient_email' => $error]);
        }

        return back()->with(
            'status_notice',
            'Recipient email updated. The sealed letter will arrive at '.strtolower(trim($rawEmail)).'.',
        );
    }

    public function updateSender(UpdateSenderEmailRequest $request, string $code): RedirectResponse
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [AccessLinkRole::Manage], excludeSecretContent: true);
        abort_unless($link->letter !== null && $this->policy->mutateScheduled($link), 403);

        $rawEmail = (string) $request->validated('new_sender_email');
        $error = $this->lifecycle->requestSenderEmailChange($link->letter, $rawEmail);

        if ($error !== null) {
            return back()->withInput()->withErrors(['new_sender_email' => $error]);
        }

        return back()->with(
            'status_notice',
            'We sent a confirmation link to '.strtolower(trim($rawEmail)).'. Your current email stays active until you confirm the new one.',
        );
    }

    public function cancel(string $code): RedirectResponse
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [AccessLinkRole::Manage], excludeSecretContent: true);
        abort_unless($link->letter !== null && $this->policy->mutateScheduled($link), 403);

        $this->lifecycle->deleteLetterWithPhotos($link->letter);

        return redirect()
            ->route('manage.canceled')
            ->with('status_deleted', 'Your letter and all of its private links have been permanently deleted.');
    }
}
