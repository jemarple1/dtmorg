<?php

namespace Database\Seeders;

use App\Models\Mantra;
use App\Support\MantraCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MantraSeeder extends Seeder
{
    public function run(): void
    {
        foreach (MantraCatalog::records() as $mantra) {
            $existing = Mantra::query()->where('slug', $mantra['slug'])->first();

            Mantra::query()->updateOrCreate(
                ['slug' => $mantra['slug']],
                array_merge($mantra, [
                    'uuid' => $existing?->uuid ?? (string) Str::uuid(),
                    'is_active' => true,
                    'is_custom_option' => $mantra['is_custom_option'] ?? false,
                    'youtube_url' => $mantra['youtube_url'] ?? null,
                    'reference_url' => $mantra['reference_url'] ?? null,
                    'source_sutra' => $mantra['source_sutra'] ?? null,
                ]),
            );
        }
    }
}
