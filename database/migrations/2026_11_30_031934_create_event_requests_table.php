<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 5. EVENT TYPES ────────────────────────────────────────────
        // Lookup table: Sports Event, Community Program, Academic Event, etc.
        Schema::create('event_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ── 6. EVENT REQUESTS ─────────────────────────────────────────
        // Core table: submitted requests by organizers
        Schema::create('event_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();   // e.g. REQ-2026-024
            $table->foreignId('organizer_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('event_type_id')
                  ->nullable()
                  ->constrained('event_types')
                  ->nullOnDelete();

            // Event details
            $table->string('event_name');
            $table->string('event_purpose')->nullable();     // Brief purpose
            $table->text('event_description')->nullable();   // Full description / notes
            $table->unsignedInteger('expected_attendees')->nullable();

            // Schedule
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');

            // Status workflow
            // pending → review → approved / rejected / cancelled / rescheduled
            $table->enum('status', [
                'pending',
                'review',
                'approved',
                'rejected',
                'cancelled',
                'rescheduled',
                'completed',
            ])->default('pending');

            // Admin decision details
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->text('admin_remarks')->nullable();

            // Rescheduling fields (points to rescheduled replacement request)
            $table->foreignId('rescheduled_to')->nullable()->constrained('event_requests')->nullOnDelete();
            $table->date('rescheduled_date')->nullable();
            $table->time('rescheduled_start_time')->nullable();
            $table->time('rescheduled_end_time')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for fast lookups
            $table->index('event_date');
            $table->index('status');
            $table->index('organizer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_requests');
        Schema::dropIfExists('event_types');
    }
};
