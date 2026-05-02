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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100); 
            
            // CORRECTED: Define phone_number as nullable string
            $table->string('phone_number', 20)->nullable(); 
            
            $table->string('email', 100)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['Admin', 'Cashier', 'Customer'])->default('Customer');
            
            // --- NEW COLUMN FOR PROFILE PICTURE ---
            $table->string('profile_picture')->nullable(); 
            // ------------------------------------
            
            $table->decimal('credit_balance', 8, 2)->default(0.00); 
            $table->enum('status', ['Active', 'Suspended'])->default('Active');
            
            // --- NEW COLUMN ADDED HERE ---
            $table->boolean('password_reset_requested')->default(false);
            // -----------------------------
            
            $table->rememberToken();
            $table->timestamps();
        });
     Schema::create('menu_items', function (Blueprint $table) {
    $table->id();
    $table->string('item_code'); // MD001, DS001, etc.
    $table->string('name');
    $table->string('category');
    $table->decimal('price', 8, 2);
    $table->enum('status', ['In Stock', 'Low Stock', 'Out of Stock']);
    $table->timestamps();
});

        
        // ... (rest of the Schema::create calls remain the same)
        
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

    Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('order_code', 20)->unique(); 
            $table->decimal('total_amount', 8, 2);
            $table->decimal('cash_tendered', 8, 2)->nullable();
            $table->decimal('change_due', 8, 2)->nullable();
            $table->enum('order_type', ['Dine-In', 'Take-Out', 'Delivery'])->default('Take-Out');
            $table->enum('status', ['New', 'Preparing', 'Ready', 'Served', 'Completed', 'Cancelled'])->default('New');
            $table->text('special_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('menu_item_id')->constrained('menu_items')->onDelete('restrict'); 
            $table->integer('quantity');
            $table->decimal('unit_price', 8, 2); 
            $table->timestamps();
        });

       
     
        
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); 
            $table->string('action_type', 50); 
            $table->text('description'); 
            $table->timestamps();
        });
        
        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Customer whose credit is affected
            $table->foreignId('cashier_id')->nullable()->constrained('users')->onDelete('set null'); 
            $table->enum('type', ['Top-Up', 'Deduction']);
            $table->decimal('amount', 8, 2);
            $table->decimal('new_balance', 8, 2); 
            $table->text('reason')->nullable();
            $table->timestamps();
        });
        
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();            $table->string('name', 100)->unique();
            $table->string('code', 20)->unique()->nullable();
            $table->string('description')->nullable();
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->decimal('discount_fixed', 8, 2)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     */
    public function down(): void
    
    {
        
        Schema::dropIfExists('credit_transactions');
                Schema::dropIfExists('menu_items');

        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('orders');
                Schema::dropIfExists('order_items');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};