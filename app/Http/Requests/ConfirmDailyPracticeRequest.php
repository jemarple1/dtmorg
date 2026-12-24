<?php

namespace App\Http\Requests;

use App\Models\Commitment;
use Illuminate\Foundation\Http\FormRequest;

class ConfirmDailyPracticeRequest extends FormRequest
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
        $commitment = $this->route('commitment');
        $daily = $commitment instanceof Commitment && $commitment->isDailyPractice();

        return [
            'amount' => [$daily ? 'nullable' : 'required', 'integer', 'min:1', 'max:10000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Please confirm how many mantras you recited.',
            'amount.min' => 'Please enter at least 1 recitation.',
        ];
    }
}
