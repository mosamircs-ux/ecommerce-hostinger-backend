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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            
            // Keep relations if possible, but also store snapshot data!
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
            
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->foreign('variant_id')->references('id')->on('product_variants')->onDelete('set null');
            
            // Snapshot of product details at the time of order
            // This is critical because product prices, names, or SKUs may change later
            $table->string('product_name'); 
            $table->string('sku');
            
            $table->decimal('unit_price', 12, 4);
            $table->integer('quantity')->unsigned();
            $table->decimal('total', 12, 4); // unit_price * quantity
            
            $table->json('attributes')->nullable(); // snapshot of selected variant attributes (e.g. {"color": "red"})
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
