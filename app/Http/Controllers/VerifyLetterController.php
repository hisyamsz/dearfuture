<?php

namespace App\Http\Controllers;

use App\Services\PreviewLetterStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifyLetterController extends Controller
{
    public function __construct(
        private readonly PreviewLetterStore $previewStore,
    ) {}

    public function show(Request $request, string $code): View
    {
        $letter = $this->previewStore->findForVerify($code, $request->query('state'));

        return view('verify', ['letter' => $letter]);
    }

    public function confirm(string $code): RedirectResponse
    {
        $this->previewStore->markAsScheduled($code);

        return redirect()->route('verify', ['code' => $code, 'state' => 'sealed']);
    }
}
