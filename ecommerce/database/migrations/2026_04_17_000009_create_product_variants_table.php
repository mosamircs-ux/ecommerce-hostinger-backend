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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade'); // Delete variants when product is deleted

            // Variant-specific SKU
            $table->string('sku')->unique()->index();
            
            // Overrides product price if set
            $table->decimal('price', 12, 4)->nullable();
            $table->decimal('sale_price', 12, 4)->nullable();
            
            // Variant-specific stock
            $table->integer('stock')->default(0)->unsigned();
            
            // JSON column for varying attributes like size, color
            // e.g., {"color": "red", "size": "L"}
            $table->json('attributes');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
