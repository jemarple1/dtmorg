<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            if (! Schema::hasColumn('mantras', 'category')) {
                $table->string('category')->default('mantra')->after('section');
            }
        });

        DB::table('mantras')
            ->where(function ($query): void {
                $query->whereNull('category')->orWhere('category', '');
            })
            ->update([
                'category' => 'mantra',
            ]);
    }

    public function down(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            if (Schema::hasColumn('mantras', 'category')) {
                $table->dropColumn('category');
            }
        });
    }
};
