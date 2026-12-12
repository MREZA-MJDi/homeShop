<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Orchestrates the idempotent Avand demo data domains. */
class StorefrontSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StorefrontCatalogSeeder::class,
            StorefrontContentSeeder::class,
            StorefrontHomeSeeder::class,
            StorefrontCommerceSeeder::class,
        ]);
    }
}
