<?php

namespace App\Http\Requests;

use App\Models\Mantra;
use App\ReminderFrequency;
use App\Support\Honeypot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCommitmentRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:255'],
            'mantra_id' => ['required', 'exists:mantras,id'],
            'custom_mantra_name' => ['nullable', 'string', 'max:180'],
            'amount_preset' => ['required', Rule::in(['100', '1000', '10000', '100000', '1000000'])],
            'starts_on' => ['required', 'date', 'after_or_equal:today'],
            'timeframe' => ['required', Rule::in(['7', '14', '21', '30', '49', '90', '180', '365'])],
            'reminder_time' => ['nullable', 'date_format:H:i'],
            'timezone' => ['required', 'timezone'],
            'dedication_intention' => ['nullable', 'string', 'max:1000'],
            'receive_prayer_requests' => ['sometimes', 'boolean'],
            'prayer_request_id' => ['nullable', 'exists:prayer_requests,id'],
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $mantra = Mantra::query()->find($this->integer('mantra_id'));

                if ($mantra?->is_custom_option && blank($this->input('custom_mantra_name'))) {
                    $validator->errors()->add('custom_mantra_name', 'Please enter the name of your mantra.');
                }

                if ($mantra && ! $mantra->is_active) {
                    $validator->errors()->add('mantra_id', 'Please choose an available mantra.');
                }
            },
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function commitmentData(): array
    {
        $starts = $this->date('starts_on');
        $ends = $starts->copy()->addDays(((int) $this->input('timeframe')) - 1);
        $target = (int) $this->input('amount_preset');

        return [
            'name' => $this->input('name'),
            'email' => $this->string('email')->toString(),
            'mantra_id' => $this->integer('mantra_id'),
            'custom_mantra_name' => $this->input('custom_mantra_name'),
            'target_count' => $target,
            'starts_on' => $starts->toDateString(),
            'ends_on' => $ends->toDateString(),
            'timezone' => $this->input('timezone'),
            'reminder_frequency' => ReminderFrequency::Daily->value,
            'reminder_interval_days' => null,
            'reminder_time' => $this->input('reminder_time', '08:00'),
            'dedication_intention' => $this->input('dedication_intention'),
            'receive_prayer_requests' => $this->boolean('receive_prayer_requests', true),
            'prayer_request_id' => $this->input('prayer_request_id'),
            'user_id' => $this->user()?->id,
        ];
    }
}
