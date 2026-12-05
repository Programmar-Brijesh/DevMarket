<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('upi_id')->nullable()->after('linkedin');
            $table->string('upi_name')->nullable()->after('upi_id');
            $table->string('upi_qr_code')->nullable()->after('upi_name');
            $table->text('payment_instructions')->nullable()->after('upi_qr_code');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['upi_id', 'upi_name', 'upi_qr_code', 'payment_instructions']);
        });
    }
};
