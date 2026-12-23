<?php

use App\Support\MantraCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach (MantraCatalog::records() as $mantra) {
            $existing = DB::table('mantras')->where('slug', $mantra['slug'])->first();

            $values = [
                'name' => $mantra['name'],
                'transliteration' => $mantra['transliteration'],
                'description' => $mantra['description'],
                'tradition_notes' => $mantra['tradition_notes'],
                'source_sutra' => $mantra['source_sutra'] ?? null,
                'reference_url' => $mantra['reference_url'] ?? null,
                'youtube_url' => $mantra['youtube_url'] ?? null,
                'section' => $mantra['section']->value,
                'is_custom_option' => $mantra['is_custom_option'] ?? false,
                'is_active' => true,
                'sort_order' => $mantra['sort_order'],
                'updated_at' => $now,
            ];

            if ($existing) {
                DB::table('mantras')->where('id', $existing->id)->update($values);

                continue;
            }

            DB::table('mantras')->insert([
                ...$values,
                'uuid' => (string) Str::uuid(),
                'slug' => $mantra['slug'],
                'created_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('mantras')->whereIn('slug', MantraCatalog::slugs())->delete();
    }
};
