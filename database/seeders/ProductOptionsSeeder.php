<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Lunar\Models\ProductOption;
use Lunar\Models\ProductOptionValue;

class ProductOptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     */
    public function run(): void
    {
        $colorOption = ProductOption::firstOrCreate(
            ['handle' => 'colour'],
            [
                'name' => ['it' => 'Colore'],
                'label' => ['it' => 'Colore'],
                'shared' => true,
            ]
        );

        $colorOption = ProductOption::firstOrCreate(
            ['handle' => 'size'],
            [
                'name' => ['it' => 'Dimensione'],
                'label' => ['it' => 'Dimensione'],
                'shared' => true,
            ]
        );
    }
}
