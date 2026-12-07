<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('event_requests', 'end_date')) {
                $table->date('end_date')->nullable()->after('event_date');
                $table->index(['event_date', 'end_date']);
            }
        });

        Schema::table('gymnasium_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('gymnasium_schedules', 'end_date')) {
                $table->date('end_date')->nullable()->after('event_date');
                $table->index(['event_date', 'end_date']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('event_requests', function (Blueprint $table) {
            if (Schema::hasColumn('event_requests', 'end_date')) {
                $table->dropIndex(['event_date', 'end_date']);
                $table->dropColumn('end_date');
            }
        });

        Schema::table('gymnasium_schedules', function (Blueprint $table) {
            if (Schema::hasColumn('gymnasium_schedules', 'end_date')) {
                $table->dropIndex(['event_date', 'end_date']);
                $table->dropColumn('end_date');
            }
        });
    }
};
