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
        Schema::create('admin_remittance', function (Blueprint $table) {
            $table->string('remittance_id')->primary();
            $table->string('payment_id');
            $table->string('payment_type'); 
            $table->decimal('amount', 10, 2);
            $table->decimal('commission', 10, 2);
            $table->string('gcash_reference_number')->nullable();
            $table->string('receipt_path')->nullable();
            $table->timestamp('remitted_at')->nullable();
            $table->text('status')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_remittance');
    }
};