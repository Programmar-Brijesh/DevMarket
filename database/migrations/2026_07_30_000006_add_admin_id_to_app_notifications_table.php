<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Make user_id nullable in app_notifications table
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE app_notifications MODIFY COLUMN user_id BIGINT UNSIGNED NULL");
        }

        Schema::table('app_notifications', function ($table) {
            $table->foreignId('admin_id')->nullable()->after('user_id')->constrained('admins')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('app_notifications', function ($table) {
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE app_notifications MODIFY COLUMN user_id BIGINT UNSIGNED NOT NULL");
        }
    }
};
