<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VehicleBrand;
use Illuminate\Support\Str;

class VehicleBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * This seeder ensures all brands from the $brandModelsData array exist and are active.
     */
    public function run(): void
    {
        // All brands from the $brandModelsData array in edit.blade.php
        $brandsData = [
            'TOYOTA' => 'Japanese automotive manufacturer',
            'HONDA' => 'Japanese automotive manufacturer',
            'FORD' => 'American automotive manufacturer',
            'BMW' => 'German luxury automotive manufacturer',
            'MERCEDES-BENZ' => 'German luxury automotive manufacturer',
            'NISSAN' => 'Japanese automotive manufacturer',
            'HYUNDAI' => 'South Korean automotive manufacturer',
            'KIA' => 'South Korean automotive manufacturer',
            'SUBARU' => 'Japanese automotive manufacturer',
            'MAZDA' => 'Japanese automotive manufacturer',
            'MITSUBISHI' => 'Japanese automotive manufacturer',
            'SUZUKI' => 'Japanese automotive manufacturer',
            'ISUZU' => 'Japanese commercial vehicle manufacturer',
            'LEXUS' => 'Japanese luxury automotive manufacturer',
            'LAND ROVER' => 'British luxury automotive manufacturer',
            'AUDI' => 'German luxury automotive manufacturer',
            'VOLVO' => 'Swedish automotive manufacturer',
            'VOLKSWAGEN' => 'German automotive manufacturer',
        ];

        $created = 0;
        $updated = 0;

        foreach ($brandsData as $brandName => $description) {
            // Find existing brand by name (case-insensitive)
            $existingBrand = VehicleBrand::whereRaw('UPPER(name) = ?', [strtoupper($brandName)])
                ->first();

            if ($existingBrand) {
                // Update existing brand to be active
                if (!$existingBrand->is_active) {
                    $existingBrand->update([
                        'is_active' => true,
                        'description' => $description,
                    ]);
                    $updated++;
                    $this->command->info("Updated brand: {$brandName} (set to active)");
                } else {
                    $this->command->info("Brand already active: {$brandName}");
                }
            } else {
                // Create new brand
                VehicleBrand::create([
                    'name' => $brandName,
                    'description' => $description,
                    'is_active' => true,
                ]);
                $created++;
                $this->command->info("Created brand: {$brandName}");
            }
        }

        $this->command->info("\nBrand seeding completed!");
        $this->command->info("Created: {$created} brands");
        $this->command->info("Updated: {$updated} brands");
    }
}

