<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtime_requests', function (Blueprint $table) {
            $table->id();

            // Replace foreign keys with unsignedBigInteger columns
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('attendance_id')->nullable(); // Link to specific day
            $table->date('date'); // Redundant but useful for quick lookups
            $table->time('requested_from');
            $table->time('requested_to');
            $table->decimal('requested_minutes', 10, 2); // Calculated requested minutes
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'denied'])->default('pending');
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->text('admin_note')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_requests');
    }
};