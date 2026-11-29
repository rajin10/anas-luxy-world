<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LocalDemoCatalogSeeder::class,
            ContentSeeder::class,
            LocalDemoBlogSeeder::class,
        ]);
    }
}
