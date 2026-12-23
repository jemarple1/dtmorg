<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('commitments')) {
            return;
        }

        Schema::create('commitments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('management_token_hash', 64)->unique();
            $table->text('email');
            $table->string('email_hash', 64)->index();
            $table->string('name')->nullable();
            $table->foreignId('mantra_id')->constrained()->restrictOnDelete();
            $table->string('custom_mantra_name')->nullable();
            $table->unsignedBigInteger('target_count');
            $table->unsignedBigInteger('accumulated_count')->default(0);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('timezone')->default('UTC');
            $table->string('reminder_frequency')->default('daily');
            $table->unsignedTinyInteger('reminder_interval_days')->nullable();
            $table->time('reminder_time')->default('08:00:00');
            $table->boolean('reminders_paused')->default(false);
            $table->timestamp('reminders_unsubscribed_at')->nullable();
            $table->timestamp('email_confirmed_at')->nullable();
            $table->text('dedication_intention')->nullable();
            $table->unsignedBigInteger('prayer_request_id')->nullable()->index();
            $table->boolean('receive_prayer_requests')->default(true);
            $table->string('status')->default('active');
            $table->timestamp('last_reminder_sent_at')->nullable();
            $table->timestamp('next_reminder_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'next_reminder_at']);
            $table->index(['mantra_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commitments');
    }
};
