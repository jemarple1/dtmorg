<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            $table->string('source_sutra')->nullable()->after('tradition_notes');
            $table->string('reference_url')->nullable()->after('source_sutra');
            $table->string('youtube_url')->nullable()->after('reference_url');
        });
    }

    public function down(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            $table->dropColumn(['source_sutra', 'reference_url', 'youtube_url']);
        });
    }
};
