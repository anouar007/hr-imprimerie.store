<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Replaced foreign keys with unsignedBigInteger columns
            $table->unsignedBigInteger('user_id')->nullable();
            $table->date('date'); // YYYY-MM-DD

            // Core Times
            $table->time('clock_in_time')->nullable(); // Actual clock-in
            $table->time('clock_out_time')->nullable(); // Actual clock-out
            $table->time('break_start_time')->nullable(); // When break started
            $table->time('break_end_time')->nullable(); // When break ended

            // Calculated Durations
            $table->decimal('total_worked_minutes', 10, 2)->default(0); // Net worked time
            $table->decimal('break_duration_minutes', 10, 2)->default(0); // Actual break taken
            $table->decimal('overtime_minutes_approved', 10, 2)->default(0); // Approved OT mins
            $table->decimal('late_arrival_minutes', 10, 2)->default(0); // Minutes late

            // Status Flags
            $table->boolean('is_clocked_in')->default(false); // Currently clocked in?
            $table->boolean('is_on_break')->default(false); // Currently on break?
            $table->boolean('is_completed')->default(false); // Day finalized (clocked out)?
            $table->boolean('is_overtime_requested')->default(false); // OT request pending?
            $table->boolean('is_late_validated')->default(false); // Admin validated lateness?

            // Replaced foreign keys with simple unsigned integers
            $table->unsignedBigInteger('overtime_request_id')->nullable();
            $table->unsignedBigInteger('late_arrival_report_id')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'date']); // One record per user per day
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
