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
        // Check if the payments table already exists with the correct structure
        if (!Schema::hasTable('payments')) {

            Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->unsignedBigInteger('application_id');
            $table->decimal('security_deposit', 10, 2)->nullable();
            $table->decimal('reservation_fee', 10, 2)->nullable();
            $table->string('payment_status')->default('pending payment');
            $table->string('payment_receipt_path')->nullable();
            $table->string('gcash_reference_number')->nullable();
            $table->timestamps();
                
                // Foreign key constraint
                $table->foreign('application_id')->references('application_id')->on('applications')->onDelete('cascade');
            });
        } else {

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};