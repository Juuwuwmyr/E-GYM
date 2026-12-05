<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('event_requests', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->after('updated_at');
            }
            if (!Schema::hasColumn('event_requests', 'archived_by_organizer_at')) {
                $table->timestamp('archived_by_organizer_at')->nullable()->after('archived_at');
            }
        });

        Schema::table('gymnasium_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('event_requests', function (Blueprint $table) {
            if (Schema::hasColumn('event_requests', 'archived_by_organizer_at')) {
                $table->dropColumn('archived_by_organizer_at');
            }
            if (Schema::hasColumn('event_requests', 'archived_at')) {
                $table->dropColumn('archived_at');
            }
        });

        Schema::table('gymnasium_schedules', function (Blueprint $table) {
            if (Schema::hasColumn('gymnasium_schedules', 'archived_at')) {
                $table->dropColumn('archived_at');
            }
        });
    }
};
