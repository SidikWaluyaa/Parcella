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
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('transaction_type', 50); // purchase, production_request, production_use, adjustment
            $table->integer('quantity'); // positive for in, negative for out
            $table->integer('balance_before');
            $table->integer('balance_after');
            $table->string('reference_type')->nullable(); // morphable
            $table->unsignedBigInteger('reference_id')->nullable(); // morphable
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at');
            
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
