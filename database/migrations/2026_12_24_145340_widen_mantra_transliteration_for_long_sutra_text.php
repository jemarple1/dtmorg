<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            $table->text('transliteration')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('mantras', function (Blueprint $table) {
            $table->string('transliteration')->nullable()->change();
        });
    }
};
