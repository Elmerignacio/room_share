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
        Schema::create('messages', function (Blueprint $table) {
            $table->id('message_id');
            $table->unsignedBigInteger('user_id');
            $table->string('name')->nullable();
            $table->text('message');
            $table->string('sender_type'); 
            $table->unsignedBigInteger('property_id')->nullable();
            $table->boolean('is_read')->default(false);
            $table->string('email')->nullable();
            $table->string('contact_number')->nullable();
            $table->timestamps();
            
               $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->foreign('property_id')->references('property_id')->on('addproperties')->onDelete('cascade');
         
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};