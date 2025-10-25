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
        Schema::table('clients', function (Blueprint $table) {
            // Add financial tracking fields
            $table->decimal('credit_limit', 15, 2)->default(0.00)->after('membership_date');
            $table->decimal('current_credit', 15, 2)->default(0.00)->after('credit_limit');
            $table->decimal('total_spent', 15, 2)->default(0.00)->after('current_credit');

            // Add user tracking fields (optional but useful)
            // Check if these columns already exist to prevent errors on re-run
            if (!Schema::hasColumn('clients', 'created_by')) {
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null')->after('total_spent');
            }
            if (!Schema::hasColumn('clients', 'updated_by')) {
                $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null')->after('created_by');
            }

            // Add soft deletes if you want to be able to "delete" clients without losing data
            // Check if this column already exists
            if (!Schema::hasColumn('clients', 'deleted_at')) {
                $table->softDeletes(); // This adds a `deleted_at` column
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Check if columns exist before dropping to prevent errors
            if (Schema::hasColumn('clients', 'credit_limit')) {
                $table->dropColumn('credit_limit');
            }
            if (Schema::hasColumn('clients', 'current_credit')) {
                $table->dropColumn('current_credit');
            }
            if (Schema::hasColumn('clients', 'total_spent')) {
                $table->dropColumn('total_spent');
            }
            if (Schema::hasColumn('clients', 'created_by')) {
                $table->dropForeign(['created_by']);
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('clients', 'updated_by')) {
                $table->dropForeign(['updated_by']);
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('clients', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};