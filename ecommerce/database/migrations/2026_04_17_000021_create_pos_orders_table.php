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
        Schema::create('pos_orders', function (Blueprint $table) {
            $table->id();
            
            // The staff member / cashier who processed the transaction
            $table->unsignedBigInteger('cashier_id');
            $table->foreign('cashier_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict'); // Prevent deleting a user if they have processed POS orders
            
            // The customer (nullable for walk-ins without an account)
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');

            $table->string('order_number')->unique()->index();
            
            // Offline Support: POS devices can generate a unique ID locally (like a UUID) 
            // before syncing to the server. This prevents duplicate orders if the connection drops.
            $table->string('offline_id')->nullable()->unique()->index();
            $table->timestamp('synced_at')->nullable(); // Exact time the offline order successfully hit the DB
            
            // Financials
            $table->decimal('total', 12, 4);
            $table->string('currency', 3)->default('USD');
            $table->decimal('exchange_rate', 12, 6)->default(1.000000);
            
            // Payment info - simplified for POS since it's usually handled by external terminals or cash
            $table->string('payment_method')->default('cash'); // 'cash', 'card_terminal', 'gift_card'
            
            // POS orders are usually instantly completed, but can be voided
            $table->enum('status', ['completed', 'refunded', 'void'])
                  ->default('completed')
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
        Schema::dropIfExists('pos_orders');
    }
};
