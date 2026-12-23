<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Dedicate the Merit',
            'contact_email' => 'hello@dedicatethemerit.org',
            'prayer_email_interval_hours' => '48',
            'yearly_mantra_goal' => '1080000',
            'reminder_intro' => 'Your practice awaits.',
            'dedication_statement' => 'Through this virtue, may all beings attain happiness and the causes of happiness. May they be free from suffering and the causes of suffering.',
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
