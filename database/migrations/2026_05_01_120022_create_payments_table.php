<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('order_id')->unique();
            $table->string('transaction_id')->nullable();
            $table->string('merchant_id', 50)->nullable();
            $table->string('payment_type', 50)->nullable();
            $table->decimal('gross_amount', 12, 2);
            $table->string('currency', 5)->default('IDR');
            $table->enum('transaction_status', ['pending', 'capture', 'settlement', 'deny', 'cancel', 'expire', 'refund', 'partial_refund']);
            $table->string('fraud_status', 20)->nullable();
            $table->text('signature_key');
            $table->string('status_code', 10)->nullable();
            $table->string('status_message')->nullable();
            $table->dateTime('transaction_time')->nullable();
            $table->dateTime('settlement_time')->nullable();
            $table->json('raw_response')->nullable();
            $table->boolean('is_processed')->default(false);
            $table->timestamps();

            $table->index('order_id');
            $table->index('transaction_id');
            $table->index('transaction_status');
            $table->index('booking_id');
            $table->index('is_processed');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
