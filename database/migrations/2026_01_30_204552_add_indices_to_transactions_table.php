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
        Schema::table('transactions', function (Blueprint $table) {
            // Composite index for dashboard trend charts (filter by type and date)
            $table->index(['type', 'transaction_date'], 'idx_type_date');
            
            // Composite index for category-based aggregation (filter by category and date)
            $table->index(['category', 'transaction_date'], 'idx_category_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('idx_type_date');
            $table->dropIndex('idx_category_date');
        });
    }
};
