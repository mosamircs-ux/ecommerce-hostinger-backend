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
        Schema::create('pos_order_items', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('pos_order_id');
            $table->foreign('pos_order_id')
                  ->references('id')
                  ->on('pos_orders')
                  ->onDelete('cascade');
            
            // Link to the main product catalog, nullable so POS receipts don't break if a product is deleted
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('set null');
            
            $table->unsignedBigInteger('variant_id')->nullable();
            $table->foreign('variant_id')
                  ->references('id')
                  ->on('product_variants')
                  ->onDelete('set null');
            
            // Data Snapshots (Crucial for POS auditing)
            $table->string('product_name');
            $table->string('sku');
            
            $table->decimal('unit_price', 12, 4);
            $table->integer('quantity')->unsigned();
            $table->decimal('total', 12, 4);
            
            $table->json('attributes')->nullable(); // Snapshot of variant specs at time of sale
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_order_items');
    }
};
