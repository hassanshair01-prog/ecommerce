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

            // 👤 USER INFO
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->string('phone');
            $table->text('address');

            // 🛒 PRODUCT INFO
            $table->unsignedBigInteger('product_id');
            $table->string('product_name');
            $table->string('product_image');
            $table->integer('price');
            $table->integer('quantity')->default(1);

            // 💳 PAYMENT INFO
            $table->string('payment_method')->nullable(); // COD / Stripe / PayPal
            $table->string('payment_status')->default('pending'); // pending, paid, failed

            // 📦 ORDER STATUS
            $table->string('status')->default('pending'); 
            // pending, processing, shipped, delivered, cancelled

            // 💰 TOTAL AMOUNT
            $table->integer('total')->nullable();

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