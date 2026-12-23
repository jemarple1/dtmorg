<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            $table->string('section')->default('open')->after('tradition_notes');
            $table->index(['is_active', 'section', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'section', 'sort_order']);
            $table->dropColumn('section');
        });
    }
};
