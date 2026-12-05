<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 9. NOTIFICATIONS ──────────────────────────────────────────
        // Push notifications sent to organizers and admins
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Recipient — either organizer or admin (polymorphic-style)
            $table->enum('recipient_type', ['organizer', 'admin']);
            $table->unsignedBigInteger('recipient_id');

            $table->string('title');
            $table->text('message');

            $table->enum('type', [
                'request_submitted',
                'request_approved',
                'request_rejected',
                'request_cancelled',
                'request_rescheduled',
                'schedule_conflict',
                'upcoming_event',
                'general',
            ])->default('general');

            $table->foreignId('event_request_id')
                  ->nullable()
                  ->constrained('event_requests')
                  ->nullOnDelete();

            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(['recipient_type', 'recipient_id']);
            $table->index('is_read');
        });

        // ── 10. ACTIVITY LOGS (Audit Trail) ───────────────────────────
        // Every significant action recorded for security and monitoring
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Who performed the action
            $table->enum('actor_type', ['admin', 'organizer', 'system'])->default('admin');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_name')->nullable();       // Denormalized
            $table->string('actor_email')->nullable();      // Denormalized

            // What was done
            $table->string('action');                       // e.g. 'Request Approved'
            $table->string('module')->nullable();           // e.g. 'Event Requests'
            $table->text('description');

            // What record was affected (optional)
            $table->string('subject_type')->nullable();     // e.g. 'EventRequest'
            $table->unsignedBigInteger('subject_id')->nullable();

            // Request context
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Severity
            $table->enum('log_type', ['info', 'success', 'warning', 'danger'])->default('info');

            $table->timestamp('created_at')->useCurrent();

            $table->index('actor_type');
            $table->index('action');
            $table->index('log_type');
            $table->index('created_at');
        });

        // ── 11. EVENT HISTORY ─────────────────────────────────────────
        // Complete status change history for each event request
        Schema::create('event_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_request_id')
                  ->constrained('event_requests')
                  ->cascadeOnDelete();

            $table->enum('status_from', [
                'pending','review','approved','rejected',
                'cancelled','rescheduled','completed',
            ])->nullable();

            $table->enum('status_to', [
                'pending','review','approved','rejected',
                'cancelled','rescheduled','completed',
            ]);

            $table->text('remarks')->nullable();

            // Who made the change
            $table->enum('changed_by_type', ['admin', 'organizer', 'system']);
            $table->unsignedBigInteger('changed_by_id')->nullable();
            $table->string('changed_by_name')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index('event_request_id');
        });

        // ── 12. REPORTS ───────────────────────────────────────────────
        // Tracks generated reports for download/audit purposes
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', [
                'event_requests',
                'schedule_summary',
                'organizer_summary',
                'conflict_report',
                'event_history',
                'custom',
            ]);
            $table->json('filters')->nullable();      // Date range, status, etc.
            $table->string('file_path')->nullable();  // Path to generated PDF/Excel
            $table->string('file_name')->nullable();
            $table->foreignId('generated_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamp('generated_at')->useCurrent();
            $table->timestamps();
        });

        // ── 13. SYSTEM SETTINGS ───────────────────────────────────────
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('label')->nullable();          // Human-readable label
            $table->string('group')->nullable();          // general / booking / notifications / security
            $table->string('type')->default('string');    // string / boolean / integer / time
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('event_history');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
    }
};
