<?php

namespace App\Http\Controllers;

use App\Services\LetterLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VerifySenderEmailController extends Controller
{
    public function __construct(
        private readonly LetterLifecycleService $lifecycle,
    ) {}

    public function show(string $code): View
    {
        return view('verify-email', $this->lifecycle->buildVerifyEmailViewData($code));
    }

    public function confirm(string $code): RedirectResponse
    {
        $this->lifecycle->confirmSenderEmailChange($code);

        return redirect()->route('verify-email', ['code' => $code]);
    }
}
