<?php

namespace App\Http\Requests;

use App\Models\Commitment;
use Illuminate\Foundation\Http\FormRequest;

class StoreCommitmentProgressRequest extends FormRequest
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
        $commitment = $this->attributes->get('commitment');
        $daily = $commitment instanceof Commitment && $commitment->isDailyPractice();

        return [
            'amount' => [$daily ? 'nullable' : 'required', 'integer', 'min:1', 'max:10000000'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
