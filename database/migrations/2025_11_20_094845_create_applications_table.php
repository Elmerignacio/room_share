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
        Schema::create('applications', function (Blueprint $table) {
            $table->id('application_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('property_id');
            $table->string('income_document_type')->nullable();
            $table->date('move_in_date');
            $table->text('message_to_landlord')->nullable();
            $table->integer('number_of_occupants');
            $table->integer('contract_duration')->nullable();
            $table->string('valid_id_path');
            $table->string('income_document_path')->nullable();
            $table->text('status')->default('Pending for Admin Review');
            $table->text('tenant_signature')->nullable();
            $table->text('landlord_signature')->nullable();
            $table->string('signature_type')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('return_notes')->nullable();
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
        Schema::dropIfExists('applications');
    }
};