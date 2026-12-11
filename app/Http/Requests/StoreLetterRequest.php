<?php

namespace App\Http\Requests;

use App\Enums\LetterMood;
use App\Enums\PaperTheme;
use App\Enums\RecipientMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isSomeoneElse = $this->input('recipient_mode') === RecipientMode::SomeoneElse->value;
        $isExactDate = $this->input('schedule_mode') === 'exact';
        $usesSecretPhrase = $this->boolean('use_secret_phrase');

        return [
            'sender_email' => ['required', 'email:rfc'],
            'recipient_mode' => ['required', Rule::enum(RecipientMode::class)],
            'sender_name' => [$isSomeoneElse ? 'required' : 'nullable', 'string', 'max:120'],
            'recipient_email' => [$isSomeoneElse ? 'required' : 'nullable', 'email:rfc'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'letter_title' => ['nullable', 'string', 'max:160'],
            'letter_body' => [$usesSecretPhrase ? 'nullable' : 'required', 'string', 'max:20000'],
            'locked_body' => [$usesSecretPhrase ? 'required' : 'nullable', 'string'],
            'locked_salt' => [$usesSecretPhrase ? 'required' : 'nullable', 'string'],
            'locked_iv' => [$usesSecretPhrase ? 'required' : 'nullable', 'string'],
            'paper_theme' => ['required', Rule::enum(PaperTheme::class)],
            'schedule_mode' => ['required', 'in:exact,surprise'],
            'deliver_date' => [$isExactDate ? 'required' : 'nullable', 'date', 'after:today'],
            'surprise_window' => [$isExactDate ? 'nullable' : 'required', 'string', 'max:120'],
            'delivery_hour' => ['required', 'regex:/^([01]\d|2[0-3]):00$/'],
            'timezone' => ['required', 'string', 'max:80'],
            'mood' => ['nullable', Rule::enum(LetterMood::class)],
            'reflection_prompt' => ['nullable', 'string', 'max:240'],
            'reflection_answer' => ['nullable', 'string', 'max:1000'],
            'use_secret_phrase' => ['nullable', 'boolean'],
            'secret_phrase_hint' => ['nullable', 'string', 'max:160'],
        ];
    }

    /**
     * Plain everyday English validation messages free of technical jargon.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sender_email.required' => 'Please enter your email address so we can send your confirmation link.',
            'sender_email.email' => 'That does not look like a valid email address.',
            'sender_name.required' => 'Please include your name when writing to someone else.',
            'recipient_email.required' => 'Please enter the recipient email address.',
            'recipient_email.email' => 'Please enter a valid recipient email address.',
            'letter_body.required' => 'Write a few words before sealing your letter.',
            'locked_body.required' => 'Please lock your letter with your secret phrase before sending.',
            'deliver_date.required' => 'Choose a delivery date starting tomorrow or later.',
            'deliver_date.after' => 'Choose a delivery date starting tomorrow or later.',
            'surprise_window.required' => 'Please choose a surprise delivery window.',
            'delivery_hour.regex' => 'Please pick a valid arrival hour.',
        ];
    }

    /**
     * Local honeypot fallback when Cloudflare Turnstile keys are absent.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('website_url')) {
                    $validator->errors()->add(
                        'letter_body',
                        'Please wait a moment and try sealing your letter again.'
                    );
                }
            },
        ];
    }
}
