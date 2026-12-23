<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prayer_requests', function (Blueprint $table) {
            $table->string('person_name')->nullable()->after('name');
            $table->date('passed_on')->nullable()->after('person_name');
            $table->string('location')->nullable()->after('passed_on');
            $table->unsignedInteger('recitation_goal')->nullable()->after('location');
            $table->string('photo_path')->nullable()->after('recitation_goal');
        });
    }

    public function down(): void
    {
        Schema::table('prayer_requests', function (Blueprint $table) {
            $table->dropColumn([
                'person_name',
                'passed_on',
                'location',
                'recitation_goal',
                'photo_path',
            ]);
        });
    }
};
