<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commitment_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commitment_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('previous_total');
            $table->unsignedBigInteger('new_total');
            $table->string('reason');
            $table->timestamps();

            $table->index(['commitment_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commitment_adjustments');
    }
};
