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
        Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained('categories')->cascadeOnUpdate()->restrictOnDelete();
        $table->foreignId('brand_id')->constrained('brands')->cascadeOnUpdate()->restrictOnDelete();
        $table->foreignId('agency_id')->constrained('agencies')->cascadeOnUpdate()->restrictOnDelete();
        $table->string('model', 100);
        $table->string('registration_plate', 30)->unique();
        $table->unsignedSmallInteger('year');
        $table->string('color', 50)->nullable();
        $table->decimal('daily_price', 10, 2);
        $table->enum('fuel_type', ['petrol', 'diesel', 'electric', 'hybrid']);
        $table->enum('transmission', ['manual', 'automatic']);
        $table->unsignedTinyInteger('seats_count');
        $table->unsignedInteger('mileage')->default(0);
        $table->enum('status', ['available', 'rented', 'maintenance'])->default('available');
        $table->text('description')->nullable();
        $table->string('image_url')->nullable();
        $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
