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
            $table->string('barcode')->unique(); // Added
            $table->string('name'); // Changed from 'title'
            $table->decimal('purchase_price', 10, 2); // Added
            $table->decimal('sale_price', 10, 2); // Changed from 'price'
            $table->string('image')->nullable(); // Added
            $table->integer('stock_quantity')->default(0);
            $table->text('description')->nullable(); // Added
            $table->string('category'); 
            $table->foreignId('created_by')->constrained('users'); // Added
            $table->foreignId('updated_by')->nullable()->constrained('users'); // Added
            $table->timestamps(); // Includes created_at & updated_at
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
