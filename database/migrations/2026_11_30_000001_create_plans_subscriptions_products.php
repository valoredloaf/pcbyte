<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('payment_cycle', 50)->default('monthly');
            $table->timestamps();
        });
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('amount', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->timestamps();
        });
        // Mock data only, so it's safe to rebuild this table.
        Schema::connection('mock_products')->dropIfExists('product');
        Schema::connection('mock_products')->create('product', function (Blueprint $table) {
            $table->increments('productID');
            $table->string('productName', 1000);
            $table->string('category', 100);
            $table->decimal('sellingPrice', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::connection('mock_products')->dropIfExists('product');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
    }
};