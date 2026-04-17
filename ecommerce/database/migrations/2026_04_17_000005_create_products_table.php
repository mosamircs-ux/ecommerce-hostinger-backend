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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            
            // Stock Keeping Unit
            $table->string('sku')->unique()->index();
            $table->string('slug')->unique(); // SEO URL
            
            // Prices stored in base currency (e.g., lowest denominator if needed, but decimal is standard)
            $table->decimal('price', 12, 4);
            $table->decimal('sale_price', 12, 4)->nullable();
            
            $table->integer('stock')->default(0)->unsigned();
            
            // Statuses for visibility and workflow
            $table->enum('status', ['draft', 'published', 'out_of_stock', 'archived'])
                  ->default('draft')
                  ->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
