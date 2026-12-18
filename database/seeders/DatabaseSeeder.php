<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     */
    public function run(): void
    {
        $this->call(CollectionSeeder::class);
        $this->call(ProductAttributeSeeder::class);
        $this->call(AttributeSeeder::class);
        $this->call(TaxSeeder::class);
        $this->call(ProductOptionsSeeder::class);
        // $this->call(ProductSeeder::class);
        // $this->call(CustomerSeeder::class);
        $this->call(ShippingSeeder::class);
        // $this->call(OrderSeeder::class);
        $this->call(LanguageSeeder::class);
        $this->call(PageSeeder::class);
    }
}
