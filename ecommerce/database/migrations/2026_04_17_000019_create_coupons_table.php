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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            
            $table->string('code')->unique()->index(); // e.g. 'SUMMER50'
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 12, 4); // Either 10.00 for 10% or 50.00 for $50 off
            
            // Rules & Limits
            $table->decimal('min_spend', 12, 4)->nullable(); // Minimum cart value needed
            $table->integer('usage_limit')->unsigned()->nullable(); // Max global uses for this coupon
            $table->integer('usage_limit_per_user')->unsigned()->nullable(); // Max uses per individual user
            
            // Fast tracking
            $table->integer('used_count')->unsigned()->default(0); 
            
            // Validity Dates
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
