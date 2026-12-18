<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Lunar\Models\Country;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxRate;
use Lunar\Models\TaxZone;
use Lunar\Models\TaxZoneCountry;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     */
    public function run(): void
    {
        $taxClass = TaxClass::first();

        $itCountry = Country::firstWhere('iso3', 'ITA');

        $itTaxZone = TaxZone::factory()->create([
            'name' => 'IT',
            'active' => true,
            'default' => true,
            'zone_type' => 'country',
        ]);

        TaxZoneCountry::factory()->create([
            'country_id' => $itCountry->id,
            'tax_zone_id' => $itTaxZone->id,
        ]);

        $itRate = TaxRate::factory()->create([
            'name' => 'IVA',
            'tax_zone_id' => $itTaxZone->id,
            'priority' => 1,
        ]);

        $itRate->taxRateAmounts()->createMany([
            [
                'percentage' => 22,
                'tax_class_id' => $taxClass->id,
            ],
        ]);
    }
}
