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
            $table->foreignId('car_id')->constrained('cars')->onDelete('cascade');
            $table->string('maintenance_type');
            $table->text('maintenance_description')->nullable();
            $table->decimal('maintenance_cost', 10, 2);
            $table->date('maintenance_date');
            $table->boolean('is_completed')->default(false);
            $table->string('mechanic_name')->nullable();
            $table->integer('next_maintenance_km')->nullable();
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
