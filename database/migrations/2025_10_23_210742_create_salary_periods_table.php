<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Week 1 Jan 2024"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_closed')->default(false); // Prevent further changes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_periods');
    }
};