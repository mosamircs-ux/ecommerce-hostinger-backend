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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            
            $table->string('name'); // Display name e.g., 'Credit Card', 'PayPal', 'Cash on Delivery'
            $table->string('provider')->unique(); // Identifier e.g., 'stripe', 'paypal', 'cod'
            
            $table->boolean('is_active')->default(true)->index();
            
            // Optional: Store dynamic configurations for the provider (like test mode keys) 
            // if you prefer DB config over .env for a multi-tenant or dynamic admin panel
            $table->json('settings')->nullable(); 
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
