<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 30)->unique();
            $table->string('type')->default('physical'); // 'physical' or 'digital_subscription'
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->string('wilaya')->nullable(); // Tunisian Governorate
            $table->string('delegation')->nullable(); // Delegation / City
            $table->text('address')->nullable();
            $table->text('order_notes')->nullable();
            $table->decimal('subtotal', 10, 2)->default(0.00);
            $table->decimal('shipping_cost', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->string('payment_method')->default('cod'); // 'd17', 'sobflous', 'bank_transfer', 'cod'
            $table->string('payment_receipt_path')->nullable(); // Screenshot uploaded by customer
            $table->string('payment_status')->default('pending'); // 'pending', 'verified', 'failed'
            $table->string('status')->default('pending_payment'); // 'pending_payment', 'processing', 'delivered', 'cancelled'
            $table->text('digital_credentials')->nullable(); // Delivered account info (Email:Pass / G2G key)
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
