<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            // Approval status: pending (self-registered), active (approved), suspended
            $table->enum('status', ['pending', 'active', 'suspended'])->default('active')->after('email_verified_at');

            // Seller profile fields
            $table->text('bio')->nullable()->after('status');
            $table->string('website')->nullable()->after('bio');
            $table->string('github')->nullable()->after('website');
            $table->string('twitter')->nullable()->after('github');
            $table->string('linkedin')->nullable()->after('twitter');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['status', 'bio', 'website', 'github', 'twitter', 'linkedin']);
        });
    }
};
