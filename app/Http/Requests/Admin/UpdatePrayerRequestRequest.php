<?php

namespace App\Http\Requests\Admin;

use App\PrayerIntention;
use App\PrayerRequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePrayerRequestRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:160'],
            'need' => ['nullable', 'string', 'max:40'],
            'intention_phrase' => ['nullable', 'string', 'max:48'],
            'person_name' => ['nullable', 'string', 'max:120'],
            'passed_on' => ['nullable', 'date', 'before_or_equal:today'],
            'location' => ['nullable', 'string', 'max:180'],
            'recitation_goal' => ['nullable', 'integer', 'min:1', 'max:100000000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['nullable', 'string', 'max:4000'],
            'intention' => ['required', Rule::enum(PrayerIntention::class)],
            'mantra_id' => ['nullable', 'exists:mantras,id'],
            'custom_mantra_name' => ['nullable', 'string', 'max:180'],
            'dedication_instructions' => ['nullable', 'string', 'max:1000'],
            'display_preference' => ['required', Rule::in(['anonymous', 'public'])],
            'status' => ['required', Rule::enum(PrayerRequestStatus::class)],
            'is_featured' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'need' => $this->filled('need') ? $this->input('need') : null,
            'intention_phrase' => $this->filled('intention_phrase') ? $this->input('intention_phrase') : null,
            'description' => $this->filled('description') ? $this->input('description') : '',
            'person_name' => $this->filled('person_name') ? $this->input('person_name') : null,
            'passed_on' => $this->filled('passed_on') ? $this->input('passed_on') : null,
            'location' => $this->filled('location') ? $this->input('location') : null,
            'recitation_goal' => $this->filled('recitation_goal') ? $this->input('recitation_goal') : null,
        ]);
    }
}
