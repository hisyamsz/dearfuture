<?php

namespace App\Http\Controllers;

use App\Enums\LetterMood;
use App\Enums\PaperTheme;
use App\Http\Requests\StoreLetterRequest;
use App\Services\LetterSchedulingService;
use App\Services\PreviewLetterStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WriteLetterController extends Controller
{
    public function __construct(
        private readonly LetterSchedulingService $scheduling,
        private readonly PreviewLetterStore $previewStore,
    ) {}

    public function create(Request $request): View
    {
        $selectedTheme = PaperTheme::fromQuery($request->query('theme'));

        return view('write', [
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
        $letter = $this->previewStore->createFromSubmission($request->validated());

        return redirect()->route('verify', ['code' => $letter['code']]);
    }
}
