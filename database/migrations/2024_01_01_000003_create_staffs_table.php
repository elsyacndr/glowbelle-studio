<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staffs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialist'); // e.g., "Nail Art Specialist"
            $table->string('photo')->nullable();
            $table->json('working_days')->nullable(); // Array of days: ['Monday', 'Tuesday', ...]
            $table->time('working_start')->default('09:00');
            $table->time('working_end')->default('17:00');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staffs');
    }
};
