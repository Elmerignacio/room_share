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
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->string('name'); 
            $table->string('email')->unique();
            $table->string('contact_number')->nullable();
            $table->string('password');
            $table->string('role')->default('tenant');
            $table->string('profile_picture')->nullable();
            $table->string('valid_id_type')->nullable(); 
            $table->string('valid_id_document')->nullable(); 
            $table->string('selfie_with_id')->nullable();
            $table->string('proof_of_billing')->nullable();
            $table->string('ownership_type')->nullable(); 
            $table->string('land_title_document')->nullable(); 
            $table->string('lease_authority_document')->nullable(); 
            $table->string('business_permit_document')->nullable(); 
            $table->string('business_name')->nullable();   
            $table->string('tin_number')->nullable();  
            $table->integer('number_of_rental_units')->nullable(); 
            $table->string('primary_property_location')->nullable(); 
            $table->string('gcash_name')->nullable();
            $table->string('gcash_number')->nullable();
            $table->string('gcash_qr_code')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};