<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prayer_requests', function (Blueprint $table) {
            $table->date('last_dedication_report_on')->nullable();
            $table->timestamp('dedication_reports_unsubscribed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('prayer_requests', function (Blueprint $table) {
            $table->dropColumn([
                'last_dedication_report_on',
                'dedication_reports_unsubscribed_at',
            ]);
        });
    }
};
