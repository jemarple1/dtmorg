<?php

namespace App\Http\Requests\Admin;

use App\MantraSection;
use App\PracticeCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMantraRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('mantras', 'slug')->ignore($this->route('mantra'))],
            'transliteration' => ['nullable', 'string', 'max:4000'],
            'description' => ['nullable', 'string', 'max:4000'],
            'tradition_notes' => ['nullable', 'string', 'max:4000'],
            'source_sutra' => ['nullable', 'string', 'max:255'],
            'reference_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255', 'regex:/^https?:\/\/((www|m)\.)?(youtube\.com|youtu\.be)\//i'],
            'section' => ['required', Rule::enum(MantraSection::class)],
            'category' => ['nullable', Rule::enum(PracticeCategory::class)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_custom_option' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
