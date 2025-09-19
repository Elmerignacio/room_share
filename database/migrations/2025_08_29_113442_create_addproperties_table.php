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
        Schema::create('addproperties', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');    
            $table->string('email');
            $table->string('apartment');   
            $table->string('rental_type');    
            $table->string('property_type');           
            $table->string('location');   
            $table->decimal('latitude', 10, 7);  
            $table->decimal('longitude', 10, 7);     
            $table->decimal('price', 10, 2);    
            $table->integer('bedrooms');        
            $table->integer('bathrooms');       
            $table->integer('area');           
            $table->json('images')->nullable(); 
            $table->text('description')->nullable(); 
            $table->text('gcash_qr_code')->nullable();
            $table->string('gcash_account_name')->nullable();
            $table->string('gcash_account_number')->nullable();


            $table->string('status');   
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addproperties');
    }
};
