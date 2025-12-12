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
        Schema::create('visit_requests', function (Blueprint $table) {
            $table->id('visit_request_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('property_id');
            $table->date('preferred_date');
            $table->time('preferred_time');
            $table->date('alternative_date')->nullable();
            $table->time('alternative_time')->nullable();
            $table->string('purpose_of_visit');
            $table->string('other_purpose')->nullable();
            $table->text('additional_notes')->nullable();
            $table->string('valid_id_path');
            $table->boolean('terms_agreed')->default(false);
            $table->text('status')->default('pending');
            $table->string('rejection_notes')->nullable();
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('property_id')->references('property_id')->on('addproperties')->onDelete('cascade');
            
            // Indexes for better performance
            $table->index('user_id');
            $table->index('property_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visit_requests');
    }
};