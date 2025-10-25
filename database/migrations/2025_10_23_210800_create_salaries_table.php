<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();

            // Replace foreign keys with unsignedBigInteger columns
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('salary_period_id')->nullable(); // Optional linkage

            $table->decimal('hourly_rate', 10, 2); // User's hourly wage at time of calculation
            $table->decimal('total_standard_hours', 10, 2); // Sum of standard hours worked
            $table->decimal('total_overtime_hours', 10, 2); // Sum of approved OT hours
            $table->decimal('total_late_penalty_percentage', 5, 2); // Total penalty %
            $table->decimal('gross_pay', 10, 2); // (Standard Hours * Rate) + (OT Hours * Rate * OT Multiplier?)
            $table->decimal('deductions', 10, 2)->default(0); // Placeholder for other deductions
            $table->decimal('net_pay', 10, 2); // Gross - Deductions - (Gross * Penalty %)
            $table->text('calculation_notes')->nullable(); // JSON or text log of calculations

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};