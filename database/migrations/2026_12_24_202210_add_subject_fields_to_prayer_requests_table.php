<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prayer_requests', function (Blueprint $table) {
            $table->string('subject_type')->nullable()->after('title');
            $table->string('need', 40)->nullable()->after('subject_type');
            $table->string('intention_phrase', 48)->nullable()->after('intention');
        });
    }

    public function down(): void
    {
        Schema::table('prayer_requests', function (Blueprint $table) {
            $table->dropColumn(['subject_type', 'need', 'intention_phrase']);
        });
    }
};
