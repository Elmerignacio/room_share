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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('property_id');
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->string('booking_id')->unique();
            $table->date('move_in_date');
            $table->integer('duration_months');
            $table->integer('number_of_guests');
            $table->text('special_requirements')->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('deposit_amount', 10, 2);
            $table->string('status')->default('pending'); 
            $table->string('payment_status')->default('pending'); 
            $table->string('payment_method')->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->text('payment_receipt')->nullable();
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('property_id')->references('id')->on('addproperties')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};