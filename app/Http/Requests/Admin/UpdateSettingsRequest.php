<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email'],
            'yearly_mantra_goal' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'prayer_email_interval_hours' => ['required', 'integer', 'min:12', 'max:336'],
            'reminder_intro' => ['nullable', 'string', 'max:1000'],
            'dedication_statement' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
