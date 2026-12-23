<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_practice_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_practice_id')->constrained()->cascadeOnDelete();
            $table->string('liker_key', 80);
            $table->timestamps();

            $table->unique(['custom_practice_id', 'liker_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_practice_likes');
    }
};
