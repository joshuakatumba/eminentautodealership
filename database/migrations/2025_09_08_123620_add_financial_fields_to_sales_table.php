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
        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('trade_in_value', 10, 2)->nullable()->after('financing_amount');
            $table->decimal('tax_amount', 10, 2)->nullable()->after('trade_in_value');
            $table->decimal('total_amount', 10, 2)->after('tax_amount');
            $table->enum('payment_method', ['cash', 'financing', 'lease'])->after('total_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['trade_in_value', 'tax_amount', 'total_amount', 'payment_method']);
        });
    }
};
