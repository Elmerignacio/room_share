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
        Schema::create('admin_activities', function (Blueprint $table) {
            $table->id();
            $table->string('admin_email')->nullable(); // Made nullable
            $table->string('admin_name')->nullable(); // Made nullable
            $table->string('action_type'); // 'property_approved', 'property_rejected', 'user_created', etc.
            $table->string('target_type'); // 'property', 'user', 'booking', etc.
            $table->string('target_name'); // property name, user name, etc.
            $table->text('description');
            $table->json('additional_data')->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            $table->index(['admin_email', 'created_at']);
            $table->index('action_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_activities');
    }
};