<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccountCommitmentProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        $commitment = $this->route('commitment');

        return $this->user() !== null
            && $commitment !== null
            && $commitment->user_id === $this->user()->id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'amount' => [$this->route('commitment')?->isDailyPractice() ? 'nullable' : 'required', 'integer', 'min:1', 'max:10000000'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
