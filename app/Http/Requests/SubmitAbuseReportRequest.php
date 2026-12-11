<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAbuseReportRequest extends FormRequest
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
        return [
            'reason' => ['required', 'in:unwanted_contact,harassment,spam,impersonation'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reason.required' => 'Please choose the reason that best describes your concern.',
            'reason.in' => 'Please choose one of the listed reasons.',
            'note.max' => 'Please keep your note under 500 characters.',
        ];
    }
}
