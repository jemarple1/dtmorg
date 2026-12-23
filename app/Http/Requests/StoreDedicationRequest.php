<?php

namespace App\Http\Requests;

use App\DedicationVisibility;
use App\Models\Mantra;
use App\Support\Honeypot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDedicationRequest extends FormRequest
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
            'mantra_id' => ['required', 'exists:mantras,id'],
            'custom_mantra_name' => ['nullable', 'string', 'max:180'],
            'recitation_count' => ['required', 'integer', 'min:1', 'max:10000000'],
            'message' => ['nullable', 'string', 'max:500'],
            'name' => ['nullable', 'string', 'max:120'],
            'visibility' => ['required', Rule::enum(DedicationVisibility::class)],
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $mantra = Mantra::query()->find($this->integer('mantra_id'));

                if ($mantra?->is_custom_option && blank($this->input('custom_mantra_name'))) {
                    $validator->errors()->add('custom_mantra_name', 'Please enter the mantra you practiced.');
                }

                if ($this->input('visibility') === DedicationVisibility::Named->value && blank($this->input('name'))) {
                    $validator->errors()->add('name', 'Please enter the name you wish to share, or dedicate anonymously.');
                }
            },
        ];
    }
}
