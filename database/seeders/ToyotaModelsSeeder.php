<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleCategory;

class ToyotaModelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // All specific Toyota model categories have been removed
        // Only the main vehicle categories remain (SUV, Sedan, Truck, etc.)
        
        $this->command->info('Toyota model categories removed - only main vehicle categories remain.');
    }
}
