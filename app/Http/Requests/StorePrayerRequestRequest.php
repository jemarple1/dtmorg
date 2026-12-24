<?php

namespace App\Http\Requests;

use App\Models\Mantra;
use App\PrayerIntention;
use App\PrayerSubject;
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
        $subject = PrayerSubject::tryFrom((string) $this->input('subject_type'));

        return array_merge(Honeypot::rules(), [
            'subject_type' => ['required', Rule::enum(PrayerSubject::class)],
            'subject_name' => ['required', 'string', 'max:80'],
            'need' => ['required', 'string', 'max:40'],
            'intention_phrase' => ['required', 'string', 'max:48'],
            'description' => ['nullable', 'string', 'max:4000'],
            'has_died' => ['sometimes', 'boolean'],
            'passed_on' => [
                Rule::requiredIf(fn (): bool => $subject === PrayerSubject::Person && $this->boolean('has_died')),
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'location' => ['nullable', 'string', 'max:80'],
            'anonymous' => ['sometimes', 'boolean'],
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'recitation_goal' => ['nullable', 'integer', 'min:1', 'max:100000000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'intention' => ['nullable', Rule::enum(PrayerIntention::class)],
            'mantra_id' => ['nullable', 'exists:mantras,id'],
            'custom_mantra_name' => ['nullable', 'string', 'max:180'],
            'dedication_instructions' => ['nullable', 'string', 'max:1000'],
            'consent_to_publish' => ['accepted'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subject_type.required' => 'Please say whether this request is for a person, a place, a group, or something else.',
            'subject_name.required' => 'Please enter who or what this request is for.',
            'need.required' => 'Please enter a few words about why prayers are needed.',
            'need.max' => 'Please keep the reason to 40 characters or fewer.',
            'intention_phrase.required' => 'Please enter what you are praying for.',
            'intention_phrase.max' => 'Please keep the intention to 48 characters or fewer.',
            'passed_on.required' => 'Please enter the date they passed away.',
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
        $anonymous = $this->boolean('anonymous');

        $this->merge([
            'anonymous' => $anonymous,
            'has_died' => $this->boolean('has_died'),
            'passed_on' => $this->filled('passed_on') ? $this->input('passed_on') : null,
            'location' => $this->filled('location') ? $this->input('location') : null,
            'recitation_goal' => $this->filled('recitation_goal') ? $this->input('recitation_goal') : null,
            'mantra_id' => $this->filled('mantra_id') ? $this->input('mantra_id') : null,
            'description' => $this->filled('description') ? $this->input('description') : '',
            'name' => $anonymous ? null : $this->input('name'),
            'email' => $anonymous ? null : $this->input('email'),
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

    /**
     * @return array<string, mixed>
     */
    public function prayerData(): array
    {
        $data = $this->validated();
        $subject = PrayerSubject::from($data['subject_type']);
        $anonymous = $this->boolean('anonymous');

        $data['title'] = $data['subject_name'];
        $data['person_name'] = $subject === PrayerSubject::Person ? $data['subject_name'] : null;
        $data['intention'] = $data['intention'] ?? PrayerIntention::Other->value;
        $data['display_preference'] = $anonymous ? 'anonymous' : 'public';
        $data['passed_on'] = ($subject === PrayerSubject::Person && $this->boolean('has_died'))
            ? ($data['passed_on'] ?? null)
            : null;
        $data['location'] = ($subject->showsLocation() || ($subject === PrayerSubject::Person && $this->boolean('has_died')))
            ? ($data['location'] ?? null)
            : null;

        if ($anonymous) {
            $data['name'] = null;
            $data['email'] = null;
        }

        return $data;
    }
}
