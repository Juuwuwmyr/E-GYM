<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('push_subscriptions')) {
            return;
        }

        try {
            Schema::table('push_subscriptions', function (Blueprint $table) {
                $table->dropUnique('push_subscriptions_endpoint_hash_unique');
            });
        } catch (\Throwable) {}

        try {
            Schema::table('push_subscriptions', function (Blueprint $table) {
                $table->index('endpoint_hash', 'push_subscriptions_endpoint_hash_index');
            });
        } catch (\Throwable) {}

        try {
            Schema::table('push_subscriptions', function (Blueprint $table) {
                $table->unique(['endpoint_hash', 'user_role', 'user_id'], 'push_subs_ep_role_user_uq');
            });
        } catch (\Throwable) {}
    }

    public function down(): void
    {
        if (!Schema::hasTable('push_subscriptions')) {
            return;
        }

        try {
            Schema::table('push_subscriptions', function (Blueprint $table) {
                $table->dropUnique('push_subs_ep_role_user_uq');
            });
        } catch (\Throwable) {}
    }
};
