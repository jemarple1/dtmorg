<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_preferences', function (Blueprint $table) {
            $table->id();
            $table->text('email');
            $table->string('email_hash', 64)->unique();
            $table->boolean('receive_prayer_requests')->default(true);
            $table->json('mantra_ids')->nullable();
            $table->boolean('unsubscribed_all')->default(false);
            $table->string('unsubscribe_token_hash', 64)->unique();
            $table->timestamp('last_prayer_email_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_preferences');
    }
};
