<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prayer_request_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prayer_request_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('mime', 50);
            $table->longText('data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_request_photos');
    }
};
