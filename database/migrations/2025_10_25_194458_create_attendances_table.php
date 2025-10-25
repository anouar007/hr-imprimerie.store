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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');

            // Core Times
            $table->time('clock_in_time')->nullable();
            $table->time('clock_out_time')->nullable();
            $table->time('break_start_time')->nullable();
            $table->time('break_end_time')->nullable();

            // Calculated Durations (in minutes)
            $table->decimal('total_worked_minutes', 10, 2)->default(0);
            $table->decimal('break_duration_minutes', 10, 2)->default(0);
            $table->decimal('overtime_minutes_approved', 10, 2)->default(0);
            $table->decimal('late_arrival_minutes', 10, 2)->default(0);

            // Status Flags
            $table->boolean('is_clocked_in')->default(false);
            $table->boolean('is_on_break')->default(false);
            $table->boolean('is_completed')->default(false); // Day finalized (clocked out)?
            $table->boolean('is_overtime_requested')->default(false);
            $table->boolean('is_late_validated')->default(false); // Admin validated lateness?

            // Foreign Keys for requests/reports
            $table->foreignId('overtime_request_id')->nullable()->constrained('overtime_requests')->onDelete('set null');
            $table->foreignId('late_arrival_report_id')->nullable()->constrained('late_arrival_reports')->onDelete('set null');

            $table->timestamps();
            $table->unique(['user_id', 'date']); // One record per user per day
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};