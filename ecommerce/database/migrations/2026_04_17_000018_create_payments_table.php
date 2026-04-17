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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')
                  ->references('id')
                  ->on('orders')
                  ->onDelete('cascade');
                  
            $table->unsignedBigInteger('payment_method_id')->nullable();
            $table->foreign('payment_method_id')
                  ->references('id')
                  ->on('payment_methods')
                  ->onDelete('set null');
            
            // Explicitly track the provider here in case payment_method_id is null or changed
            $table->string('provider')->index(); // e.g. 'stripe', 'paypal'
            
            // The unique transaction ID from the external gateway
            $table->string('transaction_id')->nullable()->index(); 
            
            $table->decimal('amount', 12, 4);
            $table->string('currency', 3)->default('USD');
            
            // Payment states
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded', 'partially_refunded'])
                  ->default('pending')
                  ->index();
            
            // Store the raw webhook/API response for debugging, auditing, & reconciliation
            $table->json('payment_response')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
