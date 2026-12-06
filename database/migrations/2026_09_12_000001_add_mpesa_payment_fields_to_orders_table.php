<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_status')->default('unpaid')->after('status');
            $table->string('checkout_request_id')->nullable()->after('payment_status')->index();
            $table->string('merchant_request_id')->nullable()->after('checkout_request_id');
            $table->string('mpesa_receipt_number')->nullable()->after('merchant_request_id');
            $table->integer('result_code')->nullable()->after('mpesa_receipt_number');
            $table->text('result_description')->nullable()->after('result_code');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['checkout_request_id']);
            $table->dropColumn([
                'payment_status',
                'checkout_request_id',
                'merchant_request_id',
                'mpesa_receipt_number',
                'result_code',
                'result_description',
            ]);
        });
    }
};