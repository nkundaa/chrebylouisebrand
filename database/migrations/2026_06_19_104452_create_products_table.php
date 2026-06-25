<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price');
            $table->float('rating')->default(4.5);
            $table->integer('reviews')->default(0);
            $table->string('category');
            $table->json('colors');
            $table->json('color_names');
            $table->json('sizes');
            $table->string('image');
            $table->json('images');
            $table->boolean('in_stock')->default(true);
            $table->boolean('is_new')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->text('description');
            $table->string('gradient')->default('from-gray-100 to-gray-200');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
