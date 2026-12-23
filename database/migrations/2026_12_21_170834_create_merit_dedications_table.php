<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merit_dedications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prayer_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('commitment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('mantra_id')->constrained()->restrictOnDelete();
            $table->string('custom_mantra_name')->nullable();
            $table->unsignedBigInteger('recitation_count');
            $table->text('message')->nullable();
            $table->string('name')->nullable();
            $table->string('visibility')->default('anonymous');
            $table->timestamps();

            $table->index(['prayer_request_id', 'created_at']);
            $table->index('mantra_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merit_dedications');
    }
};
