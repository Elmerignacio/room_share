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
        Schema::table('addproperties', function (Blueprint $table) {
            // Check if columns don't already exist before adding them
            if (!Schema::hasColumn('addproperties', 'gcash_account_name')) {
                $table->string('gcash_account_name')->nullable();
            }
            if (!Schema::hasColumn('addproperties', 'gcash_account_number')) {
                $table->string('gcash_account_number')->nullable();
            }
            if (!Schema::hasColumn('addproperties', 'gcash_qr_code')) {
                $table->string('gcash_qr_code')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('addproperties', function (Blueprint $table) {
            $table->dropColumn(['gcash_account_name', 'gcash_account_number', 'gcash_qr_code']);
        });
    }
};