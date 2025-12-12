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
            $table->id('property_id');
            $table->unsignedBigInteger('user_id'); // Add user_id column
            $table->string('owner_name');    
            $table->string('apartment');   
            $table->string('rental_type');    
            $table->string('property_type');           
            $table->string('location');   
            $table->decimal('latitude', 10, 7);  
            $table->decimal('longitude', 10, 7); 
            $table->date('available_date')->nullable();    
            $table->decimal('price', 10, 2);    
            $table->integer('bedrooms');        
            $table->integer('bathrooms');       
            $table->integer('area');           
            $table->json('images')->nullable();  
            $table->text('description')->nullable();
            $table->string('status');   
            $table->timestamps();

            // Define foreign key constraint
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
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