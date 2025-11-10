<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\VehicleBrand;

class ActivateVehicleBrands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'brands:activate-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Activate all vehicle brands from the $brandModelsData array';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Activating vehicle brands...');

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
        $alreadyActive = 0;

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
                    $this->info("✓ Updated brand: {$brandName} (set to active)");
                } else {
                    $alreadyActive++;
                    $this->line("  Brand already active: {$brandName}");
                }
            } else {
                // Create new brand
                VehicleBrand::create([
                    'name' => $brandName,
                    'description' => $description,
                    'is_active' => true,
                ]);
                $created++;
                $this->info("✓ Created brand: {$brandName}");
            }
        }

        $this->newLine();
        $this->info('Brand activation completed!');
        $this->info("Created: {$created} brands");
        $this->info("Updated: {$updated} brands");
        $this->info("Already active: {$alreadyActive} brands");
        
        return Command::SUCCESS;
    }
}

