<?php

namespace App\Support;

class Honeypot
{
    public const FIELD = 'company_website';

    /**
     * @return array<string, list<string>>
     */
    public static function rules(): array
    {
        return [
            self::FIELD => ['nullable', 'max:0'],
        ];
    }
}
