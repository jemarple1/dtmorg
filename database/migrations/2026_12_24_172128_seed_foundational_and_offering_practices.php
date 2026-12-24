<?php

use App\Support\PracticeCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('mantras')->update(['category' => 'mantra']);

        foreach (PracticeCatalog::records() as $practice) {
            $existing = DB::table('mantras')->where('slug', $practice['slug'])->first();

            $values = [
                'name' => $practice['name'],
                'transliteration' => $practice['transliteration'],
                'description' => $practice['description'],
                'tradition_notes' => $practice['tradition_notes'],
                'section' => $practice['section']->value,
                'category' => $practice['category']->value,
                'is_custom_option' => false,
                'is_website_supplied' => true,
                'is_active' => true,
                'sort_order' => $practice['sort_order'],
                'updated_at' => $now,
            ];

            if ($existing) {
                DB::table('mantras')->where('id', $existing->id)->update($values);

                continue;
            }

            DB::table('mantras')->insert([
                ...$values,
                'uuid' => (string) Str::uuid(),
                'slug' => $practice['slug'],
                'created_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('mantras')->whereIn('slug', PracticeCatalog::slugs())->delete();
    }
};
