<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('late_arrival_reports', function (Blueprint $table) {
            $table->id();

            // Replace foreign keys with unsignedBigInteger columns
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('attendance_id')->nullable();
            $table->date('date');
            $table->decimal('minutes_late', 10, 2);
            $table->decimal('penalty_percentage', 5, 2); // e.g., 2.00 for 2%
            $table->boolean('validated_by_admin')->default(false);
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('late_arrival_reports');
    }
};