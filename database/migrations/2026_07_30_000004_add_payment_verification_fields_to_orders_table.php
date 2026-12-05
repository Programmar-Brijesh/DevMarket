<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->after('payment_method');
            $table->string('payment_screenshot')->nullable()->after('transaction_id');
            $table->string('payment_app')->nullable()->after('payment_screenshot');
            $table->text('buyer_note')->nullable()->after('payment_app');
            $table->text('rejection_reason')->nullable()->after('buyer_note');
            $table->timestamp('verified_at')->nullable()->after('rejection_reason');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'transaction_id',
                'payment_screenshot',
                'payment_app',
                'buyer_note',
                'rejection_reason',
                'verified_at',
            ]);
        });
    }
};
