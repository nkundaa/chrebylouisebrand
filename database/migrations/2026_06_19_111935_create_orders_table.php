<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('customer_address');
            $table->string('payment_method')->default('MTN Mobile Money');
            $table->string('payment_ref')->nullable();
            $table->string('status')->default('confirmed');
            $table->json('items');
            $table->integer('subtotal');
            $table->integer('shipping')->default(0);
            $table->integer('total');
            $table->integer('count')->default(0);
            $table->json('timeline');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
