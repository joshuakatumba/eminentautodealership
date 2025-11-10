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
        // Update the fuel_type enum to use the correct values
        Schema::table('vehicles', function (Blueprint $table) {
            $table->enum('fuel_type', ['petrol', 'diesel', 'electric', 'hybrid'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to the original enum values
        Schema::table('vehicles', function (Blueprint $table) {
            $table->enum('fuel_type', ['gasoline', 'diesel', 'electric', 'hybrid'])->change();
        });
    }
};