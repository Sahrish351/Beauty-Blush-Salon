<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('service_id')
                  ->constrained('services')
                  ->onDelete('cascade');
            $table->foreignId('stylist_id')
                  ->constrained('stylists')
                  ->onDelete('cascade');
            $table->foreignId('time_slot_id')
                  ->constrained('time_slots')
                  ->onDelete('cascade');
            $table->enum('service_type', ['at_home', 'at_salon']);
            $table->enum('status', ['pending', 'approved', 'completed', 'cancelled'])
                  ->default('pending');
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('service_price', 8, 2);
            $table->decimal('booking_fee', 8, 2)->default(100.00);
            $table->timestamp('appointment_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};