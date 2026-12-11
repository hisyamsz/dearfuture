<?php

namespace App\Http\Controllers;

use App\Enums\LetterMood;
use App\Enums\PaperTheme;
use App\Http\Requests\StoreLetterRequest;
use App\Services\AbuseGuardService;
use App\Services\CloudinaryPhotoStorageService;
use App\Services\LetterLifecycleService;
use App\Services\LetterSchedulingService;
use App\Services\SystemSettingsService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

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
            'photoMaxCount' => (int) config('dearfuture.photos.max_count', 3),
            'photoMaxTotalBytes' => (int) config('dearfuture.photos.max_total_bytes', 10 * 1024 * 1024),
        ]);
    }

    public function store(StoreLetterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $standardPhotos = CloudinaryPhotoStorageService::normalizeUploadedFiles($request->file('photos'));
        $lockedPhotos = CloudinaryPhotoStorageService::normalizeUploadedFiles($request->file('locked_photos'));

        try {
            $this->lifecycle->createPendingLetter($validated, $standardPhotos, $lockedPhotos);
        } catch (ConnectionException|RuntimeException) {
            return back()
                ->withInput($request->except(['photos', 'locked_photos', 'locked_body', 'locked_salt', 'locked_iv']))
                ->withErrors(['photos' => 'We could not save your photos right now. Please try again in a moment.']);
        }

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
