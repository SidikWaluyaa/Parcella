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
        Schema::table('production_orders', function (Blueprint $table) {
            $table->string('priority')->default('normal')->after('quantity');
            $table->dateTime('due_date')->nullable()->after('priority');
            $table->dateTime('qc_passed_at')->nullable()->after('completed_at');
            $table->dateTime('qc_failed_at')->nullable()->after('qc_passed_at');
            $table->text('qc_notes')->nullable()->after('qc_failed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('production_orders', function (Blueprint $table) {
            $table->dropColumn(['priority', 'due_date', 'qc_passed_at', 'qc_failed_at', 'qc_notes']);
        });
    }
};
