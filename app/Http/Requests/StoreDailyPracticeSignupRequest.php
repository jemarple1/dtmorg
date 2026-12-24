<?php

namespace App\Http\Requests;

use App\Support\Honeypot;
use Illuminate\Foundation\Http\FormRequest;

class StoreDailyPracticeSignupRequest extends FormRequest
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
        return array_merge(Honeypot::rules(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'timezone' => ['nullable', 'timezone'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email so we can send the prayer list each day.',
            'email.email' => 'Please enter a valid email address.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function signupData(): array
    {
        return [
            'name' => $this->string('name')->toString(),
            'email' => $this->string('email')->toString(),
            'timezone' => $this->input('timezone', 'UTC'),
            'user_id' => $this->user()?->id,
        ];
    }
}
