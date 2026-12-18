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
        Schema::create('rental_option', function (Blueprint $table) {
        $table->foreignId('rental_id')->constrained('rentals')->cascadeOnUpdate()->cascadeOnDelete();
        $table->foreignId('option_id')->constrained('options')->cascadeOnUpdate()->restrictOnDelete();
        $table->unsignedInteger('quantity');
        $table->decimal('unit_price', 10, 2);
        $table->primary(['rental_id', 'option_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_option');
    }
};
