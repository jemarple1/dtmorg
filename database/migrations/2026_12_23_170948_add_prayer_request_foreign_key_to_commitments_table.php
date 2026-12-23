<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('commitments') || ! Schema::hasTable('prayer_requests')) {
            return;
        }

        if (! Schema::hasColumn('commitments', 'prayer_request_id')) {
            Schema::table('commitments', function (Blueprint $table) {
                $table->unsignedBigInteger('prayer_request_id')->nullable()->index();
            });
        }

        if (Schema::hasForeignKey('commitments', ['prayer_request_id'])) {
            return;
        }

        Schema::table('commitments', function (Blueprint $table) {
            $table->foreign('prayer_request_id')
                ->references('id')
                ->on('prayer_requests')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('commitments') || ! Schema::hasForeignKey('commitments', ['prayer_request_id'])) {
            return;
        }

        Schema::table('commitments', function (Blueprint $table) {
            $table->dropForeign(['prayer_request_id']);
        });
    }
};
