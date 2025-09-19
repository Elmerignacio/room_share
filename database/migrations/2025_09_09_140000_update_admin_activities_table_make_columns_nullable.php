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
        Schema::table('admin_activities', function (Blueprint $table) {
            $table->string('admin_email')->nullable()->change();
            $table->string('admin_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_activities', function (Blueprint $table) {
            $table->string('admin_email')->nullable(false)->change();
            $table->string('admin_name')->nullable(false)->change();
        });
    }
};