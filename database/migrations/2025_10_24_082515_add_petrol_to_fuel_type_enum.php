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
        Schema::table('vehicles', function (Blueprint $table) {
            // Change the enum to include petrol instead of gasoline
            $table->enum('fuel_type', ['petrol', 'diesel', 'electric', 'hybrid'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            // Revert to the original enum values with gasoline
            $table->enum('fuel_type', ['gasoline', 'diesel', 'electric', 'hybrid'])->change();
        });
    }
};