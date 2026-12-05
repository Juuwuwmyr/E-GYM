<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 7. GYMNASIUM SCHEDULE ─────────────────────────────────────
        // Official calendar — only approved/reserved entries appear here
        Schema::create('gymnasium_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_request_id')
                  ->nullable()
                  ->constrained('event_requests')
                  ->nullOnDelete();     // Can be manually added by admin too

            $table->string('event_title');
            $table->string('organizer_name')->nullable();   // Denormalized for quick display
            $table->foreignId('event_type_id')
                  ->nullable()
                  ->constrained('event_types')
                  ->nullOnDelete();

            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->enum('status', [
                'approved',
                'reserved',
                'cancelled',
                'completed',
            ])->default('approved');

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Index for conflict detection queries
            $table->index(['event_date', 'start_time', 'end_time']);
            $table->index('status');
        });

        // ── 8. SCHEDULE CONFLICT LOG ──────────────────────────────────
        // Records detected conflicts during admin review
        Schema::create('schedule_conflicts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')
                  ->constrained('event_requests')
                  ->cascadeOnDelete();
            $table->foreignId('conflicting_schedule_id')
                  ->constrained('gymnasium_schedules')
                  ->cascadeOnDelete();
            $table->text('conflict_description')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_conflicts');
        Schema::dropIfExists('gymnasium_schedules');
    }
};
