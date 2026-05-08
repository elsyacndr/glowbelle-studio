<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('staff_id')->nullable()->constrained('staffs')->onDelete('set null');
            $table->date('booking_date');
            $table->time('booking_time');
            $table->enum('status', ['pending', 'waiting verification', 'approved', 'rejected', 'completed', 'cancelled'])
                ->default('pending');
            $table->longText('notes')->nullable();
            $table->string('dp_proof')->nullable(); // DP evidence image path
            $table->unsignedBigInteger('estimated_price')->nullable();
            $table->enum('payment_method', ['cash', 'bank transfer', 'credit card'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
