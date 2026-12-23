<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LinkCommitmentAccumulationRequest extends FormRequest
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
            'prayer_request_id' => ['required', 'integer', 'exists:prayer_requests,id'],
            'recitation_count' => ['required', 'integer', 'min:1', 'max:10000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'prayer_request_id.required' => 'Please choose a prayer request to link these accumulations to.',
            'recitation_count.required' => 'Please enter how many recitations to link.',
            'recitation_count.min' => 'Please enter at least 1 recitation.',
        ];
    }
}
