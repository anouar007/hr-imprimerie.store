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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade'); // Link to clients
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Link to products
            $table->integer('quantity'); // How many items sold
            $table->decimal('unit_price', 10, 2); // Price per item at time of sale
            $table->decimal('total_amount', 15, 2); // quantity * unit_price
            $table->timestamp('sale_date')->useCurrent(); // When the sale happened
            
            // Optional: Track who made the sale
            $table->foreignId('sold_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps(); // created_at, updated_at
            // Consider soft deletes if needed
            // $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};