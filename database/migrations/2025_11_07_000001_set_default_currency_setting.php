<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $existing = DB::table('settings')->where('key', 'currency')->first();

        if ($existing) {
            if (empty($existing->value)) {
                DB::table('settings')
                    ->where('id', $existing->id)
                    ->update([
                        'value' => 'USD',
                        'updated_at' => Carbon::now(),
                    ]);
            }
        } else {
            DB::table('settings')->insert([
                'key' => 'currency',
                'value' => 'USD',
                'description' => 'Default currency for vehicle pricing',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')
            ->where('key', 'currency')
            ->where('value', 'USD')
            ->update([
                'value' => 'UGX',
                'updated_at' => Carbon::now(),
            ]);
    }
};

