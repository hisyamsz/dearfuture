<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DearFutureController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function write(Request $request): View
    {
        $allowedThemes = ['classic-ivory', 'midnight-ink', 'botanical-sage', 'vintage-postcard'];
        $selectedTheme = $request->query('theme', 'classic-ivory');
        if (! in_array($selectedTheme, $allowedThemes, true)) {
            $selectedTheme = 'classic-ivory';
        }

        return view('write', [
            'selectedTheme' => $selectedTheme,
            'minDate' => now()->addDay()->format('Y-m-d'),
            'maxDate' => now()->addYears(10)->format('Y-m-d'),
            'defaultDate' => now()->addYear()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Local honeypot fallback when Turnstile keys are absent
        if ($request->filled('website_url')) {
            return back()->withErrors([
                'letter_body' => 'Please wait a moment and try sealing your letter again.',
            ]);
        }

        $rules = [
            'sender_email' => ['required', 'email:rfc'],
            'recipient_mode' => ['required', 'in:myself,someone_else'],
            'sender_name' => [$request->input('recipient_mode') === 'someone_else' ? 'required' : 'nullable', 'string', 'max:120'],
            'recipient_email' => [$request->input('recipient_mode') === 'someone_else' ? 'required' : 'nullable', 'email:rfc'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'letter_title' => ['nullable', 'string', 'max:160'],
            'letter_body' => ['required', 'string', 'max:20000'],
            'paper_theme' => ['required', 'in:classic-ivory,midnight-ink,botanical-sage,vintage-postcard'],
            'schedule_mode' => ['required', 'in:exact,surprise'],
            'deliver_date' => [$request->input('schedule_mode') === 'exact' ? 'required' : 'nullable', 'date', 'after:today'],
            'surprise_window' => [$request->input('schedule_mode') === 'surprise' ? 'required' : 'nullable', 'string'],
            'delivery_hour' => ['required', 'string'],
            'timezone' => ['required', 'string', 'max:80'],
            'mood' => ['nullable', 'string', 'max:40'],
            'reflection_prompt' => ['nullable', 'string', 'max:240'],
            'reflection_answer' => ['nullable', 'string', 'max:1000'],
            'use_secret_phrase' => ['nullable', 'boolean'],
            'secret_phrase_hint' => ['nullable', 'string', 'max:160'],
        ];

        $messages = [
            'sender_email.required' => 'Please enter your email address so we can send your confirmation link.',
            'sender_email.email' => 'That does not look like a valid email address.',
            'sender_name.required' => 'Please include your name when writing to someone else.',
            'recipient_email.required' => 'Please enter the recipient email address.',
            'letter_body.required' => 'Write a few words before sealing your letter.',
            'deliver_date.after' => 'Choose a delivery date starting tomorrow or later.',
        ];

        $validated = $request->validate($rules, $messages);

        $code = 'letter-'.substr(md5((string) microtime(true)), 0, 10);

        session()->put("dearfuture.preview.{$code}", [
            'code' => $code,
            'status' => 'pending_verification',
            'sender_email' => $validated['sender_email'],
            'recipient_mode' => $validated['recipient_mode'],
            'sender_name' => $validated['sender_name'] ?? null,
            'recipient_email' => $validated['recipient_mode'] === 'someone_else'
                ? $validated['recipient_email']
                : $validated['sender_email'],
            'recipient_name' => $validated['recipient_name'] ?? null,
            'paper_theme' => $validated['paper_theme'],
            'schedule_mode' => $validated['schedule_mode'],
            'deliver_date' => $validated['deliver_date'] ?? null,
            'surprise_window' => $validated['surprise_window'] ?? 'Between 6 and 12 months from today',
            'delivery_hour' => $validated['delivery_hour'],
            'timezone' => $validated['timezone'],
            'has_secret_phrase' => (bool) ($validated['use_secret_phrase'] ?? false),
            'created_at' => now()->format('M j, Y'),
        ]);

        return redirect()->route('verify', ['code' => $code]);
    }

    public function verify(Request $request, string $code): View
    {
        $record = session()->get("dearfuture.preview.{$code}", [
            'code' => $code,
            'status' => $request->query('state') === 'sealed' ? 'scheduled' : 'pending_verification',
            'sender_email' => 'alex@example.com',
            'recipient_mode' => 'myself',
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => 'exact',
            'deliver_date' => now()->addYears(3)->format('Y-m-d'),
            'surprise_window' => 'Between 6 and 12 months from today',
            'delivery_hour' => '08:00',
            'timezone' => 'America/New_York',
            'has_secret_phrase' => false,
            'created_at' => now()->format('M j, Y'),
        ]);

        if ($request->query('state') === 'expired') {
            $record['status'] = 'expired';
        }

        return view('verify', ['letter' => $record]);
    }

    public function confirmVerify(string $code): RedirectResponse
    {
        $record = session()->get("dearfuture.preview.{$code}");
        if (is_array($record)) {
            $record['status'] = 'scheduled';
            session()->put("dearfuture.preview.{$code}", $record);
        }

        return redirect()->route('verify', ['code' => $code, 'state' => 'sealed']);
    }

    public function manage(Request $request, string $code): View
    {
        $record = session()->get("dearfuture.preview.{$code}", [
            'code' => $code,
            'status' => 'scheduled',
            'sender_email' => 'alex@example.com',
            'recipient_mode' => $request->query('mode') === 'someone_else' ? 'someone_else' : 'myself',
            'recipient_email' => $request->query('mode') === 'someone_else' ? 'maya@example.com' : 'alex@example.com',
            'recipient_name' => $request->query('mode') === 'someone_else' ? 'Maya' : null,
            'paper_theme' => 'classic-ivory',
            'schedule_mode' => $request->query('surprise') ? 'surprise' : 'exact',
            'deliver_date' => '2029-10-14',
            'surprise_window' => 'Between 6 and 12 months from today',
            'delivery_hour' => '08:00',
            'timezone' => 'UTC',
            'has_secret_phrase' => false,
        ]);

        return view('manage', ['letter' => $record]);
    }

    public function updateManage(Request $request, string $code): RedirectResponse
    {
        $action = $request->input('action');

        if ($action === 'cancel') {
            session()->forget("dearfuture.preview.{$code}");
            return redirect()->route('manage', ['code' => $code])
                ->with('status_deleted', 'Your letter and all of its private links have been permanently deleted.');
        }

        if ($action === 'update_recipient') {
            $request->validate(['recipient_email' => ['required', 'email:rfc']]);
            return back()->with('status_notice', 'Recipient email updated. The sealed letter will arrive at '.$request->input('recipient_email').'.');
        }

        if ($action === 'update_sender') {
            $request->validate(['new_sender_email' => ['required', 'email:rfc']]);
            return back()->with('status_notice', 'We sent a confirmation link to '.$request->input('new_sender_email').'. Your current email stays active until you confirm the new one.');
        }

        return back();
    }

    public function open(Request $request, string $code): View
    {
        $allowedThemes = ['classic-ivory', 'midnight-ink', 'botanical-sage', 'vintage-postcard'];
        $themeOverride = $request->query('theme');
        $theme = in_array($themeOverride, $allowedThemes, true) ? $themeOverride : 'classic-ivory';

        $state = match ($code) {
            'sample-countdown' => 'countdown',
            'sample-surprise' => 'surprise',
            'sample-secret-phrase' => 'secret_phrase',
            default => 'ready',
        };

        $role = $request->query('role', 'self');
        $greeting = match ($role) {
            'recipient' => 'A letter for you from Alex',
            'sender' => 'Your letter to Maya has arrived',
            default => 'A letter from your past self',
        };

        return view('open', [
            'code' => $code,
            'state' => $state,
            'theme' => $theme,
            'role' => $role,
            'greeting' => $greeting,
            'deliverAtIso' => now()->addYears(2)->addMonths(4)->addDays(11)->toIso8601String(),
        ]);
    }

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

    public function submitReport(Request $request, string $code): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'reason.required' => 'Please choose the reason that best describes your concern.',
        ]);

        return redirect()->route('report', ['code' => $code])
            ->with('reported', true);
    }

    public function howItWorks(): View
    {
        return view('how-it-works');
    }

    public function privacy(): View
    {
        return view('privacy');
    }
}
