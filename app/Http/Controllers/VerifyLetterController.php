<?php

namespace App\Http\Controllers;

use App\Services\LetterLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VerifyLetterController extends Controller
{
    public function __construct(
        private readonly LetterLifecycleService $lifecycle,
    ) {}

    public function show(string $code): View
    {
        return view('verify', [
            'letter' => $this->lifecycle->buildVerifyViewData($code),
        ]);
    }

    public function confirm(string $code): RedirectResponse
    {
        $this->lifecycle->confirmVerification($code);

        return redirect()->route('verify', ['code' => $code]);
    }
}
