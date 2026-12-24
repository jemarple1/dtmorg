<?php

namespace App\Http\Requests;

use App\DedicationVisibility;
use App\Models\Mantra;
use App\Support\Honeypot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePracticeDedicationRequest extends FormRequest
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
            'custom_mantra_name' => ['nullable', 'string', 'max:180'],
            'recitation_count' => ['nullable', 'integer', 'min:1', 'max:10000000'],
            'message' => ['nullable', 'string', 'max:500'],
            'name' => ['nullable', 'string', 'max:120'],
            'visibility' => ['required', Rule::enum(DedicationVisibility::class)],
        ]);
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $practice = $this->route('mantra');

                if (! $practice instanceof Mantra) {
                    return;
                }

                if ($practice->is_custom_option && blank($this->input('custom_mantra_name'))) {
                    $validator->errors()->add('custom_mantra_name', 'Please enter the mantra you practiced.');
                }

                if ($this->input('visibility') === DedicationVisibility::Named->value && blank($this->input('name'))) {
                    $validator->errors()->add('name', 'Please enter the name you wish to share, or dedicate anonymously.');
                }
            },
        ];
    }
}
