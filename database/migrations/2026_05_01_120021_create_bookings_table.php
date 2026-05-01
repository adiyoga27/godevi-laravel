<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_ref')->unique();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->morphs('bookable');
            $table->string('item_name');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->unsignedInteger('pax')->default(1);
            $table->decimal('total_amount', 12, 2);
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 20)->nullable();
            $table->text('customer_address')->nullable();
            $table->date('booking_date')->nullable();
            $table->date('checkin_date')->nullable();
            $table->date('checkout_date')->nullable();
            $table->unsignedInteger('nights')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'confirmed', 'cancelled', 'expired', 'refunded'])->default('pending');
            $table->string('snap_token')->nullable();
            $table->text('special_note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('payment_status');
            $table->index(['bookable_type', 'bookable_id', 'payment_status']);
            $table->index(['user_id', 'payment_status']);
            $table->index(['created_at', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
