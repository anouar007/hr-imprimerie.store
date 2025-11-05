<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            // Replace foreign keys with unsignedBigInteger columns
            $table->unsignedBigInteger('attendance_id')->nullable();
            $table->enum('action', ['clock_in', 'clock_out', 'break_start', 'break_end', 'manual_adjustment']);
            $table->timestamp('timestamp'); // Precise timestamp of the action
            $table->text('note')->nullable(); // Optional note for manual adjustments
            $table->unsignedBigInteger('created_by')->nullable(); // Who made the adjustment
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};