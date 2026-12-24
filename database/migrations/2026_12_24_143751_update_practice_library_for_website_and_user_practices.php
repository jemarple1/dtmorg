<?php

use App\MantraSection;
use App\Support\MantraCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            $table->text('transliteration')->nullable()->change();
        });

        Schema::table('mantras', function (Blueprint $table) {
            if (! Schema::hasColumn('mantras', 'is_website_supplied')) {
                $table->boolean('is_website_supplied')->default(false)->after('is_custom_option');
            }

            if (! Schema::hasColumn('mantras', 'custom_practice_id')) {
                $table->foreignId('custom_practice_id')->nullable()->unique()->after('is_website_supplied')->constrained()->nullOnDelete();
            }
        });

        Schema::table('custom_practices', function (Blueprint $table) {
            if (! Schema::hasColumn('custom_practices', 'requires_transmission')) {
                $table->boolean('requires_transmission')->default(false)->after('practice_text');
            }
        });

        $now = now();

        DB::table('mantras')
            ->whereIn('slug', MantraCatalog::retiredSlugs())
            ->update([
                'is_active' => false,
                'is_website_supplied' => false,
                'updated_at' => $now,
            ]);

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
                'is_website_supplied' => true,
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

        $practices = DB::table('custom_practices')->where('is_active', true)->get();

        foreach ($practices as $practice) {
            $existing = DB::table('mantras')->where('custom_practice_id', $practice->id)->first();

            if ($existing) {
                continue;
            }

            $slugBase = 'practice-'.$practice->slug;
            $slug = $slugBase;
            $suffix = 1;

            while (DB::table('mantras')->where('slug', $slug)->exists()) {
                $slug = $slugBase.'-'.$suffix;
                $suffix++;
            }

            DB::table('mantras')->insert([
                'uuid' => (string) Str::uuid(),
                'name' => $practice->title,
                'slug' => $slug,
                'transliteration' => $practice->practice_text,
                'description' => $practice->description,
                'tradition_notes' => $practice->requires_transmission
                    ? 'This user-generated practice may require transmission from a qualified teacher.'
                    : 'This user-generated practice was shared by a member of the community.',
                'section' => $practice->requires_transmission ? MantraSection::Transmission->value : MantraSection::Open->value,
                'is_custom_option' => false,
                'is_website_supplied' => false,
                'custom_practice_id' => $practice->id,
                'is_active' => true,
                'sort_order' => 50,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            if (Schema::hasColumn('mantras', 'custom_practice_id')) {
                $table->dropConstrainedForeignId('custom_practice_id');
            }

            if (Schema::hasColumn('mantras', 'is_website_supplied')) {
                $table->dropColumn('is_website_supplied');
            }
        });

        Schema::table('custom_practices', function (Blueprint $table) {
            if (Schema::hasColumn('custom_practices', 'requires_transmission')) {
                $table->dropColumn('requires_transmission');
            }
        });
    }
};
