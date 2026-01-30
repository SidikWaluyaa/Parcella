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
        Schema::create('margin_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('parcel_id')->constrained('parcels', 'uuid')->onDelete('cascade');
            $table->decimal('current_margin', 15, 2);
            $table->decimal('threshold_margin', 15, 2);
            $table->string('status')->default('active'); // active, resolved
            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('margin_alerts');
    }
};
