<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('event_requests', 'reschedule_reason')) {
            Schema::table('event_requests', function (Blueprint $table) {
                $table->text('reschedule_reason')->nullable()->after('cancellation_reason');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('event_requests', 'reschedule_reason')) {
            Schema::table('event_requests', function (Blueprint $table) {
                $table->dropColumn('reschedule_reason');
            });
        }
    }
};
