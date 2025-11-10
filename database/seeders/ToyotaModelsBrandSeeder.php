<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleBrand;

class ToyotaModelsBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // All specific Toyota model brands have been removed
        // Only the main 'Toyota' brand remains (created in AdminSeeder)
        
        $this->command->info('Toyota model brands removed - only main Toyota brand remains.');
    }
}
