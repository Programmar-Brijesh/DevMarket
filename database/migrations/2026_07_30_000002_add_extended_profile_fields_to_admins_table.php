<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('status');
            $table->string('headline')->nullable()->after('avatar');
            $table->string('phone')->nullable()->after('headline');
            $table->string('location')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'headline', 'phone', 'location']);
        });
    }
};
