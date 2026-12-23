<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('intention');
            $table->foreignId('mantra_id')->nullable()->constrained()->nullOnDelete();
            $table->string('custom_mantra_name')->nullable();
            $table->text('dedication_instructions')->nullable();
            $table->string('name')->nullable();
            $table->text('email')->nullable();
            $table->string('display_preference')->default('anonymous');
            $table->boolean('consent_to_publish')->default(false);
            $table->string('status')->default('pending');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamp('distributed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['mantra_id', 'status']);
            $table->index(['is_featured', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prayer_requests');
    }
};
