<?php

namespace App\Http\Controllers;

use App\Enums\LetterMood;
use App\Enums\PaperTheme;
use App\Http\Requests\StoreLetterRequest;
use App\Services\AbuseGuardService;
use App\Services\LetterLifecycleService;
use App\Services\LetterSchedulingService;
use App\Services\SystemSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WriteLetterController extends Controller
{
    public function __construct(
        private readonly LetterSchedulingService $scheduling,
        private readonly SystemSettingsService $settings,
        private readonly AbuseGuardService $abuseGuard,
        private readonly LetterLifecycleService $lifecycle,
    ) {}

    public function create(Request $request): View
    {
        $selectedTheme = PaperTheme::fromQuery($request->query('theme'));

        return view('write', [
            'maintenanceMode' => $this->settings->isMaintenanceMode(),
            'turnstileSiteKey' => (string) config('dearfuture.turnstile.site_key', ''),
            'formStartedAt' => $this->abuseGuard->createFormStartedToken(),
            'selectedTheme' => $selectedTheme->value,
            'themes' => PaperTheme::options(),
            'moods' => LetterMood::labels(),
            'minDate' => $this->scheduling->minimumDeliverDate(),
            'maxDate' => $this->scheduling->maximumDeliverDate(),
            'defaultDate' => $this->scheduling->defaultDeliverDate(),
            'deliveryHours' => $this->scheduling->deliveryHourOptions(),
            'surpriseWindows' => $this->scheduling->surpriseWindowOptions(),
            'reflectionPrompts' => $this->scheduling->reflectionPrompts(),
        ]);
    }

    public function store(StoreLetterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->lifecycle->createPendingLetter($validated);

        return redirect()
            ->route('write.sent')
            ->with('sent_email', strtolower(trim((string) $validated['sender_email'])));
    }

    public function sent(): View
    {
        return view('write-sent', [
            'sentEmail' => session('sent_email'),
        ]);
    }
}
