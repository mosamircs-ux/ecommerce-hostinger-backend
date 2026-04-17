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
            
            // Nullable for guest checkout
            $table->unsignedBigInteger('user_id')->nullable()->index(); 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            $table->string('order_number')->unique()->index();
            
            // Financials
            $table->decimal('total', 12, 4);
            $table->string('currency', 3)->default('USD'); // Multi-currency support
            $table->decimal('exchange_rate', 12, 6)->default(1.000000); // Rate at time of purchase
            
            // Statuses
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'returned'])
                  ->default('pending')
                  ->index();

            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])
                  ->default('pending')
                  ->index();
                  
            $table->enum('shipping_status', ['pending', 'processing', 'shipped', 'delivered', 'returned', 'cancelled'])
                  ->default('pending')
                  ->index();
            
            // Addresses
            $table->unsignedBigInteger('shipping_address_id')->nullable();
            $table->foreign('shipping_address_id')->references('id')->on('addresses')->onDelete('set null');
            
            $table->unsignedBigInteger('billing_address_id')->nullable();
            $table->foreign('billing_address_id')->references('id')->on('addresses')->onDelete('set null');
            
            $table->unsignedBigInteger('payment_method_id')->nullable();
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->onDelete('set null');
            
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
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
