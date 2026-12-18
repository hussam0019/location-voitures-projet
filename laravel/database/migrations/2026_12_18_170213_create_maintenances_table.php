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
        Schema::create('maintenances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnUpdate()->restrictOnDelete();
        $table->string('type', 100);
        $table->text('description')->nullable();
        $table->decimal('cost', 10, 2)->nullable();
        $table->date('start_date');
        $table->date('end_date')->nullable();
        $table->unsignedInteger('mileage_at_service')->nullable();
        $table->enum('status', ['scheduled', 'in_progress', 'completed'])->default('scheduled');
        $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
