<?php

namespace App\Http\Requests;

use App\Models\Mantra;
use App\PrayerIntention;
use App\Support\Honeypot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePrayerRequestRequest extends FormRequest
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
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'title' => ['required', 'string', 'max:160'],
            'person_name' => ['nullable', 'string', 'max:120'],
            'passed_on' => ['nullable', 'date', 'before_or_equal:today'],
            'location' => ['nullable', 'string', 'max:180'],
            'recitation_goal' => ['nullable', 'integer', 'min:1', 'max:100000000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['required', 'string', 'max:4000'],
            'intention' => ['required', Rule::enum(PrayerIntention::class)],
            'mantra_id' => ['required', 'exists:mantras,id'],
            'custom_mantra_name' => ['nullable', 'string', 'max:180'],
            'dedication_instructions' => ['nullable', 'string', 'max:1000'],
            'display_preference' => ['required', Rule::in(['anonymous', 'public'])],
            'consent_to_publish' => ['accepted'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'consent_to_publish.accepted' => 'Please consent to publication so the request can be considered for the community page.',
            'photo.image' => 'Please upload a photo as a JPG, PNG, or WebP image.',
            'photo.mimes' => 'Please upload a photo as a JPG, PNG, or WebP image.',
            'photo.max' => 'Please upload a photo smaller than 4 MB.',
            'recitation_goal.min' => 'Please enter a recitation goal of at least 1.',
            'passed_on.before_or_equal' => 'Please enter a date of passing that is today or earlier.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'person_name' => $this->filled('person_name') ? $this->input('person_name') : null,
            'passed_on' => $this->filled('passed_on') ? $this->input('passed_on') : null,
            'location' => $this->filled('location') ? $this->input('location') : null,
            'recitation_goal' => $this->filled('recitation_goal') ? $this->input('recitation_goal') : null,
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $mantra = Mantra::query()->find($this->integer('mantra_id'));

                if ($mantra?->is_custom_option && blank($this->input('custom_mantra_name'))) {
                    $validator->errors()->add('custom_mantra_name', 'Please enter the name of the requested mantra.');
                }
            },
        ];
    }
}
