<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitAbuseReportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecipientSafetyController extends Controller
{
    public function preferences(string $code): View
    {
        return view('preferences', ['code' => $code]);
    }

    public function confirmPreferences(string $code): RedirectResponse
    {
        return redirect()->route('preferences', ['code' => $code])
            ->with('opted_out', true);
    }

    public function report(string $code): View
    {
        return view('report', ['code' => $code]);
    }

    public function submitReport(SubmitAbuseReportRequest $request, string $code): RedirectResponse
    {
        $request->validated();

        return redirect()->route('report', ['code' => $code])
            ->with('reported', true);
    }
}
